<?php

namespace App\Livewire\Admin;

use App\Models\IntegrationConfig;
use App\Models\NotificationLog;
use App\Models\NotificationRule;
use App\Models\NotificationTemplate;
use App\Models\Property;
use App\Services\AuditService;
use App\Services\GoogleOAuthConfigService;
use App\Services\ModuleManagerService;
use App\Services\NotificationCentreService;
use App\Services\PropertyContext;
use App\Services\SystemSettingsAndUpdateService;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.admin')]
#[Title('System Settings, Updates, SMS/WhatsApp & Integrations | HCN Control Centre')]
class NotificationAndSettingsCentre extends Component
{
    public string $activeTab = 'all';

    public string $testChannel = 'whatsapp';

    public string $testEventKey = 'booking.confirmed';

    public string $testRecipient = '+919830011223';

    public ?string $flashMessage = null;

    public ?string $lastClickToChatUrl = null;

    public string $googleClientId = '';

    public string $googleClientSecret = '';

    public string $googleAndroidClientId = '';

    public string $googleIosClientId = '';

    public bool $googleSandboxFallback = true;

    // System Running Version & Updateable Mobile App Settings
    public string $platformVersion = '2.6.0';

    public int $platformBuild = 260;

    public string $releaseChannel = 'stable';

    public string $latestAppVersion = '2.6.0';

    public int $latestBuildNumber = 26;

    public string $minSupportedVersion = '2.0.0';

    public int $minSupportedBuild = 20;

    public bool $forceUpdate = false;

    public bool $maintenanceMode = false;

    public string $maintenanceMessage = '';

    public string $androidStoreUrl = '';

    public string $iosStoreUrl = '';

    public string $apkDirectDownloadUrl = '';

    public string $releaseNotes = '';

    /** @var array<string, mixed>|null */
    public ?array $updateCheckResult = null;

    // Admin-only Outbox Log View / Edit / Delete
    public ?int $viewingLogId = null;

    public ?int $editingLogId = null;

    public string $editLogRecipient = '';

    public string $editLogStatus = 'sent_sandbox';

    public string $editLogContent = '';

    // Editable Email & Notification Templates Studio
    public string $templateChannelFilter = 'email'; // all | email | whatsapp | sms

    public ?int $editingTemplateId = null;

    public string $tplEventKey = 'booking.confirmed';

    public string $tplChannel = 'email';

    public string $tplName = '';

    public string $tplSubject = '';

    public string $tplBody = '';

    public bool $tplIsActive = true;

    public function mount(GoogleOAuthConfigService $googleConfig, SystemSettingsAndUpdateService $systemSettings): void
    {
        $user = auth()->user();
        abort_unless($user && $user->hasPermission('notifications.view', $user->current_property_id), 403);

        $record = IntegrationConfig::query()
            ->where('organization_id', $user->organization_id)
            ->whereNull('property_id')
            ->where('provider_key', 'google_oauth')
            ->first();

        if ($record) {
            $creds = $record->encrypted_credentials_json ?? [];
            $settings = $record->settings_json ?? [];
            $this->googleClientId = (string) ($creds['client_id'] ?? '');
            $this->googleClientSecret = (string) ($creds['client_secret'] ?? '');
            $this->googleAndroidClientId = (string) ($creds['android_client_id'] ?? '');
            $this->googleIosClientId = (string) ($creds['ios_client_id'] ?? '');
            $this->googleSandboxFallback = (bool) ($settings['sandbox_enabled'] ?? true);
        } else {
            $this->googleClientId = $googleConfig->clientId();
            $this->googleAndroidClientId = $googleConfig->androidClientId();
            $this->googleIosClientId = $googleConfig->iosClientId();
            $this->googleSandboxFallback = (bool) config('services.google.sandbox_enabled', true);
        }

        $this->loadVersionSettings($systemSettings, $user->organization_id);
    }

