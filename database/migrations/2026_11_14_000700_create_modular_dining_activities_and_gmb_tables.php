<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('platform_modules')) {
            Schema::create('platform_modules', function (Blueprint $table) {
                $table->id();
                $table->foreignId('organization_id')->constrained()->cascadeOnDelete();
                $table->string('module_key', 80);
                $table->string('name', 140);
                $table->string('tagline', 220)->nullable();
                $table->text('description')->nullable();
                $table->string('version', 24)->default('1.0.0');
                $table->boolean('is_installed')->default(false);
                $table->boolean('is_enabled')->default(false);
                $table->json('config_json')->nullable();
                $table->timestamp('installed_at')->nullable();
                $table->timestamp('last_synced_at')->nullable();
                $table->timestamps();

                $table->unique(['organization_id', 'module_key']);
                $table->index(['module_key', 'is_installed', 'is_enabled']);
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('platform_modules');
    }
};
