<?php

namespace App\Livewire\Admin;

use App\Models\AuditLog;
use App\Services\PropertyContext;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.admin')]
#[Title('Immutable Audit Logs | HCN Control Centre')]
class AuditLogViewer extends Component
{
    public string $eventFilter = '';

    public function mount(): void
    {
        $user = auth()->user();
        abort_unless($user->hasPermission('audit.view', $user->current_property_id), 403);
    }

    public function render(PropertyContext $context)
    {
        $user = auth()->user();
        $scopeIds = $context->scopedPropertyIds($user);

        $logs = AuditLog::query()
            ->with(['actor:id,name,email', 'property:id,code'])
            ->where('organization_id', $user->organization_id)
            ->when(! $user->hasGlobalPropertyScope(), fn ($q) => $q->whereIn('property_id', $scopeIds ?: [0]))
            ->when(trim($this->eventFilter) !== '', fn ($q) => $q->where('action', 'like', '%'.trim($this->eventFilter).'%'))
            ->latest('created_at')
            ->limit(250)
            ->get();

        return view('livewire.admin.audit-log-viewer', [
            'logs' => $logs,
        ]);
    }
}
