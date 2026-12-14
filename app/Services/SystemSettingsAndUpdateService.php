<?php

namespace App\Services;

use App\Models\Organization;
use App\Models\SystemSetting;
use App\Models\User;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schema;
use Throwable;

class SystemSettingsAndUpdateService
{
    public const KEY_VERSION_AND_UPDATES = 'platform_and_app_version';

    public function __construct(
        private readonly AuditService $audit
    ) {}

    /**
     * @return array<string, mixed>
     */
    public function defaultVersionConfig(): array
    {
        return [
            'platform_version' => '2.6.0',
            'platform_build' => 260,
            'release_channel' => 'stable',
            'latest_app_version' => '2.6.0',
            'latest_build_number' => 26,
            'min_supported_version' => '2.0.0',
            'min_supported_build' => 20,
            'force_update' => false,
            'maintenance_mode' => false,
            'maintenance_message' => 'HCN Hospitality is performing a brief scheduled upgrade. Please check back in a few minutes.',
            'android_store_url' => 'https://play.google.com/store/apps/details?id=com.hcnhospitality.hcn_hospitality_app',
            'ios_store_url' => 'https://apps.apple.com/in/app/hcn-hospitality',
            'apk_direct_download_url' => '',
            'release_notes' => 'v2.6.0 Ultra-Premium Release: Multi-photo Room & Pod galleries, Food Categories + Dish Variants & Stuffing Add-ons, Smart Parking & Gatepasses, HRMS & Payslips, 8 Indian Payment Gateways + UPI QR, 15 SMS/WhatsApp Providers, and Live System Cache & OTA Version Manager.',
            'last_update_check_at' => null,
            'last_cache_cleared_at' => null,
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public function getVersionConfig(?int $organizationId = null): array
    {
        $defaults = $this->defaultVersionConfig();
        if (! Schema::hasTable('system_settings')) {
            return $defaults;
        }

        $orgId = $organizationId ?: Organization::query()->value('id');
        $row = SystemSetting::query()
            ->where('organization_id', $orgId)
            ->where('setting_key', self::KEY_VERSION_AND_UPDATES)
            ->first();

        return array_merge($defaults, is_array($row?->value_json) ? $row->value_json : []);
    }

    /**
     * @param  array<string, mixed>  $patch
     * @return array<string, mixed>
     */
    public function updateVersionConfig(array $patch, ?User $actor = null, ?int $organizationId = null): array
    {
        $orgId = $organizationId ?: $actor?->organization_id ?: Organization::query()->value('id');
        $current = $this->getVersionConfig($orgId);

        $cleaned = array_merge($current, [
            'platform_version' => trim((string) ($patch['platform_version'] ?? $current['platform_version'])) ?: '2.6.0',
            'platform_build' => max(1, (int) ($patch['platform_build'] ?? $current['platform_build'])),
            'release_channel' => in_array(($patch['release_channel'] ?? $current['release_channel']), ['stable', 'beta', 'enterprise'], true)
                ? (string) $patch['release_channel']
                : 'stable',
            'latest_app_version' => trim((string) ($patch['latest_app_version'] ?? $current['latest_app_version'])) ?: '2.6.0',
            'latest_build_number' => max(1, (int) ($patch['latest_build_number'] ?? $current['latest_build_number'])),
            'min_supported_version' => trim((string) ($patch['min_supported_version'] ?? $current['min_supported_version'])) ?: '2.0.0',
            'min_supported_build' => max(1, (int) ($patch['min_supported_build'] ?? $current['min_supported_build'])),
            'force_update' => (bool) ($patch['force_update'] ?? $current['force_update']),
            'maintenance_mode' => (bool) ($patch['maintenance_mode'] ?? $current['maintenance_mode']),
            'maintenance_message' => trim((string) ($patch['maintenance_message'] ?? $current['maintenance_message'])),
            'android_store_url' => trim((string) ($patch['android_store_url'] ?? $current['android_store_url'])),
            'ios_store_url' => trim((string) ($patch['ios_store_url'] ?? $current['ios_store_url'])),
            'apk_direct_download_url' => trim((string) ($patch['apk_direct_download_url'] ?? $current['apk_direct_download_url'])),
            'release_notes' => trim((string) ($patch['release_notes'] ?? $current['release_notes'])),
        ]);

        if (Schema::hasTable('system_settings')) {
            $setting = SystemSetting::query()->updateOrCreate(
                [
                    'organization_id' => $orgId,
                    'setting_key' => self::KEY_VERSION_AND_UPDATES,
                ],
                [
                    'value_json' => $cleaned,
                    'updated_by_user_id' => $actor?->id,
                ]
            );

            $this->audit->record('system.version_config_updated', $actor, $orgId, null, $setting, null, [
                'latest_app_version' => $cleaned['latest_app_version'],
                'force_update' => $cleaned['force_update'],
                'maintenance_mode' => $cleaned['maintenance_mode'],
            ]);
        }

        return $cleaned;
    }

    /**
     * Evaluate running version vs latest published target for Web Admin & Flutter App clients.
     *
     * @return array<string, mixed>
     */
    public function checkForUpdates(
        ?int $organizationId = null,
        ?string $clientVersion = null,
        ?int $clientBuild = null,
        bool $recordCheckTimestamp = false
    ): array {
        $orgId = $organizationId ?: Organization::query()->value('id');
        $cfg = $this->getVersionConfig($orgId);

        if ($recordCheckTimestamp && Schema::hasTable('system_settings')) {
            $cfg['last_update_check_at'] = now()->toIso8601String();
            SystemSetting::query()->updateOrCreate(
                [
                    'organization_id' => $orgId,
                    'setting_key' => self::KEY_VERSION_AND_UPDATES,
                ],
                [
                    'value_json' => $cfg,
                ]
            );
        }

        $effectiveClientVersion = $clientVersion && trim($clientVersion) !== ''
            ? trim($clientVersion)
            : (string) $cfg['latest_app_version'];

        $latestVersion = (string) $cfg['latest_app_version'];
        $minVersion = (string) $cfg['min_supported_version'];
        $latestBuild = (int) $cfg['latest_build_number'];
        $minBuild = (int) $cfg['min_supported_build'];

        $updateAvailableBySemver = version_compare($effectiveClientVersion, $latestVersion, '<');
        $updateAvailableByBuild = $clientBuild !== null && $clientBuild > 0 && $clientBuild < $latestBuild;
        $updateAvailable = $updateAvailableBySemver || $updateAvailableByBuild;

        $belowMinimumSemver = version_compare($effectiveClientVersion, $minVersion, '<');
        $belowMinimumBuild = $clientBuild !== null && $clientBuild > 0 && $clientBuild < $minBuild;
        $forceUpdateRequired = $belowMinimumSemver || $belowMinimumBuild || ((bool) $cfg['force_update'] && $updateAvailable);

        return array_merge($cfg, [
            'checked_client_version' => $effectiveClientVersion,
            'checked_client_build' => $clientBuild ?? $latestBuild,
            'update_available' => $updateAvailable,
            'is_up_to_date' => ! $updateAvailable,
            'force_update_required' => $forceUpdateRequired,
            'php_version' => PHP_VERSION,
            'laravel_version' => app()->version(),
            'environment' => app()->environment(),
            'checked_at' => now()->toIso8601String(),
        ]);
    }

    /**
     * Clear Laravel system caches safely from the Admin Settings dashboard.
     *
     * @return array{scope: string, commands_executed: array<int, string>, cleared_at: string, message: string}
     */
    public function clearCacheScope(string $scope = 'all', ?User $actor = null, ?int $organizationId = null): array
    {
        $commandsMap = [
            'views' => ['view:clear'],
            'config_routes' => ['config:clear', 'route:clear', 'event:clear'],
            'application' => ['cache:clear'],
            'all' => ['cache:clear', 'view:clear', 'config:clear', 'route:clear', 'event:clear'],
        ];

        $commands = $commandsMap[$scope] ?? $commandsMap['all'];
        $executed = [];

        foreach ($commands as $cmd) {
            try {
                Artisan::call($cmd);
                $executed[] = $cmd;
            } catch (Throwable) {
            }
        }

        $orgId = $organizationId ?: $actor?->organization_id ?: Organization::query()->value('id');
        $nowIso = now()->toIso8601String();

        if (Schema::hasTable('system_settings')) {
            $cfg = $this->getVersionConfig($orgId);
            $cfg['last_cache_cleared_at'] = $nowIso;
            $setting = SystemSetting::query()->updateOrCreate(
                [
                    'organization_id' => $orgId,
                    'setting_key' => self::KEY_VERSION_AND_UPDATES,
                ],
                [
                    'value_json' => $cfg,
                    'updated_by_user_id' => $actor?->id,
                ]
            );
            $this->audit->record('system.cache_cleared', $actor, $orgId, null, $setting, null, [
                'scope' => $scope,
                'commands' => $executed,
            ]);
        }

        return [
            'scope' => $scope,
            'commands_executed' => $executed,
            'cleared_at' => $nowIso,
            'message' => 'Cleared caches ('.implode(', ', $executed).') successfully.',
        ];
    }
}
