<?php

namespace Modules\BulkEmailMarketing\Database\Seeders;

use App\Models\Organization;
use Illuminate\Database\Seeder;
use Modules\BulkEmailMarketing\Services\BulkEmailMarketingService;

class BulkEmailMarketingSeeder extends Seeder
{
    public function run(): void
    {
        $orgId = Organization::query()->value('id');
        app(BulkEmailMarketingService::class)->ensureDefaultTemplates($orgId);
    }
}
