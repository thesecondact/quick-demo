<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('transactions', function (Blueprint $table) {
            $table->string('spending_class', 20)->nullable();
        });

        Schema::create('quick_spending_defaults', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')
                ->constrained()->cascadeOnDelete();
            $table->string('merchant_key', 64);
            $table->string('merchant_name', 180);
            $table->string('classification', 20);
            $table->timestamps();
            $table->unique(['user_id', 'merchant_key']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('quick_spending_defaults');

        Schema::table('transactions', function (Blueprint $table) {
            $table->dropColumn('spending_class');
        });
    }
};
