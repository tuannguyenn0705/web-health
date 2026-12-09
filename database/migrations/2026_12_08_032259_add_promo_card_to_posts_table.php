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
        if (Schema::hasTable('posts') && ! Schema::hasColumn('posts', 'promo_card')) {
            Schema::table('posts', function (Blueprint $table): void {
                $table->json('promo_card')->nullable()->after('clinical_references');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasTable('posts') && Schema::hasColumn('posts', 'promo_card')) {
            Schema::table('posts', function (Blueprint $table): void {
                $table->dropColumn('promo_card');
            });
        }
    }
};
