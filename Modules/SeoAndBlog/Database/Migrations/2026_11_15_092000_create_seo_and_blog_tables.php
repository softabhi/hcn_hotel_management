<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('blog_categories')) {
            Schema::create('blog_categories', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('organization_id')->nullable()->index();
                $table->string('slug', 120)->index();
                $table->string('name', 140);
                $table->string('description', 255)->nullable();
                $table->unsignedSmallInteger('sort_order')->default(1);
                $table->boolean('is_active')->default(true);
                $table->timestamps();
            });
        }

        if (! Schema::hasTable('blog_posts')) {
            Schema::create('blog_posts', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('organization_id')->nullable()->index();
                $table->unsignedBigInteger('property_id')->nullable()->index();
                $table->unsignedBigInteger('category_id')->nullable()->index();
                $table->unsignedBigInteger('author_id')->nullable()->index();
                $table->string('author_name', 120)->default('HCN Editorial Desk');
                $table->string('slug', 180)->unique();
                $table->string('title', 220);
                $table->text('excerpt')->nullable();
                $table->longText('body_html');
                $table->string('thumbnail_image', 255)->nullable();
                $table->string('featured_image', 255)->nullable();
                $table->string('featured_image_alt', 180)->nullable();
                $table->json('inline_images_json')->nullable();
                $table->json('gallery_images_json')->nullable();
                $table->json('tags_json')->nullable();
                $table->string('focus_keyword', 120)->nullable();
                $table->string('meta_title', 220)->nullable();
                $table->string('meta_description', 320)->nullable();
                $table->string('meta_keywords', 255)->nullable();
                $table->unsignedTinyInteger('seo_score')->default(85);
                $table->unsignedSmallInteger('reading_minutes')->default(4);
                $table->string('status', 30)->default('published')->index(); // draft | published | archived
                $table->boolean('is_featured')->default(false)->index();
                $table->boolean('allow_comments')->default(true);
                $table->unsignedInteger('views_count')->default(0);
                $table->unsignedInteger('likes_count')->default(0);
                $table->timestamp('published_at')->nullable()->index();
                $table->timestamps();
            });
        }

        if (! Schema::hasTable('blog_comments')) {
            Schema::create('blog_comments', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('post_id')->index();
                $table->unsignedBigInteger('user_id')->nullable()->index();
                $table->string('author_name', 120);
                $table->string('author_email', 160)->nullable();
                $table->unsignedTinyInteger('rating')->default(5);
                $table->text('comment_body');
                $table->text('admin_reply')->nullable();
                $table->timestamp('replied_at')->nullable();
                $table->string('status', 30)->default('approved')->index(); // approved | pending | spam
                $table->timestamps();
            });
        }

        if (! Schema::hasTable('seo_keyword_trackers')) {
            Schema::create('seo_keyword_trackers', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('organization_id')->nullable()->index();
                $table->string('keyword', 160)->index();
                $table->string('target_url', 255)->default('/');
                $table->string('location_market', 100)->default('Kolkata, IN');
                $table->unsignedInteger('search_volume_estimate')->default(1200);
                $table->unsignedSmallInteger('current_rank')->default(8);
                $table->unsignedSmallInteger('previous_rank')->nullable();
                $table->unsignedSmallInteger('best_rank')->default(5);
                $table->boolean('keyword_in_page')->default(true);
                $table->decimal('density_percent', 5, 2)->default(1.40);
                $table->json('rank_history_json')->nullable();
                $table->timestamp('last_checked_at')->nullable();
                $table->timestamps();
            });
        }

        if (! Schema::hasTable('seo_page_audits')) {
            Schema::create('seo_page_audits', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('organization_id')->nullable()->index();
                $table->string('audited_url', 255)->index();
                $table->string('device_strategy', 20)->default('mobile'); // mobile | desktop
                $table->unsignedTinyInteger('performance_score')->default(92);
                $table->unsignedTinyInteger('seo_score')->default(96);
                $table->unsignedTinyInteger('accessibility_score')->default(94);
                $table->unsignedTinyInteger('best_practices_score')->default(95);
                $table->unsignedInteger('lcp_ms')->default(1650);
                $table->decimal('cls_score', 5, 3)->default(0.020);
                $table->unsignedInteger('inp_ms')->default(95);
                $table->decimal('html_size_kb', 8, 2)->default(42.50);
                $table->unsignedInteger('response_time_ms')->default(68);
                $table->json('checks_json')->nullable();
                $table->json('recommendations_json')->nullable();
                $table->timestamp('audited_at')->nullable();
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('seo_page_audits');
        Schema::dropIfExists('seo_keyword_trackers');
        Schema::dropIfExists('blog_comments');
        Schema::dropIfExists('blog_posts');
        Schema::dropIfExists('blog_categories');
    }
};
