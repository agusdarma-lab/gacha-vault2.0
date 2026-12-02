<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('gacha_draws', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->restrictOnDelete();
            $table->foreignId('gacha_reward_id')->constrained()->restrictOnDelete();
            $table->string('reward_name', 100);
            $table->string('kind', 20);
            $table->string('download_url')->nullable();
            $table->text('shipping_address')->nullable();
            $table->string('status', 20)->default('none');
            $table->timestamp('claimed_at')->nullable();
            $table->timestamp('shipped_at')->nullable();
            $table->timestamps();

            $table->index(['user_id', 'created_at']);
            $table->index(['kind', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('gacha_draws');
    }
};
