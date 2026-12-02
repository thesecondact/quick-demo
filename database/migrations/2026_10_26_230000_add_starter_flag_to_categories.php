<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use App\Support\QuickDefaultCategories;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('categories', function (Blueprint $table) {
            $table->boolean('is_starter')->default(false);
        });

        // Best-effort classification of existing defaults.
        // Both the original name and original color must match.
        foreach (QuickDefaultCategories::DEFAULTS as $name => $color) {
            DB::table('categories')
                ->where('name', $name)
                ->where('color', $color)
                ->update(['is_starter' => true]);
        }
    }

    public function down(): void
    {
        Schema::table('categories', function (Blueprint $table) {
            $table->dropColumn('is_starter');
        });
    }
};
