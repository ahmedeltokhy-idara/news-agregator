<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Services\ArticleService;
use Illuminate\Http\Request;

class ArticlesController extends Controller
{
    public function index(ArticleService $articleService)
    {
        $articles = $articleService->all(with: ['categories', 'source', 'author'], latest: 'published_at', is_paginated: true);
        return response()->json($articles);
    }

    public function show($id, ArticleService $articleService)
    {
        return response()->json($articleService->find($id));
    }
}
