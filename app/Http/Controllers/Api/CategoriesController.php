<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\CategoryService;
use Illuminate\Http\Request;

class CategoriesController extends Controller
{
    public function index(CategoryService $categoryService)
    {
        $categories = $categoryService->all(is_paginated: true);
        return response()->json($categories);
    }
}
