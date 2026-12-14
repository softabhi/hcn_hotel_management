<?php

namespace Modules\SmsAndWhatsapp\Livewire\Admin;

use App\Services\AuditService;
use App\Services\ModuleManagerService;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Modules\SmsAndWhatsapp\Models\MessagingDispatchLog;
use Modules\SmsAndWhatsapp\Models\MessagingProviderConfig;
use Modules\SmsAndWhatsapp\Services\SmsAndWhatsappService;

#[Layout('layouts.admin')]
#[Title('SMS & WhatsApp Multi-Provider Automation Hub | HCN Control Centre')]
class SmsAndWhatsappConsole extends Component
{
    public string $channelFilter = 'all';

    public ?int $editingId = null;

    public string $providerMode = 'sandbox';

    public bool $providerEnabled = true;

    public bool $providerDefault = false;

    public string $senderId = 'HCNHTL';

    public string $dltEntityId = '';

    /** @var array<string, string> */
    public array $credentialInputs = [];

    // Live Test Sender
    public string $testChannel = 'whatsapp';

    public string $testRecipient = '+919830040018';

    public string $testMessage = 'Namaskar from HCN Hospitality Kolkata! Your suite reservation HCN-TEST-101 is confirmed.';

    // Admin Log Modal
    public ?string $logModalMode = null;

    public ?int $logModalId = null;

    /** @var array<string, string> */
    public array $logForm = [];

    public ?string $flashMessage = null;

    public function mount(ModuleManagerService $modules, SmsAndWhatsappService $service): void
    {
        $user = auth()->user();
        abort_unless($user !== null, 403);
        abort_unless($modules->isActive(ModuleManagerService::MODULE_SMS_WHATSAPP, $user->organization_id), 403);

        $configs = $service->ensureCatalogSeeded($user->organization_id);
        if ($configs->isNotEmpty()) {
            $this->selectProvider($configs->first()->id);
        }
    }

    public function selectProvider(int $id): void
    {
        $cfg = MessagingProviderConfig::query()->findOrFail($id);
        $this->editingId = $cfg->id;
        $this->providerMode = $cfg->mode;
        $this->providerEnabled = (bool) $cfg->is_enabled;
        $this->providerDefault = (bool) $cfg->is_default;
        $this->senderId = (string) ($cfg->sender_id ?? 'HCNHTL');
        $this->dltEntityId = (string) ($cfg->dlt_entity_id ?? '');

        $saved = is_array($cfg->credentials_json) ? $cfg->credentials_json : [];
        $fields = is_array($cfg->credential_fields_json) ? $cfg->credential_fields_json : [];
        $this->credentialInputs = [];
        foreach (array_keys($fields) as $fKey) {
            $this->credentialInputs[$fKey] = (string) ($saved[$fKey] ?? '');
        }
    }

    public function saveProviderConfig(AuditService $audit): void
    {
        $user = auth()->user();
        $cfg = MessagingProviderConfig::query()->where('organization_id', $user->organization_id)->findOrFail($this->editingId);

        if ($this->providerDefault) {
            MessagingProviderConfig::query()
                ->where('organization_id', $user->organization_id)
                ->where('channel', $cfg->channel)
                ->where('id', '!=', $cfg->id)
                ->update(['is_default' => false]);
        }

        $clean = [];
        foreach ($this->credentialInputs as $k => $v) {
            $clean[$k] = trim((string) $v);
        }

        $cfg->update([
            'mode' => in_array($this->providerMode, ['sandbox', 'live'], true) ? $this->providerMode : 'sandbox',
            'is_enabled' => $this->providerEnabled,
            'is_default' => $this->providerDefault,
            'sender_id' => strtoupper(trim($this->senderId)) ?: null,
            'dlt_entity_id' => trim($this->dltEntityId) ?: null,
            'credentials_json' => $clean,
        ]);

        $audit->record('messaging.provider_configured', $user, $user->organization_id, null, $cfg);
        $this->flashMessage = "{$cfg->display_name} saved & ".($cfg->is_enabled ? 'activated!' : 'disabled.');
    }

    public function toggleProvider(int $id, AuditService $audit): void
    {
        $user = auth()->user();
        $cfg = MessagingProviderConfig::query()->where('organization_id', $user->organization_id)->findOrFail($id);
        $cfg->update(['is_enabled' => ! $cfg->is_enabled]);
        $audit->record('messaging.provider_toggled', $user, $user->organization_id, null, $cfg);
        $this->flashMessage = "{$cfg->display_name} ".($cfg->is_enabled ? 'enabled.' : 'disabled.');
    }

    public function sendTestDispatch(SmsAndWhatsappService $service): void
    {
        $this->validate([
            'testRecipient' => ['required', 'string', 'min:8', 'max:40'],
            'testMessage' => ['required', 'string', 'min:3', 'max:1000'],
        ]);

        $log = $service->dispatchMessage(
            $this->testChannel,
            $this->testRecipient,
            $this->testMessage,
            'admin.test_dispatch',
            auth()->user()?->organization_id
        );

        $this->flashMessage = "Dispatched {$log->dispatch_ref} via {$log->provider_code} -> Status: {$log->status}.";
    }

    public function openLogModal(int $id, string $mode = 'view'): void
    {
        $user = auth()->user();
        abort_unless($user && $user->isAdminOnly(), 403);

        $log = MessagingDispatchLog::query()->findOrFail($id);
        $this->logModalId = $log->id;
        $this->logModalMode = $mode;
        $this->logForm = [
            'dispatch_ref' => $log->dispatch_ref,
            'channel' => $log->channel,
            'provider_code' => $log->provider_code,
            'recipient_phone' => $log->recipient_phone,
            'status' => $log->status,
            'message_body' => $log->message_body,
        ];
    }

    public function closeLogModal(): void
    {
        $this->logModalId = null;
        $this->logModalMode = null;
        $this->logForm = [];
    }

    public function saveLogModal(): void
    {
        $user = auth()->user();
        abort_unless($user && $user->isAdminOnly(), 403);

        $log = MessagingDispatchLog::query()->findOrFail($this->logModalId);
        $log->update([
            'recipient_phone' => trim((string) ($this->logForm['recipient_phone'] ?? $log->recipient_phone)),
            'status' => (string) ($this->logForm['status'] ?? $log->status),
            'message_body' => trim((string) ($this->logForm['message_body'] ?? $log->message_body)),
        ]);
        $this->closeLogModal();
        $this->flashMessage = "Updated dispatch log {$log->dispatch_ref}.";
    }

    public function deleteLog(int $id): void
    {
        $user = auth()->user();
        abort_unless($user && $user->isAdminOnly(), 403);

        MessagingDispatchLog::query()->findOrFail($id)->delete();
        $this->flashMessage = 'Dispatch log deleted.';
    }

    public function render(SmsAndWhatsappService $service): View
    {
        $user = auth()->user();
        $allConfigs = $service->ensureCatalogSeeded($user->organization_id);
        $configs = $this->channelFilter === 'all'
            ? $allConfigs
            : $allConfigs->where('channel', $this->channelFilter)->values();

        $editing = $this->editingId ? $allConfigs->firstWhere('id', $this->editingId) : $allConfigs->first();

        $logs = MessagingDispatchLog::query()
            ->where('organization_id', $user->organization_id)
            ->latest('id')
            ->limit(100)
            ->get();

        return view('sms-whatsapp::admin.sms-and-whatsapp-console', [
            'configs' => $configs,
            'editing' => $editing,
            'logs' => $logs,
            'isAdminOnly' => $user?->isAdminOnly() ?? false,
        ]);
    }
}
