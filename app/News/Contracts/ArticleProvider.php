<?php

namespace App\News\Contracts;

use App\Models\Source;
use Carbon\CarbonImmutable;
use Illuminate\Support\Collection;

interface ArticleProvider
{
    public function slug(): string;

    public function displayName(): string;

    public function fetch(Source $source, CarbonImmutable $since, array $filters = []): Collection;

}