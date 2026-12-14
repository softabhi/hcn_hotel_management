<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('properties') && ! Schema::hasColumn('properties', 'has_swimming_pool')) {
            Schema::table('properties', function (Blueprint $table) {
                $table->boolean('has_swimming_pool')->default(true)->after('is_featured');
            });
        }

        if (Schema::hasTable('blog_posts')) {
            Schema::table('blog_posts', function (Blueprint $table) {
                if (! Schema::hasColumn('blog_posts', 'thumbnail_image')) {
                    $table->string('thumbnail_image', 255)->nullable()->after('body_html');
                }
                if (! Schema::hasColumn('blog_posts', 'inline_images_json')) {
                    $table->json('inline_images_json')->nullable()->after('featured_image_alt');
                }
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('properties') && Schema::hasColumn('properties', 'has_swimming_pool')) {
            Schema::table('properties', function (Blueprint $table) {
                $table->dropColumn('has_swimming_pool');
            });
        }

        if (Schema::hasTable('blog_posts')) {
            Schema::table('blog_posts', function (Blueprint $table) {
                if (Schema::hasColumn('blog_posts', 'thumbnail_image')) {
                    $table->dropColumn('thumbnail_image');
                }
                if (Schema::hasColumn('blog_posts', 'inline_images_json')) {
                    $table->dropColumn('inline_images_json');
                }
            });
        }
    }
};
