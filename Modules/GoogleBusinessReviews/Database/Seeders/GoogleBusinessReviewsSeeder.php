<?php

namespace Modules\GoogleBusinessReviews\Database\Seeders;

use App\Models\Organization;
use App\Services\ModuleManagerService;
use Illuminate\Database\Seeder;
use Modules\GoogleBusinessReviews\Models\GoogleBusinessReview;
use Modules\GoogleBusinessReviews\Services\GoogleBusinessReviewService;

class GoogleBusinessReviewsSeeder extends Seeder
{
    public function run(?int $organizationId = null): void
    {
        $org = $organizationId ? Organization::query()->find($organizationId) : Organization::query()->first();
        if (! $org) {
            return;
        }

        if (GoogleBusinessReview::query()->where('organization_id', $org->id)->exists()) {
            return;
        }

        app(GoogleBusinessReviewService::class)->syncSandboxPreviewReviews($org->id);
        app(ModuleManagerService::class)
            ->findModule(ModuleManagerService::MODULE_GOOGLE_REVIEWS, $org->id)
            ?->update(['last_synced_at' => now()]);
    }
}
