<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('sources', function (Blueprint $t) {
            $t->id(); // PK
            $t->string('slug')->unique(); // 'newsapi','guardian','nyt'
            $t->string('name');
            $t->text('api_key')->nullable(); // 🔑 store API key here
            $t->json('config')->nullable(); // to store any configs related to the source
            $t->dateTime('synced_at')->nullable();
            $t->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sources');
    }
};
