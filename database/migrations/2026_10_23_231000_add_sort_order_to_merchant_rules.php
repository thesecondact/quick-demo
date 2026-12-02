<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('merchant_rules', function (Blueprint $table) {
            $table->unsignedInteger('sort_order')->default(0);
        });

        // Establish the initial custom order alphabetically.
        $positions = [];

        foreach (
            DB::table('merchant_rules')
                ->orderBy('user_id')
                ->orderBy('merchant_name')
                ->orderBy('id')
                ->get(['id', 'user_id']) as $rule
        ) {
            $userId = $rule->user_id;
            $positions[$userId] = ($positions[$userId] ?? 0) + 1;

            DB::table('merchant_rules')
                ->where('id', $rule->id)
                ->update(['sort_order' => $positions[$userId]]);
        }
    }

    public function down(): void
    {
        Schema::table('merchant_rules', function (Blueprint $table) {
            $table->dropColumn('sort_order');
        });
    }
};
