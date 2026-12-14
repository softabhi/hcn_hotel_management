<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('organizations', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->string('legal_name')->nullable();
            $table->string('gstin', 32)->nullable();
            $table->string('pan', 20)->nullable();
            $table->string('primary_email')->nullable();
            $table->string('primary_phone', 32)->nullable();
            $table->string('whatsapp_number', 32)->nullable();
            $table->text('headquarters_address')->nullable();
            $table->string('default_currency', 8)->default('INR');
            $table->string('default_timezone', 64)->default('Asia/Kolkata');
            $table->string('logo_path')->nullable();
            $table->json('branding_json')->nullable();
            $table->json('notification_settings_json')->nullable();
            $table->timestamps();
        });

        Schema::create('tax_profiles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('organization_id')->constrained('organizations')->cascadeOnDelete();
            $table->string('name');
            $table->string('country', 80)->default('India');
            $table->string('sac_hsn_code', 32)->default('996311');
            $table->boolean('is_inclusive')->default(false);
            $table->json('rules_json');
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('properties', function (Blueprint $table) {
            $table->id();
            $table->foreignId('organization_id')->constrained('organizations')->cascadeOnDelete();
            $table->foreignId('tax_profile_id')->nullable()->constrained('tax_profiles')->nullOnDelete();
            $table->string('code', 32)->unique();
            $table->string('slug')->unique();
            $table->string('name');
            $table->string('legal_entity_name')->nullable();
            $table->string('type', 40)->default('guest_house');
            $table->string('inventory_mode', 20)->default('room');
            $table->string('status', 20)->default('active')->index();
            $table->string('tagline')->nullable();
            $table->text('short_summary')->nullable();
            $table->longText('description')->nullable();
            $table->string('hero_image')->nullable();
            $table->json('gallery_json')->nullable();
            $table->string('address_line_1')->nullable();
            $table->string('area')->nullable();
            $table->string('city')->default('Kolkata')->index();
            $table->string('state')->default('West Bengal');
            $table->string('postal_code', 20)->nullable();
            $table->string('country')->default('India');
            $table->decimal('latitude', 10, 7)->nullable();
            $table->decimal('longitude', 10, 7)->nullable();
            $table->string('timezone', 64)->default('Asia/Kolkata');
            $table->string('currency', 8)->default('INR');
            $table->string('gstin', 32)->nullable();
            $table->string('place_of_supply', 80)->default('West Bengal (19)');
            $table->string('contact_phone', 32)->nullable();
            $table->string('contact_email')->nullable();
            $table->string('whatsapp_number', 32)->nullable();
            $table->string('check_in_time', 10)->default('13:00');
            $table->string('check_out_time', 10)->default('11:00');
            $table->unsignedInteger('hold_expiry_minutes')->default(30);
            $table->boolean('allow_dirty_room_override')->default(true);
            $table->json('policies_json')->nullable();
            $table->json('branding_json')->nullable();
            $table->json('seo_metadata_json')->nullable();
            $table->json('social_links_json')->nullable();
            $table->json('landmarks_json')->nullable();
            $table->json('faqs_json')->nullable();
            $table->boolean('is_featured')->default(false)->index();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::table('users', function (Blueprint $table) {
            $table->foreignId('organization_id')->nullable()->after('id')->constrained('organizations')->nullOnDelete();
            $table->string('phone', 32)->nullable()->after('email');
            $table->boolean('is_super_admin')->default(false)->after('password');
            $table->boolean('mfa_enabled')->default(false)->after('is_super_admin');
            $table->text('mfa_secret')->nullable()->after('mfa_enabled');
            $table->text('mfa_recovery_codes')->nullable()->after('mfa_secret');
            $table->boolean('is_active')->default(true)->after('mfa_recovery_codes');
            $table->foreignId('current_property_id')->nullable()->after('is_active')->constrained('properties')->nullOnDelete();
            $table->string('api_token_hash', 128)->nullable()->index()->after('remember_token');
            $table->timestamp('last_login_at')->nullable()->after('api_token_hash');
        });

        Schema::create('roles', function (Blueprint $table) {
            $table->id();
            $table->string('slug', 40)->unique();
            $table->string('name');
            $table->string('description')->nullable();
            $table->boolean('is_global_scope')->default(false);
            $table->timestamps();
        });

        Schema::create('permissions', function (Blueprint $table) {
            $table->id();
            $table->string('slug', 80)->unique();
            $table->string('module', 40)->index();
            $table->string('name');
            $table->timestamps();
        });

        Schema::create('role_permission', function (Blueprint $table) {
            $table->foreignId('role_id')->constrained('roles')->cascadeOnDelete();
            $table->foreignId('permission_id')->constrained('permissions')->cascadeOnDelete();
            $table->primary(['role_id', 'permission_id']);
        });

        Schema::create('user_property_assignments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('organization_id')->constrained('organizations')->cascadeOnDelete();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('property_id')->nullable()->constrained('properties')->cascadeOnDelete();
            $table->foreignId('role_id')->constrained('roles')->cascadeOnDelete();
            $table->json('permissions_override_json')->nullable();
            $table->date('effective_from')->nullable();
            $table->date('effective_to')->nullable();
            $table->boolean('is_active')->default(true)->index();
            $table->foreignId('assigned_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->index(['user_id', 'property_id', 'is_active'], 'upa_user_prop_active_idx');
        });

        Schema::create('file_assets', function (Blueprint $table) {
            $table->id();
            $table->foreignId('organization_id')->constrained('organizations')->cascadeOnDelete();
            $table->foreignId('property_id')->nullable()->constrained('properties')->nullOnDelete();
            $table->string('disk', 32)->default('public');
            $table->string('path');
            $table->string('original_name');
            $table->string('mime_type', 100)->nullable();
            $table->unsignedBigInteger('size_bytes')->default(0);
            $table->boolean('is_private')->default(false);
            $table->boolean('is_encrypted')->default(false);
            $table->string('collection', 40)->default('general');
            $table->foreignId('uploaded_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });

        Schema::create('audit_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('organization_id')->nullable()->constrained('organizations')->nullOnDelete();
            $table->foreignId('property_id')->nullable()->constrained('properties')->nullOnDelete();
            $table->foreignId('actor_user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('actor_role', 60)->nullable();
            $table->boolean('is_super_admin_override')->default(false);
            $table->string('action', 120)->index();
            $table->string('auditable_type')->nullable()->index();
            $table->unsignedBigInteger('auditable_id')->nullable()->index();
            $table->json('before_json')->nullable();
            $table->json('after_json')->nullable();
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->timestamp('created_at')->useCurrent()->index();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('audit_logs');
        Schema::dropIfExists('file_assets');
        Schema::dropIfExists('user_property_assignments');
        Schema::dropIfExists('role_permission');
        Schema::dropIfExists('permissions');
        Schema::dropIfExists('roles');
        Schema::table('users', function (Blueprint $table) {
            $table->dropConstrainedForeignId('current_property_id');
            $table->dropConstrainedForeignId('organization_id');
            $table->dropColumn([
                'phone',
                'is_super_admin',
                'mfa_enabled',
                'mfa_secret',
                'mfa_recovery_codes',
                'is_active',
                'api_token_hash',
                'last_login_at',
            ]);
        });
        Schema::dropIfExists('properties');
        Schema::dropIfExists('tax_profiles');
        Schema::dropIfExists('organizations');
    }
};