    private function loadVersionSettings(SystemSettingsAndUpdateService $systemSettings, ?int $orgId): void
    {
        $ver = $systemSettings->getVersionConfig($orgId);
        $this->platformVersion = (string) ($ver['platform_version'] ?? '2.6.0');
        $this->platformBuild = (int) ($ver['platform_build'] ?? 260);
        $this->releaseChannel = (string) ($ver['release_channel'] ?? 'stable');
        $this->latestAppVersion = (string) ($ver['latest_app_version'] ?? '2.6.0');
        $this->latestBuildNumber = (int) ($ver['latest_build_number'] ?? 26);
        $this->minSupportedVersion = (string) ($ver['min_supported_version'] ?? '2.0.0');
        $this->minSupportedBuild = (int) ($ver['min_supported_build'] ?? 20);
        $this->forceUpdate = (bool) ($ver['force_update'] ?? false);
        $this->maintenanceMode = (bool) ($ver['maintenance_mode'] ?? false);
        $this->maintenanceMessage = (string) ($ver['maintenance_message'] ?? '');
        $this->androidStoreUrl = (string) ($ver['android_store_url'] ?? '');
        $this->iosStoreUrl = (string) ($ver['ios_store_url'] ?? '');
        $this->apkDirectDownloadUrl = (string) ($ver['apk_direct_download_url'] ?? '');
        $this->releaseNotes = (string) ($ver['release_notes'] ?? '');
    }

    public function clearSystemCache(string $scope, SystemSettingsAndUpdateService $systemSettings): void
    {
        $user = auth()->user();
        abort_unless($user && ($user->hasGlobalPropertyScope() || $user->hasPermission('notifications.manage', $user->current_property_id)), 403);

        $res = $systemSettings->clearCacheScope($scope, $user, $user->organization_id);
        $this->flashMessage = $res['message'];
    }

    public function checkRunningVersionUpdates(SystemSettingsAndUpdateService $systemSettings): void
    {
        $user = auth()->user();
        abort_unless($user && $user->hasPermission('notifications.view', $user->current_property_id), 403);

        $this->updateCheckResult = $systemSettings->checkForUpdates(
            $user->organization_id,
            $this->platformVersion,
            $this->latestBuildNumber,
            true
        );

        $this->flashMessage = 'Version check completed at '.now()->format('H:i:s')." — Running Platform v{$this->platformVersion} (PHP ".PHP_VERSION.', Laravel '.app()->version().") · Mobile Target v{$this->latestAppVersion} (+{$this->latestBuildNumber}).";
    }

    public function saveAppVersionSettings(SystemSettingsAndUpdateService $systemSettings): void
    {
        $user = auth()->user();
        abort_unless($user && ($user->hasGlobalPropertyScope() || $user->hasPermission('notifications.manage', $user->current_property_id)), 403);

        $validated = $this->validate([
            'platformVersion' => ['required', 'string', 'max:32'],
            'platformBuild' => ['required', 'integer', 'min:1'],
            'releaseChannel' => ['required', 'in:stable,beta,enterprise'],
            'latestAppVersion' => ['required', 'string', 'max:32'],
            'latestBuildNumber' => ['required', 'integer', 'min:1'],
            'minSupportedVersion' => ['required', 'string', 'max:32'],
            'minSupportedBuild' => ['required', 'integer', 'min:1'],
            'forceUpdate' => ['boolean'],
            'maintenanceMode' => ['boolean'],
            'maintenanceMessage' => ['nullable', 'string', 'max:500'],
            'androidStoreUrl' => ['nullable', 'string', 'max:500'],
            'iosStoreUrl' => ['nullable', 'string', 'max:500'],
            'apkDirectDownloadUrl' => ['nullable', 'string', 'max:500'],
            'releaseNotes' => ['nullable', 'string', 'max:2000'],
        ]);

        $systemSettings->updateVersionConfig([
            'platform_version' => $validated['platformVersion'],
            'platform_build' => $validated['platformBuild'],
            'release_channel' => $validated['releaseChannel'],
            'latest_app_version' => $validated['latestAppVersion'],
            'latest_build_number' => $validated['latestBuildNumber'],
            'min_supported_version' => $validated['minSupportedVersion'],
            'min_supported_build' => $validated['minSupportedBuild'],
            'force_update' => $this->forceUpdate,
            'maintenance_mode' => $this->maintenanceMode,
            'maintenance_message' => $validated['maintenanceMessage'] ?? '',
            'android_store_url' => $validated['androidStoreUrl'] ?? '',
            'ios_store_url' => $validated['iosStoreUrl'] ?? '',
            'apk_direct_download_url' => $validated['apkDirectDownloadUrl'] ?? '',
            'release_notes' => $validated['releaseNotes'] ?? '',
        ], $user, $user->organization_id);

        $this->loadVersionSettings($systemSettings, $user->organization_id);
        $this->flashMessage = "Platform v{$this->platformVersion} & Mobile App OTA Version v{$this->latestAppVersion} (+{$this->latestBuildNumber}) saved and published to /api/v1/system/version.";
    }

