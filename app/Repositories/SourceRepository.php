<?php
namespace App\Repositories;

use App\Models\Source;
use Illuminate\Support\Facades\Cache;

class SourceRepository
{
    public function findBySlug(string $slug): ?Source
    {
        $ttl = now()->addMinutes(config('news.cache_ttl', 10));

        return Cache::remember("source:$slug", $ttl, function () use ($slug) {
            return Source::query()->where('slug', $slug)->first();
        });
    }

    public function refresh(string $slug): void
    {
        Cache::forget("source:$slug");
        $this->findBySlug($slug);
    }
}
