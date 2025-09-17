<?php

namespace App\News\Providers;

use App\News\Contracts\ArticleProvider;
use App\News\DTO\NormalizedArticle;
use App\Models\Source;
use App\SourceEnum;
use Carbon\CarbonImmutable;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Http;

final class GuardianProvider implements ArticleProvider
{
    public function slug(): string
    {
        return SourceEnum::GUARDIAN->value ?? '';
    }

    public function displayName(): string
    {
        return SourceEnum::GUARDIAN->label()??'';
    }

    public function fetch(Source $source, CarbonImmutable $since, array $filters = []): Collection
    {
        $apiKey = $source->api_key;
        if (!$apiKey) {
            throw new \RuntimeException("API key missing for Guardian");
        }

        $q = $filters['q'] ?? 'news';

        $resp = Http::retry(3, 500)
            ->timeout(15)
            ->get('https://content.guardianapis.com/search', [
                'q' => $q,
                'from-date' => $since->format('Y-m-d'),
                'show-fields' => 'headline,trailText,body,thumbnail,byline',
                'page-size' => 100,
                'api-key' => $apiKey,
            ])
            ->throw()
            ->json();

        $results = collect(data_get($resp, 'response.results', []));

        return $results->map(function ($r) {
            $fields = $r['fields'] ?? [];
            return new NormalizedArticle(
                externalId: $r['id'],
                title: $fields['headline'] ?? $r['webTitle'] ?? '(untitled)',
                summary: $fields['trailText'] ?? null,
                content: $fields['body'] ?? null,
                url: $r['webUrl'],
                imageUrl: $fields['thumbnail'] ?? null,
                authorName: $fields['byline'] ?? null,
                language: 'en',
                publishedAt: new CarbonImmutable($r['webPublicationDate']),
                categories: [$r['sectionName'] ?? 'general'],
                raw: $r,
            );
        });
    }
}
