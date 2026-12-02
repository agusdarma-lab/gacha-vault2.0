<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('point_transactions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->restrictOnDelete();
            $table->integer('amount');
            $table->string('reason', 30);
            $table->foreignId('order_id')->nullable()->constrained()->restrictOnDelete();
            $table->foreignId('gacha_draw_id')->nullable()->constrained()->restrictOnDelete();
            $table->unsignedInteger('balance_after');
            $table->timestamps();

            $table->index(['user_id', 'reason', 'created_at']);
            $table->unique(['user_id', 'order_id', 'reason']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('point_transactions');
    }
};
