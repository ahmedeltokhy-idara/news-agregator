<?php

namespace App\Scopes;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Scope;
use Illuminate\Support\Facades\Request;

class ArticleFilterScope implements Scope
{
    public function apply(Builder $builder, Model $model)
    {
        $filters = Request::only(['source', 'category', 'author', 'from', 'to', 'search']);

        // Source filter
        if (!empty($filters['source'])) {
            $builder->whereHas('source', function ($q) use ($filters) {
                $q->where('slug', $filters['source']);
            });
        }

        // Category filter
        if (!empty($filters['category'])) {
            $builder->whereHas('categories', function ($q) use ($filters) {
                $q->where('slug', $filters['category']);
            });
        }

        // Author filter
        if (!empty($filters['author'])) {
            $builder->whereHas('author', function ($q) use ($filters) {
                $q->where('name', 'ilike', "%{$filters['author']}%");
            });
        }

        // Date filters
        if (!empty($filters['from'])) {
            $builder->whereDate('published_at', '>=', $filters['from']);
        }
        if (!empty($filters['to'])) {
            $builder->whereDate('published_at', '<=', $filters['to']);
        }

        // Fulltext search
        if (!empty($filters['search'])) {
            $search = $filters['search'];
            $builder->where(function ($q) use ($search) {
                $q->where('title', 'ilike', "%{$search}%")
                    ->orWhere('summary', 'ilike', "%{$search}%")
                    ->orWhere('content', 'ilike', "%{$search}%");
            });
        }
    }
}