    public function saveVersionSettings(SystemSettingsAndUpdateService $systemSettings): void
    {
        $this->saveAppVersionSettings($systemSettings);
    }

    public function quickToggleMessagingProvider(int $providerId, ModuleManagerService $modules): void
    {
        $user = auth()->user();
        abort_unless($user && ($user->hasGlobalPropertyScope() || $user->hasPermission('notifications.manage', $user->current_property_id)), 403);

        if (! $modules->isActive(ModuleManagerService::MODULE_SMS_WHATSAPP, $user->organization_id)) {
            return;
        }

        $modelClass = 'Modules\\SmsAndWhatsapp\\Models\\MessagingProviderConfig';
        if (! class_exists($modelClass)) {
            return;
        }

        $prov = $modelClass::query()->where('organization_id', $user->organization_id)->findOrFail($providerId);
        $prov->update(['is_enabled' => ! $prov->is_enabled]);
        $this->flashMessage = "{$prov->display_name} ".($prov->is_enabled ? 'enabled' : 'disabled').' in Settings.';
    }

    public function quickTogglePaymentGateway(int $gatewayId, ModuleManagerService $modules): void
    {
        $user = auth()->user();
        abort_unless($user && ($user->hasGlobalPropertyScope() || $user->hasPermission('notifications.manage', $user->current_property_id)), 403);

        if (! $modules->isActive(ModuleManagerService::MODULE_INDIAN_PAYMENTS, $user->organization_id)) {
            return;
        }

        $modelClass = 'Modules\\IndianPaymentGateways\\Models\\PaymentGatewayConfig';
        if (! class_exists($modelClass)) {
            return;
        }

        $gw = $modelClass::query()->where('organization_id', $user->organization_id)->findOrFail($gatewayId);
        $gw->update(['is_enabled' => ! $gw->is_enabled]);
        $this->flashMessage = "{$gw->display_name} ".($gw->is_enabled ? 'enabled' : 'disabled').' for Checkout.';
    }

    public function saveGoogleOAuthConfig(AuditService $audit, GoogleOAuthConfigService $googleConfig): void
    {
        $user = auth()->user();
        abort_unless($user->hasGlobalPropertyScope() || $user->hasPermission('notifications.manage', $user->current_property_id), 403);

        $validated = $this->validate([
            'googleClientId' => ['nullable', 'string', 'max:255'],
            'googleClientSecret' => ['nullable', 'string', 'max:255'],
            'googleAndroidClientId' => ['nullable', 'string', 'max:255'],
            'googleIosClientId' => ['nullable', 'string', 'max:255'],
            'googleSandboxFallback' => ['boolean'],
        ]);

        $clientId = trim((string) ($validated['googleClientId'] ?? ''));
        $clientSecret = trim((string) ($validated['googleClientSecret'] ?? ''));
        $isLive = $clientId !== '' && $clientSecret !== '';

        $config = IntegrationConfig::query()->updateOrCreate(
            [
                'organization_id' => $user->organization_id,
                'property_id' => null,
                'provider_key' => 'google_oauth',
            ],
            [
                'mode' => $isLive ? 'live' : 'sandbox',
                'is_enabled' => $isLive,
                'encrypted_credentials_json' => [
                    'client_id' => $clientId,
                    'client_secret' => $clientSecret,
                    'android_client_id' => trim((string) ($validated['googleAndroidClientId'] ?? '')),
                    'ios_client_id' => trim((string) ($validated['googleIosClientId'] ?? '')),
                ],
                'settings_json' => [
                    'sandbox_enabled' => (bool) $this->googleSandboxFallback,
                    'status' => $isLive ? 'Live Google OAuth 2.0 active for Web & Mobile' : 'Local Sandbox Mode',
                ],
                'last_verified_at' => $isLive ? now() : null,
            ]
        );

        $googleConfig->refresh();
        $audit->record('integration.google_oauth_updated', $user, $user->organization_id, null, $config, null, [
            'mode' => $config->mode,
            'has_client_id' => $clientId !== '',
        ]);

        $this->flashMessage = $isLive
            ? 'Live Google OAuth 2.0 credentials saved and activated for Web & Flutter App.'
            : 'Google OAuth configuration saved (currently using Sandbox fallback when local).';
    }

