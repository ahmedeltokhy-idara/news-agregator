<?php

namespace Database\Factories;

use App\Models\Source;
use App\News\Contracts\ArticleProvider;
use App\SourceEnum;
use App\News\Providers\{NewsApiProvider, GuardianProvider, NytProvider};

class SourceFactory
{
    public function make(Source $source): ArticleProvider
    {
        return match ($source->slug) {
            SourceEnum::NEWSAPI->value => app(NewsApiProvider::class),
            SourceEnum::GUARDIAN->value => app(GuardianProvider::class),
            SourceEnum::NYT->value => app(NytProvider::class),
            default => throw new \InvalidArgumentException("No provider for $source->slug"),
        };
    }

}