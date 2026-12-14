<?php

namespace Modules\SmsAndWhatsapp\Database\Seeders;

use App\Models\Organization;
use Illuminate\Database\Seeder;
use Modules\SmsAndWhatsapp\Models\MessagingDispatchLog;
use Modules\SmsAndWhatsapp\Services\SmsAndWhatsappService;

class SmsAndWhatsappSeeder extends Seeder
{
    public function run(?int $organizationId = null): void
    {
        $org = $organizationId ? Organization::query()->find($organizationId) : Organization::query()->first();
        if (! $org) {
            return;
        }

        /** @var SmsAndWhatsappService $service */
        $service = app(SmsAndWhatsappService::class);
        $service->ensureCatalogSeeded($org->id);

        if (! MessagingDispatchLog::query()->where('organization_id', $org->id)->exists()) {
            $service->dispatchMessage(
                'sms',
                '+919830199001',
                'HCN Hospitality: Stay HCN-MUK confirmed for Dr. Indranil Mukherjee. Check-in 13:00 IST.',
                'booking.confirmed',
                $org->id
            );
            $service->dispatchMessage(
                'whatsapp',
                '+919830199001',
                'Namaskar Dr. Indranil Mukherjee! Your suite at HCN Guest House Mukundapur is ready.',
                'booking.confirmed',
                $org->id
            );
        }
    }
}
