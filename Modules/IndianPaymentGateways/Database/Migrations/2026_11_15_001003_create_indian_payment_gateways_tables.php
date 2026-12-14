<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('payment_gateway_configs')) {
            Schema::create('payment_gateway_configs', function (Blueprint $table): void {
                $table->id();
                $table->foreignId('organization_id')->constrained()->cascadeOnDelete();
                $table->foreignId('property_id')->nullable()->constrained()->nullOnDelete();
                $table->string('gateway_code', 50);
                $table->string('display_name', 120);
                $table->string('badge_label', 80)->nullable();
                $table->string('mode', 20)->default('sandbox');
                $table->boolean('is_enabled')->default(false);
                $table->boolean('is_default')->default(false);
                $table->unsignedSmallInteger('sort_order')->default(1);
                $table->longText('credentials_json')->nullable();
                $table->json('supported_methods_json')->nullable();
                $table->json('credential_fields_json')->nullable();
                $table->string('webhook_secret', 190)->nullable();
                $table->decimal('convenience_fee_percent', 5, 2)->default(0);
                $table->timestamp('last_tested_at')->nullable();
                $table->timestamps();

                $table->unique(['organization_id', 'gateway_code']);
            });
        }

        if (! Schema::hasTable('payment_gateway_transactions')) {
            Schema::create('payment_gateway_transactions', function (Blueprint $table): void {
                $table->id();
                $table->foreignId('organization_id')->constrained()->cascadeOnDelete();
                $table->foreignId('property_id')->nullable()->constrained()->nullOnDelete();
                $table->foreignId('booking_id')->nullable()->constrained('bookings')->nullOnDelete();
                $table->foreignId('payment_id')->nullable()->constrained('payments')->nullOnDelete();
                $table->string('transaction_ref', 45)->unique();
                $table->string('gateway_code', 50)->index();
                $table->string('payment_rail', 40)->default('upi_intent');
                $table->string('mode', 20)->default('sandbox');
                $table->decimal('amount', 12, 2);
                $table->string('currency', 8)->default('INR');
                $table->string('gateway_order_id', 120)->nullable()->index();
                $table->string('gateway_payment_id', 120)->nullable();
                $table->string('utr_or_bank_ref', 80)->nullable();
                $table->string('signature_hash', 190)->nullable();
                $table->text('upi_intent_uri')->nullable();
                $table->string('payer_name', 120)->nullable();
                $table->string('payer_phone', 32)->nullable();
                $table->string('payer_email', 150)->nullable();
                $table->string('status', 30)->default('initiated');
                $table->json('gateway_response_json')->nullable();
                $table->timestamp('verified_at')->nullable();
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('payment_gateway_transactions');
        Schema::dropIfExists('payment_gateway_configs');
    }
};
