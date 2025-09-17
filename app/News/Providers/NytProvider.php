<?php

namespace App\News\Providers;

use App\News\Contracts\ArticleProvider;
use App\News\DTO\NormalizedArticle;
use App\Models\Source;
use App\SourceEnum;
use Carbon\CarbonImmutable;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

final class NytProvider implements ArticleProvider
{
    public function slug(): string
    {
        return SourceEnum::NYT->value;
    }

    public function displayName(): string
    {
        return SourceEnum::NYT->label() ?? '';
    }

    public function fetch(Source $source, CarbonImmutable $since, array $filters = []): Collection
    {
        $apiKey = $source->api_key;
        if (!$apiKey) {
            throw new \RuntimeException("API key missing for New York Times");
        }

        $q = $filters['q'] ?? 'news';
        $resp = Http::retry(3, 500)
            ->timeout(15)
            ->get($source->config['base_url'].'articlesearch.json', [
                'q' => $q,
                'begin_date' => $since->format('Ymd'),
                'sort' => 'newest',
                'page' => 0,
                'api-key' => $apiKey,
            ])
            ->throw()
            ->json();
        $docs = collect(data_get($resp, 'response.docs', []));
        return $docs->map(function ($d) {
            $pub = data_get($d, 'pub_date');
            return new NormalizedArticle(
                externalId: (string)data_get($d, '_id', Str::uuid()->toString()),
                title: data_get($d, 'headline.main', '(untitled)'),
                summary: data_get($d, 'abstract'),
                content: data_get($d, 'lead_paragraph'),
                url: data_get($d, 'web_url'),
                imageUrl: optional(collect($d['multimedia'] ?? [])->first(), function ($m) {
                    return isset($m['url']) ? 'https://www.nytimes.com/' . ltrim($m['url'], '/') : null;
                }),
                authorName: data_get($d, 'byline.original'),
                language: 'en',
                publishedAt: $pub ? new CarbonImmutable($pub) : now()->toImmutable(),
                categories: array_filter([
                    data_get($d, 'section_name'),
                    data_get($d, 'news_desk'),
                ]),
                raw: $d
            );
        });
    }
}
