<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('merchant_rules', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')
                ->constrained()->cascadeOnDelete();
            $table->string('merchant_key', 180);
            $table->string('merchant_name', 180);
            $table->foreignId('category_id')->nullable()
                ->constrained()->nullOnDelete();
            $table->timestamps();
            $table->unique(['user_id', 'merchant_key']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('merchant_rules');
    }
};
