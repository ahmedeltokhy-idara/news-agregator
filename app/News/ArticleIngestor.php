<?php

namespace App\News;

use App\Models\{Article, Source, Category, Author};
use App\News\DTO\NormalizedArticle;
use Dflydev\DotAccessData\Data;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;

final class ArticleIngestor
{
    public function upsert(string $providerSlug, NormalizedArticle $a): Article
    {
        return DB::transaction(function () use ($providerSlug, $a) {
            // 1) Ensure source exists
            $source = Source::firstOrCreate(
                ['slug' => $providerSlug],
                ['name' => ucfirst($providerSlug)]
            );

            // 2) Ensure author exists (if present)
            $authorId = null;
            if ($a->authorName) {
                $slug = Str::slug(mb_strtolower($a->authorName));
                $author = Author::firstOrCreate(['slug' => $slug], ['name' => $a->authorName]);
                $authorId = $author->id;
            }

            // 3) Build a deduplication hash (URL or externalId)
            $hash = sha1($a->url ?: $a->externalId);

            // 4) Insert or update the article
            $article = Article::updateOrCreate(
                ['dedup_hash' => $hash],
                [
                    'source_id'    => $source->id,
                    'external_id'  => $a->externalId,
                    'title'        => $a->title,
                    'summary'      => $a->summary,
                    'content'      => $a->content,
                    'url'          => $a->url,
                    'image_url'    => $a->imageUrl,
                    'author_id'    => $authorId,
                    'language'     => $a->language,
                    'published_at' => $a->publishedAt->toDateTimeString(),
                    'raw'          => $a->raw,
                ]
            );

            // 5) Sync categories if present
            if (!empty($a->categories)) {
                $cats = collect($a->categories)
                    ->filter(fn ($name) => !empty($name)) // ignore null/empty
                    ->map(function ($name) {
                        $slug = Str::slug(mb_strtolower($name));
                        return Category::firstOrCreate(
                            ['slug' => $slug],
                            ['name' => $name]
                        );
                    });

                // Attach to the article
                $article->categories()->syncWithoutDetaching($cats->pluck('id')->toArray());
            }

            return $article;
        });
    }
}
