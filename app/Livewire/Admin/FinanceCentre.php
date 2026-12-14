<?php

namespace App\Livewire\Admin;

use App\Models\CashShift;
use App\Models\CreditNote;
use App\Models\Expense;
use App\Models\Invoice;
use App\Models\Payment;
use App\Models\Vendor;
use App\Services\AuditService;
use App\Services\FolioAndBillingService;
use App\Services\PropertyContext;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.admin')]
#[Title('Finance, GST Invoices & Cash Shifts | HCN Control Centre')]
class FinanceCentre extends Component
{
    public int $propertyId = 0;

    // Cash shift
    public float $openingCash = 2000;

    public float $countedCash = 0;

    public string $shiftNotes = '';

    // Expense entry
    public ?int $vendorId = null;

    public string $expCategory = 'utilities';

    public string $expTitle = '';

    public float $expAmount = 0;

    public string $expDate = '';

    public string $expMethod = 'bank_transfer';

    // Credit note
    public ?int $creditInvoiceId = null;

    public float $creditAmount = 0;

    public string $creditReason = 'Post-checkout billing adjustment';

    public ?string $flashMessage = null;

    public ?string $errorMessage = null;

    public function mount(PropertyContext $context): void
    {
        $user = auth()->user();
        abort_unless($user->hasPermission('finance.view', $user->current_property_id), 403);
        $props = $context->accessibleProperties($user);
        $this->propertyId = $context->activePropertyId($user) ?? ($props->first()?->id ?? 0);
        $this->expDate = now()->toDateString();
    }

    public function openShift(PropertyContext $context, FolioAndBillingService $billing): void
    {
        $user = auth()->user();
        $prop = $context->assertCanAccessProperty($user, $this->propertyId, 'finance.cash_shift', 'open_cash_shift');

        try {
            $billing->openCashShift($prop->organization_id, $prop->id, $user, $this->openingCash);
            $this->errorMessage = null;
            $this->flashMessage = "Cash drawer shift opened for {$prop->code} with float ₹".number_format($this->openingCash, 2).'.';
        } catch (\Throwable $e) {
            $this->errorMessage = $e->getMessage();
        }
    }

    public function closeActiveShift(int $shiftId, PropertyContext $context, FolioAndBillingService $billing): void
    {
        $user = auth()->user();
        $shift = CashShift::query()->findOrFail($shiftId);
        $context->assertCanAccessProperty($user, $shift->property_id, 'finance.cash_shift', 'close_cash_shift');

        $closed = $billing->closeCashShift($shift, $this->countedCash, $this->shiftNotes ?: null, $user);
        $this->flashMessage = 'Shift closed. Variance recorded: ₹'.number_format($closed->variance_amount, 2).'.';
    }

    public function recordExpense(PropertyContext $context, AuditService $audit): void
    {
        $user = auth()->user();
        $prop = $context->assertCanAccessProperty($user, $this->propertyId, 'finance.expenses', 'create_expense');

        $this->validate([
            'expTitle' => ['required', 'string', 'max:150'],
            'expAmount' => ['required', 'numeric', 'min:1'],
            'expDate' => ['required', 'date'],
        ]);

        $expense = Expense::query()->create([
            'organization_id' => $prop->organization_id,
            'property_id' => $prop->id,
            'vendor_id' => $this->vendorId ?: null,
            'category' => $this->expCategory,
            'title' => $this->expTitle,
            'amount' => $this->expAmount,
            'expense_date' => $this->expDate,
            'payment_method' => $this->expMethod,
            'approval_status' => $user->hasGlobalPropertyScope() || $user->hasPermission('finance.refund', $prop->id) ? 'approved' : 'pending',
            'recorded_by_user_id' => $user->id,
            'approved_by_user_id' => $user->hasPermission('finance.refund', $prop->id) ? $user->id : null,
        ]);

        $audit->record('finance.expense_recorded', $user, $prop->organization_id, $prop->id, $expense);
        $this->reset(['expTitle', 'expAmount']);
        $this->flashMessage = "Expense '{$expense->title}' logged ({$expense->approval_status}).";
    }

    public function createCreditNote(PropertyContext $context, FolioAndBillingService $billing): void
    {
        $user = auth()->user();
        abort_unless($user->hasPermission('finance.refund', $this->propertyId), 403);

        $this->validate([
            'creditInvoiceId' => ['required', 'exists:invoices,id'],
            'creditAmount' => ['required', 'numeric', 'min:1'],
            'creditReason' => ['required', 'string', 'max:200'],
        ]);

        $inv = Invoice::query()->findOrFail($this->creditInvoiceId);
        $context->assertCanAccessProperty($user, $inv->property_id, 'finance.refund', 'issue_credit_note');

        $cn = $billing->issueCreditNote($inv, $this->creditAmount, $this->creditReason, $user);
        $this->reset(['creditAmount']);
        $this->flashMessage = "Credit Note {$cn->credit_note_number} issued.";
    }

    public function deleteInvoice(int $invoiceId, FolioAndBillingService $billing): void
    {
        $user = auth()->user();
        abort_unless($user && $user->isAdminOnly(), 403, 'Only Admin users may delete tax invoices.');

        $inv = Invoice::query()->findOrFail($invoiceId);
        $invNo = $inv->invoice_number;
        $billing->deleteInvoice($inv, $user);
        $this->flashMessage = "Tax Invoice {$invNo} deleted by Admin.";
    }

    public function render(PropertyContext $context)
    {
        $user = auth()->user();
        $properties = $context->accessibleProperties($user);
        $scopeIds = $context->scopedPropertyIds($user);

        if (! $properties->contains('id', $this->propertyId)) {
            $this->propertyId = $properties->first()?->id ?? 0;
        }

        return view('livewire.admin.finance-centre', [
            'properties' => $properties,
            'invoices' => Invoice::query()->with(['property:id,code', 'booking:id,booking_number', 'guest:id,full_name'])
                ->whereIn('property_id', $scopeIds ?: [0])->latest()->limit(200)->get(),
            'payments' => Payment::query()->with(['property:id,code', 'booking:id,booking_number'])
                ->whereIn('property_id', $scopeIds ?: [0])->latest()->limit(200)->get(),
            'creditNotes' => CreditNote::query()->with(['invoice:id,invoice_number'])
                ->whereIn('property_id', $scopeIds ?: [0])->latest()->limit(100)->get(),
            'expenses' => Expense::query()->with(['property:id,code', 'vendor:id,name'])
                ->whereIn('property_id', $scopeIds ?: [0])->latest()->limit(200)->get(),
            'vendors' => Vendor::query()->where('organization_id', $user->organization_id)->where('is_active', true)->get(),
            'shifts' => CashShift::query()->with(['user:id,name', 'property:id,code'])
                ->whereIn('property_id', $scopeIds ?: [0])->latest()->limit(100)->get(),
        ]);
    }
}
