<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use \App\Http\Controllers\Api\ArticlesController;
use App\Http\Controllers\Api\CategoriesController;
Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');


Route::get('articles',[ArticlesController::class,'index']);
Route::get('articles/{id}',[ArticlesController::class,'show']);

Route::get('categories',[CategoriesController::class,'index']);