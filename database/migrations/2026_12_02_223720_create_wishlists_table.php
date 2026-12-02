<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('wishlists', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->restrictOnDelete();
            $table->foreignId('category_id')->constrained()->restrictOnDelete();
            $table->string('series', 100);
            $table->string('series_key', 100);
            $table->timestamps();

            $table->unique(['user_id', 'category_id', 'series_key']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('wishlists');
    }
};
