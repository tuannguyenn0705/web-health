<?php

use Database\Seeders\PageSeeder;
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
        if (Schema::hasTable('deals')) {
            Schema::table('deals', function (Blueprint $table) {
                if (! Schema::hasColumn('deals', 'coupon_code')) {
                    $table->string('coupon_code', 60)->nullable()->after('affiliate_url');
                }
                if (! Schema::hasColumn('deals', 'is_featured')) {
                    $table->boolean('is_featured')->default(true)->after('is_active');
                }
                if (! Schema::hasColumn('deals', 'clicks_count')) {
                    $table->unsignedBigInteger('clicks_count')->default(0)->after('order');
                }
            });
        }

        if (! Schema::hasTable('subscribers')) {
            Schema::create('subscribers', function (Blueprint $table) {
                $table->id();
                $table->string('email')->unique();
                $table->boolean('is_active')->default(true);
                $table->timestamps();
            });
        }

        if (Schema::hasTable('pages')) {
            (new PageSeeder)->run();
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('subscribers');

        if (Schema::hasTable('deals')) {
            Schema::table('deals', function (Blueprint $table) {
                $columns = array_filter(
                    ['coupon_code', 'is_featured', 'clicks_count'],
                    fn (string $col) => Schema::hasColumn('deals', $col)
                );
                if (! empty($columns)) {
                    $table->dropColumn($columns);
                }
            });
        }
    }
};
