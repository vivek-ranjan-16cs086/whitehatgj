<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('product_categories', function (Blueprint $table) {
            $table->string('catalogue_path', 190)->nullable()->unique();
        });

        Schema::table('products', function (Blueprint $table) {
            $table->string('collection_slug', 100)->nullable()->index();
            $table->string('occasion', 60)->nullable()->index();
            $table->decimal('weight_grams', 8, 2)->nullable();
            $table->boolean('is_demo')->default(false);
        });
    }

    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropIndex(['collection_slug']);
            $table->dropIndex(['occasion']);
            $table->dropColumn(['collection_slug', 'occasion', 'weight_grams', 'is_demo']);
        });

        Schema::table('product_categories', function (Blueprint $table) {
            $table->dropUnique(['catalogue_path']);
            $table->dropColumn('catalogue_path');
        });
    }
};
