<?php

namespace Modules\IndianPaymentGateways\Livewire\Admin;

use App\Services\AuditService;
use App\Services\ModuleManagerService;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Modules\IndianPaymentGateways\Models\PaymentGatewayConfig;
use Modules\IndianPaymentGateways\Models\PaymentGatewayTransaction;
use Modules\IndianPaymentGateways\Services\IndianPaymentGatewayService;

#[Layout('layouts.admin')]
#[Title('Indian Payment Gateways & Dynamic UPI Hub | HCN Control Centre')]
class PaymentGatewaysConsole extends Component
{
    public string $activeTab = 'gateways';

    public ?int $editingConfigId = null;

    /** @var array<string, string> */
    public array $credentialInputs = [];

    public string $configMode = 'sandbox';

    public bool $configEnabled = true;

    public bool $configDefault = false;

    public string $configFeePercent = '0';

    public string $configWebhookSecret = '';

    // Test Checkout Simulator
    public string $testGatewayCode = 'razorpay';

    public string $testRail = 'upi_intent';

    public string $testAmount = '1250';

    // Admin Transaction View/Edit Modal
    public ?string $txModalMode = null;

    public ?int $txModalId = null;

    /** @var array<string, string> */
    public array $txForm = [];

    public ?string $flashMessage = null;

    public ?string $errorMessage = null;

    public function mount(ModuleManagerService $modules, IndianPaymentGatewayService $service): void
    {
        $user = auth()->user();
        abort_unless($user !== null, 403);
        abort_unless($modules->isActive(ModuleManagerService::MODULE_INDIAN_PAYMENTS, $user->organization_id), 403);

        $configs = $service->ensureCatalogSeeded($user->organization_id);
        if ($configs->isNotEmpty()) {
            $this->selectGatewayForSetup($configs->first()->id);
        }
    }

    public function selectGatewayForSetup(int $configId): void
    {
        $cfg = PaymentGatewayConfig::query()->findOrFail($configId);
        $this->editingConfigId = $cfg->id;
        $this->configMode = $cfg->mode;
        $this->configEnabled = (bool) $cfg->is_enabled;
        $this->configDefault = (bool) $cfg->is_default;
        $this->configFeePercent = (string) $cfg->convenience_fee_percent;
        $this->configWebhookSecret = (string) ($cfg->webhook_secret ?? '');

        $savedCreds = is_array($cfg->credentials_json) ? $cfg->credentials_json : [];
        $fields = is_array($cfg->credential_fields_json) ? $cfg->credential_fields_json : [];
        $this->credentialInputs = [];
        foreach (array_keys($fields) as $fKey) {
            $this->credentialInputs[$fKey] = (string) ($savedCreds[$fKey] ?? '');
        }
    }

    public function saveGatewayConfig(AuditService $audit): void
    {
        $user = auth()->user();
        abort_unless($user && ($user->isAdminOnly() || $user->hasPermission('finance.manage') || $user->hasPermission('notifications.manage')), 403);

        $cfg = PaymentGatewayConfig::query()->where('organization_id', $user->organization_id)->findOrFail($this->editingConfigId);

        if ($this->configDefault) {
            PaymentGatewayConfig::query()
                ->where('organization_id', $user->organization_id)
                ->where('id', '!=', $cfg->id)
                ->update(['is_default' => false]);
        }

        $cleanCreds = [];
        foreach ($this->credentialInputs as $k => $v) {
            $cleanCreds[$k] = trim((string) $v);
        }

        $cfg->update([
            'mode' => in_array($this->configMode, ['sandbox', 'live'], true) ? $this->configMode : 'sandbox',
            'is_enabled' => $this->configEnabled,
            'is_default' => $this->configDefault,
            'convenience_fee_percent' => max(0, min(10, (float) $this->configFeePercent)),
            'webhook_secret' => trim($this->configWebhookSecret) ?: $cfg->webhook_secret,
            'credentials_json' => $cleanCreds,
            'last_tested_at' => now(),
        ]);

        $audit->record('payment_gateway.configured', $user, $user->organization_id, null, $cfg);
        $this->errorMessage = null;
        $this->flashMessage = "{$cfg->display_name} API configuration saved ({$cfg->mode} · ".($cfg->is_enabled ? 'Enabled' : 'Disabled').').';
    }

