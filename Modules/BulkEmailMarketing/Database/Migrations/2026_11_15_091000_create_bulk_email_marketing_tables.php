<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('marketing_email_templates')) {
            Schema::create('marketing_email_templates', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('organization_id')->nullable()->index();
                $table->string('slug', 120)->index();
                $table->string('name', 160);
                $table->string('occasion_category', 45)->default('festive'); // festive | special_offer | corporate | loyalty | general
                $table->string('subject', 220);
                $table->string('preheader', 255)->nullable();
                $table->string('headline', 220)->nullable();
                $table->string('offer_badge', 90)->nullable();
                $table->string('coupon_code', 60)->nullable();
                $table->longText('body_html');
                $table->string('cta_label', 90)->nullable();
                $table->string('cta_url', 255)->nullable();
                $table->boolean('is_active')->default(true);
                $table->timestamps();
            });
        }

        if (! Schema::hasTable('marketing_email_campaigns')) {
            Schema::create('marketing_email_campaigns', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('organization_id')->nullable()->index();
                $table->unsignedBigInteger('template_id')->nullable()->index();
                $table->unsignedBigInteger('created_by')->nullable()->index();
                $table->string('campaign_code', 50)->unique();
                $table->string('title', 180);
                $table->string('audience_source', 40)->default('all_customers'); // all_customers | custom_csv | both
                $table->string('subject', 220);
                $table->string('headline', 220)->nullable();
                $table->string('offer_badge', 90)->nullable();
                $table->string('coupon_code', 60)->nullable();
                $table->longText('body_html');
                $table->string('cta_label', 90)->nullable();
                $table->string('cta_url', 255)->nullable();
                $table->string('csv_filename', 180)->nullable();
                $table->unsignedInteger('total_recipients')->default(0);
                $table->unsignedInteger('sent_count')->default(0);
                $table->unsignedInteger('failed_count')->default(0);
                $table->string('status', 30)->default('completed')->index();
                $table->timestamp('launched_at')->nullable();
                $table->timestamp('completed_at')->nullable();
                $table->timestamps();
            });
        }

        if (! Schema::hasTable('marketing_email_recipients')) {
            Schema::create('marketing_email_recipients', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('campaign_id')->index();
                $table->string('recipient_name', 140)->nullable();
                $table->string('recipient_email', 160)->index();
                $table->string('source_type', 40)->default('crm_guest'); // crm_guest | customer_user | custom_csv
                $table->json('custom_vars_json')->nullable();
                $table->string('status', 30)->default('sent')->index();
                $table->string('error_message', 255)->nullable();
                $table->timestamp('sent_at')->nullable();
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('marketing_email_recipients');
        Schema::dropIfExists('marketing_email_campaigns');
        Schema::dropIfExists('marketing_email_templates');
    }
};
