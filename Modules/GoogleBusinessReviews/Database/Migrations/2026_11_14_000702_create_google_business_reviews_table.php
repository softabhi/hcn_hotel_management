<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('google_business_reviews')) {
            Schema::create('google_business_reviews', function (Blueprint $table) {
                $table->id();
                $table->foreignId('organization_id')->constrained()->cascadeOnDelete();
                $table->foreignId('property_id')->nullable()->constrained()->nullOnDelete();
                $table->string('google_review_id', 160)->unique();
                $table->string('place_id', 120)->nullable();
                $table->string('business_location_name', 160);
                $table->string('author_name', 120);
                $table->string('author_photo_url', 500)->nullable();
                $table->string('author_profile_url', 500)->nullable();
                $table->unsignedTinyInteger('rating')->default(5);
                $table->text('comment');
                $table->string('relative_time_description', 80)->nullable();
                $table->text('owner_reply')->nullable();
                $table->timestamp('owner_replied_at')->nullable();
                $table->string('google_maps_uri', 500)->nullable();
                $table->string('source_mode', 32)->default('synced_sandbox');
                $table->boolean('is_visible')->default(true);
                $table->timestamp('reviewed_at')->nullable();
                $table->timestamps();

                $table->index(['organization_id', 'is_visible', 'rating'], 'gbr_org_visible_rating_idx');
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('google_business_reviews');
    }
};
