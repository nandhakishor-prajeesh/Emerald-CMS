<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            // Already exists: meta_title, meta_description
            // Adding the rest to match seo_settings structure
            $table->string('meta_keywords')->nullable()->after('meta_description');
            $table->string('meta_robots')->default('index, follow')->after('meta_keywords');
            $table->string('og_type')->default('website')->after('meta_robots');
            $table->string('og_title')->nullable()->after('og_type');
            $table->text('og_description')->nullable()->after('og_title');
            $table->string('og_image')->nullable()->after('og_description');
            $table->string('canonical')->nullable()->after('og_image');
        });
    }

    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn([
                'meta_keywords',
                'meta_robots',
                'og_type',
                'og_title',
                'og_description',
                'og_image',
                'canonical',
            ]);
        });
    }
};