    public function quickToggleGateway(int $configId, AuditService $audit): void
    {
        $user = auth()->user();
        $cfg = PaymentGatewayConfig::query()->where('organization_id', $user->organization_id)->findOrFail($configId);
        $cfg->update(['is_enabled' => ! $cfg->is_enabled]);
        $audit->record('payment_gateway.toggled', $user, $user->organization_id, null, $cfg);
        $this->flashMessage = "{$cfg->display_name} ".($cfg->is_enabled ? 'enabled across Website & Flutter App.' : 'disabled.');
    }

    public function runTestPaymentFlow(IndianPaymentGatewayService $service): void
    {
        try {
            $user = auth()->user();
            $session = $service->initiatePayment([
                'organization_id' => $user->organization_id,
                'gateway_code' => $this->testGatewayCode,
                'payment_rail' => $this->testRail,
                'amount' => max(1, (float) $this->testAmount),
                'payer_name' => $user->name.' (Admin Test)',
                'payer_email' => $user->email,
            ], $user);

            $tx = $service->verifyAndCapturePayment([
                'transaction_ref' => $session['transaction_ref'],
                'verification_signature' => $session['verification_signature'],
                'utr_or_bank_ref' => 'TESTUTR'.now()->format('His'),
            ], $user);

            $this->errorMessage = null;
            $this->flashMessage = "End-to-End Test Succeeded: {$tx->transaction_ref} via {$tx->gateway_code} ({$tx->payment_rail}) · ₹".number_format((float) $tx->amount, 2).' verified & captured.';
        } catch (\Throwable $e) {
            $this->errorMessage = $e->getMessage();
        }
    }

    public function openTxModal(int $id, string $mode = 'view'): void
    {
        $user = auth()->user();
        abort_unless($user && $user->isAdminOnly(), 403);

        $tx = PaymentGatewayTransaction::query()->findOrFail($id);
        $this->txModalId = $tx->id;
        $this->txModalMode = $mode;
        $this->txForm = [
            'transaction_ref' => $tx->transaction_ref,
            'gateway_code' => $tx->gateway_code,
            'payment_rail' => $tx->payment_rail,
            'amount' => (string) $tx->amount,
            'utr_or_bank_ref' => (string) ($tx->utr_or_bank_ref ?? ''),
            'status' => $tx->status,
            'payer_name' => (string) ($tx->payer_name ?? ''),
        ];
    }

    public function closeTxModal(): void
    {
        $this->txModalId = null;
        $this->txModalMode = null;
        $this->txForm = [];
    }

    public function saveTxModal(AuditService $audit): void
    {
        $user = auth()->user();
        abort_unless($user && $user->isAdminOnly(), 403);

        $tx = PaymentGatewayTransaction::query()->findOrFail($this->txModalId);
        $tx->update([
            'utr_or_bank_ref' => trim((string) ($this->txForm['utr_or_bank_ref'] ?? '')) ?: null,
            'status' => (string) ($this->txForm['status'] ?? $tx->status),
            'payer_name' => trim((string) ($this->txForm['payer_name'] ?? '')) ?: null,
        ]);
        $audit->record('payment_gateway.tx_updated', $user, $tx->organization_id, $tx->property_id, $tx);
        $this->closeTxModal();
        $this->flashMessage = "Transaction {$tx->transaction_ref} updated.";
    }

    public function deleteTx(int $id, AuditService $audit): void
    {
        $user = auth()->user();
        abort_unless($user && $user->isAdminOnly(), 403);

        $tx = PaymentGatewayTransaction::query()->findOrFail($id);
        $audit->record('payment_gateway.tx_deleted', $user, $tx->organization_id, $tx->property_id, $tx);
        $tx->delete();
        $this->flashMessage = 'Gateway transaction log deleted.';
    }

    public function render(IndianPaymentGatewayService $service): View
    {
        $user = auth()->user();
        $configs = $service->ensureCatalogSeeded($user->organization_id);
        $editingConfig = $this->editingConfigId ? $configs->firstWhere('id', $this->editingConfigId) : $configs->first();

        $transactions = PaymentGatewayTransaction::query()
            ->with(['booking:id,booking_number', 'property:id,code'])
            ->where('organization_id', $user->organization_id)
            ->latest('id')
            ->limit(150)
            ->get();

        return view('indian-payments::admin.payment-gateways-console', [
            'configs' => $configs,
            'editingConfig' => $editingConfig,
            'rails' => $service->paymentRails(),
            'transactions' => $transactions,
            'isAdminOnly' => $user?->isAdminOnly() ?? false,
        ]);
    }
}
