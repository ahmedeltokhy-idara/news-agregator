<?php

namespace App\News\DTO;

use Carbon\CarbonImmutable;

final class NormalizedArticle
{
    public function __construct(
        public string          $externalId,         // Unique ID from provider (or fallback to URL hash/UUID)
        public string          $title,              // Headline
        public ?string         $summary,           // Short description / abstract
        public ?string         $content,           // Full content or excerpt
        public string          $url,                // Original article URL
        public ?string         $imageUrl,          // Thumbnail / image URL
        public ?string         $authorName,        // Raw author string from API
        public ?string         $language,          // ISO language code, e.g. "en"
        public CarbonImmutable $publishedAt, // Publication date
        /** @var string[] */
        public array           $categories = [],     // List of categories (e.g. ["politics","tech"])
        public array           $raw = [],            // Original payload (for debugging/auditing)
    )
    {
    }
}