    public function toggleRuleFlag(int $ruleId, string $column, AuditService $audit): void
    {
        $user = auth()->user();
        abort_unless($user->hasPermission('notifications.manage', $user->current_property_id), 403);

        $allowed = [
            'notify_guest_email',
            'notify_guest_whatsapp',
            'notify_property_team_email',
            'notify_property_team_whatsapp',
            'notify_owner_email',
            'notify_owner_whatsapp',
            'is_active',
        ];
        if (! in_array($column, $allowed, true)) {
            return;
        }

        $rule = NotificationRule::query()->where('organization_id', $user->organization_id)->findOrFail($ruleId);
        $rule->update([$column => ! $rule->{$column}]);
        $audit->record('notification.rule_toggled', $user, $user->organization_id, $rule->property_id, $rule, null, [$column => $rule->{$column}]);
        $this->flashMessage = "Updated notification routing rule for {$rule->event_key}.";
    }

    public function sendTest(NotificationCentreService $notif, PropertyContext $context): void
    {
        $user = auth()->user();
        abort_unless($user->hasPermission('notifications.manage', $user->current_property_id), 403);

        $this->validate([
            'testRecipient' => ['required', 'string', 'max:150'],
            'testChannel' => ['required', 'in:whatsapp,sms,email'],
        ]);

        $prop = $context->activeProperty($user) ?? Property::query()->where('organization_id', $user->organization_id)->first();
        $log = $notif->sendTestNotification(
            $user->organization_id,
            $prop,
            $this->testChannel,
            $this->testRecipient,
            $this->testEventKey,
            [
                'guest_name' => 'Aarav Chatterjee (Test)',
                'booking_number' => 'HCN-TEST-'.now()->format('His'),
                'property_name' => $prop?->name ?? 'HCN Hospitality Kolkata',
                'check_in' => now()->addDay()->format('d M Y'),
                'check_out' => now()->addDays(3)->format('d M Y'),
                'amount' => '₹4,850.00',
            ]
        );

        $this->lastClickToChatUrl = $log->click_to_chat_url;
        $this->flashMessage = "Test {$this->testChannel} dispatched via {$log->provider_name} with status: {$log->status}.";
    }

    public function retryDelivery(int $logId, NotificationCentreService $notif, PropertyContext $context): void
    {
        $user = auth()->user();
        $log = NotificationLog::query()->where('organization_id', $user->organization_id)->findOrFail($logId);
        if ($log->property_id) {
            $context->assertCanAccessProperty($user, $log->property_id, 'notifications.manage', 'retry_notification');
        } else {
            abort_unless($user->hasPermission('notifications.manage'), 403);
        }

        $retried = $notif->retryLog($log);
        $this->flashMessage = "Retried notification #{$log->id} -> new status: {$retried->status}.";
    }

    public function toggleIntegrationMode(int $configId, AuditService $audit): void
    {
        $user = auth()->user();
        abort_unless($user->hasGlobalPropertyScope() || $user->hasPermission('notifications.manage', $user->current_property_id), 403);

        $cfg = IntegrationConfig::query()->where('organization_id', $user->organization_id)->findOrFail($configId);
        $nextMode = $cfg->mode === 'sandbox' ? 'live' : 'sandbox';
        $cfg->update(['mode' => $nextMode, 'is_enabled' => ! $cfg->is_enabled]);
        $audit->record('integration.toggled', $user, $user->organization_id, $cfg->property_id, $cfg);
        $this->flashMessage = "Integration {$cfg->provider_key} set to {$nextMode} mode.";
    }

    public function viewLog(int $logId): void
    {
        abort_unless(auth()->user()?->isAdminOnly(), 403);
        $this->viewingLogId = $this->viewingLogId === $logId ? null : $logId;
        $this->editingLogId = null;
    }

    public function openEditLog(int $logId): void
    {
        $user = auth()->user();
        abort_unless($user?->isAdminOnly(), 403);

        $log = NotificationLog::query()->where('organization_id', $user->organization_id)->findOrFail($logId);
        $this->editingLogId = $log->id;
        $this->viewingLogId = null;
        $this->editLogRecipient = (string) $log->recipient_address;
        $this->editLogStatus = (string) $log->status;
        $this->editLogContent = (string) ($log->rendered_content ?? '');
    }

