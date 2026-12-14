<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table): void {
            $table->string('account_type', 20)->default('staff')->index()->after('organization_id');
            $table->foreignId('guest_id')->nullable()->after('account_type')->constrained('guests')->nullOnDelete();
            $table->string('normalized_phone', 32)->nullable()->index()->after('phone');
            $table->string('google_id', 191)->nullable()->unique()->after('normalized_phone');
            $table->string('avatar_url', 500)->nullable()->after('google_id');
            $table->string('email_verification_code_hash', 128)->nullable()->after('email_verified_at');
            $table->timestamp('email_verification_sent_at')->nullable()->after('email_verification_code_hash');
            $table->timestamp('email_verification_expires_at')->nullable()->after('email_verification_sent_at');
            $table->string('password_reset_code_hash', 128)->nullable()->after('password');
            $table->timestamp('password_reset_expires_at')->nullable()->after('password_reset_code_hash');
        });

        Schema::create('user_auth_tokens', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->string('device_name', 120)->default('HCN Mobile App');
            $table->string('token_hash', 128)->unique();
            $table->json('abilities_json')->nullable();
            $table->timestamp('last_used_at')->nullable();
            $table->timestamp('expires_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('user_auth_tokens');

        Schema::table('users', function (Blueprint $table): void {
            $table->dropConstrainedForeignId('guest_id');
            $table->dropColumn([
                'account_type',
                'normalized_phone',
                'google_id',
                'avatar_url',
                'email_verification_code_hash',
                'email_verification_sent_at',
                'email_verification_expires_at',
                'password_reset_code_hash',
                'password_reset_expires_at',
            ]);
        });
    }
};
