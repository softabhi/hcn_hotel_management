<?php

namespace Modules\SmsAndWhatsapp\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Organization;
use App\Services\ModuleManagerService;
use Illuminate\Http\JsonResponse;
use Modules\SmsAndWhatsapp\Services\SmsAndWhatsappService;

class SmsAndWhatsappApiController extends Controller
{
    public function status(ModuleManagerService $modules, SmsAndWhatsappService $service): JsonResponse
    {
        $orgId = Organization::query()->value('id');
        if (! $modules->isActive(ModuleManagerService::MODULE_SMS_WHATSAPP, $orgId)) {
            return response()->json([
                'success' => false,
                'message' => 'SMS & WhatsApp module is not active.',
            ], 403);
        }

        $configs = $service->ensureCatalogSeeded($orgId);

        return response()->json([
            'success' => true,
            'message' => 'SMS & WhatsApp providers status loaded.',
            'data' => [
                'sms_active_provider' => $service->activeProviderForChannel('sms', $orgId)?->only(['provider_code', 'display_name', 'mode']),
                'whatsapp_active_provider' => $service->activeProviderForChannel('whatsapp', $orgId)?->only(['provider_code', 'display_name', 'mode']),
                'enabled_count' => $configs->where('is_enabled', true)->count(),
                'total_providers' => $configs->count(),
            ],
        ]);
    }
}