    public function saveEditedLog(AuditService $audit): void
    {
        $user = auth()->user();
        abort_unless($user?->isAdminOnly() && $this->editingLogId, 403);

        $log = NotificationLog::query()->where('organization_id', $user->organization_id)->findOrFail($this->editingLogId);
        $log->update([
            'recipient_address' => trim($this->editLogRecipient),
            'status' => trim($this->editLogStatus),
            'rendered_content' => trim($this->editLogContent),
        ]);
        $audit->record('notification_log.admin_updated', $user, $user->organization_id, $log->property_id, $log);
        $this->editingLogId = null;
        $this->flashMessage = "Notification log #{$log->id} updated.";
    }

    public function deleteLog(int $logId, AuditService $audit): void
    {
        $user = auth()->user();
        abort_unless($user?->isAdminOnly(), 403);

        $log = NotificationLog::query()->where('organization_id', $user->organization_id)->findOrFail($logId);
        $audit->record('notification_log.admin_deleted', $user, $user->organization_id, $log->property_id, $log);
        $log->delete();
        $this->viewingLogId = null;
        $this->editingLogId = null;
        $this->flashMessage = 'Notification delivery log deleted.';
    }

    public function startNewTemplate(string $channel = 'email'): void
    {
        $this->editingTemplateId = null;
        $this->tplChannel = in_array($channel, ['email', 'whatsapp', 'sms'], true) ? $channel : 'email';
        $this->tplEventKey = 'booking.confirmed';
        $this->tplName = '';
        $this->tplSubject = '';
        $this->tplBody = 'Namaskar {{guest_name}}, your reservation {{booking_number}} at {{property_name}} ({{check_in}} to {{check_out}}) for {{amount}} has been updated.';
        $this->tplIsActive = true;
    }

    public function editTemplate(int $templateId): void
    {
        $user = auth()->user();
        abort_unless($user && ($user->hasGlobalPropertyScope() || $user->hasPermission('notifications.manage', $user->current_property_id)), 403);

        $tpl = NotificationTemplate::query()
            ->where('organization_id', $user->organization_id)
            ->findOrFail($templateId);

        $this->editingTemplateId = $tpl->id;
        $this->tplEventKey = (string) $tpl->event_key;
        $this->tplChannel = (string) $tpl->channel;
        $this->tplName = (string) $tpl->name;
        $this->tplSubject = (string) ($tpl->subject ?? '');
        $this->tplBody = (string) $tpl->body;
        $this->tplIsActive = (bool) $tpl->is_active;
    }

    public function appendMergeTagToBody(string $tag): void
    {
        $this->tplBody = rtrim($this->tplBody).' {{'.$tag.'}}';
    }

    public function saveTemplate(AuditService $audit): void
    {
        $user = auth()->user();
        abort_unless($user && ($user->hasGlobalPropertyScope() || $user->hasPermission('notifications.manage', $user->current_property_id)), 403);

        $validated = $this->validate([
            'tplEventKey' => ['required', 'string', 'max:80'],
            'tplChannel' => ['required', 'in:email,whatsapp,sms'],
            'tplName' => ['required', 'string', 'max:140'],
            'tplSubject' => ['nullable', 'string', 'max:200'],
            'tplBody' => ['required', 'string', 'max:5000'],
            'tplIsActive' => ['boolean'],
        ]);

        if ($this->editingTemplateId) {
            $tpl = NotificationTemplate::query()
                ->where('organization_id', $user->organization_id)
                ->findOrFail($this->editingTemplateId);

            $tpl->update([
                'event_key' => trim($validated['tplEventKey']),
                'channel' => $validated['tplChannel'],
                'name' => trim($validated['tplName']),
                'subject' => $validated['tplChannel'] === 'email' ? trim((string) ($validated['tplSubject'] ?? '')) : null,
                'body' => trim($validated['tplBody']),
                'is_active' => $this->tplIsActive,
            ]);
            $audit->record('notification_template.updated', $user, $user->organization_id, null, $tpl);
            $this->flashMessage = "Template '{$tpl->name}' ({$tpl->channel}) saved.";
        } else {
            $tpl = NotificationTemplate::query()->create([
                'organization_id' => $user->organization_id,
                'event_key' => trim($validated['tplEventKey']),
                'channel' => $validated['tplChannel'],
                'name' => trim($validated['tplName']),
                'subject' => $validated['tplChannel'] === 'email' ? trim((string) ($validated['tplSubject'] ?? '')) : null,
                'body' => trim($validated['tplBody']),
                'is_active' => $this->tplIsActive,
            ]);
            $audit->record('notification_template.created', $user, $user->organization_id, null, $tpl);
            $this->editingTemplateId = $tpl->id;
            $this->flashMessage = "New {$tpl->channel} template '{$tpl->name}' created.";
        }
    }

