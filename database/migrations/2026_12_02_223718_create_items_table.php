<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('seller_id')->constrained('users')->restrictOnDelete();
            $table->foreignId('category_id')->constrained()->restrictOnDelete();
            $table->string('title', 150);
            $table->string('series', 100);
            $table->string('series_key', 100);
            $table->unsignedInteger('price');
            $table->string('condition', 10);
            $table->string('image_path')->nullable();
            $table->boolean('is_mystery')->default(false);
            $table->string('status', 20)->default('available');
            $table->timestamps();
            $table->softDeletes();

            $table->index(['status', 'created_at']);
            $table->index(['category_id', 'series_key']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('items');
    }
};
