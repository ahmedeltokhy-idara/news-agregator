<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('categories', function (Blueprint $t) {
            $t->id();
            $t->string('slug')->unique();
            $t->string('name');
            $t->timestamps();
        });
        Schema::create('article_category', function (Blueprint $t) {
            $t->foreignId('article_id');
            $t->foreignId('category_id');
            $t->primary(['article_id','category_id']);
            $t->foreign('article_id')->references('id')->on('articles')->cascadeOnDelete();
            $t->foreign('category_id')->references('id')->on('categories')->cascadeOnDelete();
        });
    }
    public function down(): void {
        Schema::dropIfExists('article_category');
        Schema::dropIfExists('categories');
    }
};