    public function toggleTemplateActive(int $templateId, AuditService $audit): void
    {
        $user = auth()->user();
        abort_unless($user && ($user->hasGlobalPropertyScope() || $user->hasPermission('notifications.manage', $user->current_property_id)), 403);

        $tpl = NotificationTemplate::query()
            ->where('organization_id', $user->organization_id)
            ->findOrFail($templateId);

        $tpl->update(['is_active' => ! $tpl->is_active]);
        $audit->record('notification_template.toggled', $user, $user->organization_id, null, $tpl);
        $this->flashMessage = "Template '{$tpl->name}' ".($tpl->is_active ? 'activated' : 'paused').'.';
    }

    public function deleteTemplate(int $templateId, AuditService $audit): void
    {
        $user = auth()->user();
        abort_unless($user?->isAdminOnly(), 403);

        $tpl = NotificationTemplate::query()
            ->where('organization_id', $user->organization_id)
            ->findOrFail($templateId);

        $name = $tpl->name;
        $audit->record('notification_template.deleted', $user, $user->organization_id, null, $tpl);
        $tpl->delete();
        if ($this->editingTemplateId === $templateId) {
            $this->startNewTemplate('email');
        }
        $this->flashMessage = "Template '{$name}' deleted.";
    }

    public function render(
        PropertyContext $context,
        ModuleManagerService $modules,
        SystemSettingsAndUpdateService $systemSettings
    ): View {
        $user = auth()->user();
        $scopeIds = $context->scopedPropertyIds($user);
        $orgId = $user->organization_id;

        $smsModuleActive = $modules->isActive(ModuleManagerService::MODULE_SMS_WHATSAPP, $orgId);
        $smsProviders = $smsModuleActive && $modules->smsWhatsappService()
            ? $modules->smsWhatsappService()->ensureCatalogSeeded($orgId)
            : collect();

        $pgModuleActive = $modules->isActive(ModuleManagerService::MODULE_INDIAN_PAYMENTS, $orgId);
        $paymentGateways = $pgModuleActive && $modules->indianPaymentsService()
            ? $modules->indianPaymentsService()->ensureCatalogSeeded($orgId)
            : collect();

        return view('livewire.admin.notification-and-settings-centre', [
            'isAdmin' => (bool) $user?->isAdminOnly(),
            'versionMeta' => $systemSettings->getVersionConfig($orgId),
            'smsModuleActive' => $smsModuleActive,
            'smsProviders' => $smsProviders,
            'pgModuleActive' => $pgModuleActive,
            'paymentGateways' => $paymentGateways,
            'rules' => NotificationRule::query()->with('property:id,code')
                ->where('organization_id', $orgId)
                ->when(! $user->hasGlobalPropertyScope(), fn ($q) => $q->where(fn ($sub) => $sub->whereNull('property_id')->orWhereIn('property_id', $scopeIds ?: [0])))
                ->orderBy('event_key')
                ->get(),
            'templates' => NotificationTemplate::query()
                ->where('organization_id', $orgId)
                ->when($this->templateChannelFilter !== 'all', fn ($q) => $q->where('channel', $this->templateChannelFilter))
                ->orderBy('channel')
                ->orderBy('event_key')
                ->get(),
            'logs' => NotificationLog::query()->with('property:id,code')
                ->where('organization_id', $orgId)
                ->when(! $user->hasGlobalPropertyScope(), fn ($q) => $q->where(fn ($sub) => $sub->whereNull('property_id')->orWhereIn('property_id', $scopeIds ?: [0])))
                ->latest()
                ->limit(150)
                ->get(),
            'integrations' => IntegrationConfig::query()->where('organization_id', $orgId)->orderBy('provider_key')->get(),
        ]);
    }
}
