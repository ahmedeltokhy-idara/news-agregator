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

final class NewsApiProvider implements ArticleProvider
{
    public function slug(): string
    {
        return SourceEnum::NEWSAPI->value ?? '';
    }

    public function displayName(): string
    {
        return SourceEnum::NEWSAPI->label() ?? '';
    }

    public function fetch(Source $source, CarbonImmutable $since, array $filters = []): Collection
    {
        $apiKey = $source->api_key ?? '';
        $resp = Http::retry(3, 500)
            ->timeout(15)
            ->get($source->config['base_url'], [
                'q'       => $filters['q'] ?? 'news',
                'from'    => $since->toIso8601String(),
                'sortBy'  => 'publishedAt',
                'pageSize'=> 100,
                'apiKey'  => $apiKey,
            ])
            ->throw()
            ->json();
        $articles = collect($resp['articles'] ?? [])->map(fn ($a) => new NormalizedArticle(
            externalId: $a['url'] ?? \Illuminate\Support\Str::uuid()->toString(),
            title: $a['title'] ?? '(untitled)',
            summary: $a['description'] ?? null,
            content: $a['content'] ?? null,
            url: $a['url'],
            imageUrl: $a['urlToImage'] ?? null,
            authorName: $a['author'] ?? null,
            language: $a['language'] ?? null,
            publishedAt: isset($a['publishedAt'])
                ? new CarbonImmutable($a['publishedAt'])
                : now()->toImmutable(),
            categories: [],
            raw: $a,
        ));
        return $articles;
    }
}
