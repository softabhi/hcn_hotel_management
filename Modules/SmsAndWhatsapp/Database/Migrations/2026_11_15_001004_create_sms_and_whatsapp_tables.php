<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('messaging_provider_configs')) {
            Schema::create('messaging_provider_configs', function (Blueprint $table): void {
                $table->id();
                $table->foreignId('organization_id')->constrained()->cascadeOnDelete();
                $table->string('channel', 20)->index();
                $table->string('provider_code', 50);
                $table->string('display_name', 120);
                $table->string('subtitle', 160)->nullable();
                $table->string('mode', 20)->default('sandbox');
                $table->boolean('is_enabled')->default(false);
                $table->boolean('is_default')->default(false);
                $table->unsignedSmallInteger('sort_order')->default(1);
                $table->longText('credentials_json')->nullable();
                $table->json('credential_fields_json')->nullable();
                $table->string('dlt_entity_id', 60)->nullable();
                $table->string('sender_id', 30)->nullable();
                $table->timestamp('last_dispatched_at')->nullable();
                $table->timestamps();

                $table->unique(['organization_id', 'provider_code']);
            });
        }

        if (! Schema::hasTable('messaging_dispatch_logs')) {
            Schema::create('messaging_dispatch_logs', function (Blueprint $table): void {
                $table->id();
                $table->foreignId('organization_id')->constrained()->cascadeOnDelete();
                $table->foreignId('property_id')->nullable()->constrained()->nullOnDelete();
                $table->string('dispatch_ref', 45)->unique();
                $table->string('channel', 20)->index();
                $table->string('provider_code', 50)->index();
                $table->string('mode', 20)->default('sandbox');
                $table->string('recipient_phone', 40);
                $table->string('event_key', 80)->default('manual.message');
                $table->string('dlt_template_id', 60)->nullable();
                $table->text('message_body');
                $table->string('status', 30)->default('sent_sandbox');
                $table->string('provider_message_id', 120)->nullable();
                $table->text('click_to_chat_url')->nullable();
                $table->text('response_summary')->nullable();
                $table->timestamp('sent_at')->nullable();
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('messaging_dispatch_logs');
        Schema::dropIfExists('messaging_provider_configs');
    }
};
