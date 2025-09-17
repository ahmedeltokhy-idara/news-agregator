<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('articles', function (Blueprint $t) {
            $t->id();
            $t->foreignId('source_id')->constrained()->cascadeOnDelete();
            $t->text('external_id');
            $t->text('title');
            $t->text('summary')->nullable();
            $t->longText('content')->nullable();
            $t->text('url');
            $t->text('image_url')->nullable();
            $t->string('author_name')->nullable()->index();
            $t->string('language', 8)->nullable()->index();
            $t->timestamp('published_at')->index();
            $t->text('dedup_hash')->unique(); // sha1(url) or (title+source+date)
            $t->json('raw')->nullable(); // raw provider payload for traceability
            $t->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('articles');
    }
};
