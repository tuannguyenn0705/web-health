<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Upgrade posts and deals for clinical health & wellness commerce, and create ingredients tables.
     */
    public function up(): void
    {
        if (Schema::hasTable('posts')) {
            Schema::table('posts', function (Blueprint $table): void {
                $table->string('type', 30)->default('news')->change();
            });

            Schema::table('posts', function (Blueprint $table): void {
                if (! Schema::hasColumn('posts', 'reviewer_name')) {
                    $table->string('reviewer_name')->nullable()->after('type');
                }
                if (! Schema::hasColumn('posts', 'reviewer_credentials')) {
                    $table->string('reviewer_credentials')->nullable()->after('reviewer_name');
                }
                if (! Schema::hasColumn('posts', 'evidence_grade')) {
                    $table->string('evidence_grade', 5)->nullable()->after('reviewer_credentials');
                }
                if (! Schema::hasColumn('posts', 'key_takeaways')) {
                    $table->json('key_takeaways')->nullable()->after('evidence_grade');
                }
                if (! Schema::hasColumn('posts', 'clinical_references')) {
                    $table->json('clinical_references')->nullable()->after('key_takeaways');
                }
                if (! Schema::hasColumn('posts', 'last_medically_reviewed_at')) {
                    $table->timestamp('last_medically_reviewed_at')->nullable()->after('published_at');
                }
            });
        }

        if (Schema::hasTable('deals')) {
            Schema::table('deals', function (Blueprint $table): void {
                if (! Schema::hasColumn('deals', 'brand_name')) {
                    $table->string('brand_name')->nullable()->after('id');
                }
                if (! Schema::hasColumn('deals', 'product_category')) {
                    $table->string('product_category', 60)->nullable()->after('brand_name');
                }
                if (! Schema::hasColumn('deals', 'original_price')) {
                    $table->decimal('original_price', 8, 2)->nullable()->after('description');
                }
                if (! Schema::hasColumn('deals', 'sale_price')) {
                    $table->decimal('sale_price', 8, 2)->nullable()->after('original_price');
                }
                if (! Schema::hasColumn('deals', 'price_per_serving')) {
                    $table->string('price_per_serving', 80)->nullable()->after('sale_price');
                }
                if (! Schema::hasColumn('deals', 'dosage_summary')) {
                    $table->string('dosage_summary')->nullable()->after('price_per_serving');
                }
                if (! Schema::hasColumn('deals', 'certification_badge')) {
                    $table->string('certification_badge', 120)->nullable()->after('dosage_summary');
                }
                if (! Schema::hasColumn('deals', 'purity_score')) {
                    $table->decimal('purity_score', 3, 1)->nullable()->after('certification_badge');
                }
            });
        }

        if (! Schema::hasTable('ingredients')) {
            Schema::create('ingredients', function (Blueprint $table): void {
                $table->id();
                $table->string('name');
                $table->string('slug')->unique();
                $table->string('scientific_name')->nullable();
                $table->string('category', 80);
                $table->string('evidence_grade', 5)->default('A');
                $table->unsignedInteger('human_studies_count')->default(0);
                $table->json('primary_benefits')->nullable();
                $table->string('clinical_dosage')->nullable();
                $table->string('optimal_timing')->nullable();
                $table->string('synergies')->nullable();
                $table->text('cautions_interactions')->nullable();
                $table->text('summary');
                $table->text('mechanism_of_action')->nullable();
                $table->boolean('is_featured')->default(false);
                $table->timestamps();

                $table->index(['category', 'evidence_grade']);
                $table->index('is_featured');
            });
        }

        if (! Schema::hasTable('deal_ingredient')) {
            Schema::create('deal_ingredient', function (Blueprint $table): void {
                $table->id();
                $table->foreignId('deal_id')->constrained()->cascadeOnDelete();
                $table->foreignId('ingredient_id')->constrained()->cascadeOnDelete();
                $table->timestamps();

                $table->unique(['deal_id', 'ingredient_id']);
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('deal_ingredient');
        Schema::dropIfExists('ingredients');

        if (Schema::hasTable('deals')) {
            Schema::table('deals', function (Blueprint $table): void {
                $cols = array_filter([
                    'brand_name',
                    'product_category',
                    'original_price',
                    'sale_price',
                    'price_per_serving',
                    'dosage_summary',
                    'certification_badge',
                    'purity_score',
                ], fn (string $col) => Schema::hasColumn('deals', $col));

                if (! empty($cols)) {
                    $table->dropColumn($cols);
                }
            });
        }

        if (Schema::hasTable('posts')) {
            Schema::table('posts', function (Blueprint $table): void {
                $cols = array_filter([
                    'reviewer_name',
                    'reviewer_credentials',
                    'evidence_grade',
                    'key_takeaways',
                    'clinical_references',
                    'last_medically_reviewed_at',
                ], fn (string $col) => Schema::hasColumn('posts', $col));

                if (! empty($cols)) {
                    $table->dropColumn($cols);
                }
            });
        }
    }
};
