<?php

namespace App\Livewire\Admin;

use App\Services\PropertyContext;
use Livewire\Component;

class PropertySwitcher extends Component
{
    public ?string $selectedPropertyId = '';

    public function mount(PropertyContext $context): void
    {
        $activeId = $context->activePropertyId(auth()->user());
        $this->selectedPropertyId = $activeId !== null ? (string) $activeId : '';
    }

    public function updatedSelectedPropertyId($value, PropertyContext $context): void
    {
        $user = auth()->user();
        abort_unless($user && $user->isAdminOnly(), 403);

        $target = ($value === '' || $value === null) ? null : (int) $value;
        $context->switchProperty($user, $target);

        $this->redirect(request()->header('Referer') ?: route('admin.dashboard'), navigate: true);
    }

    public function render(PropertyContext $context)
    {
        $user = auth()->user();
        if (! $user || ! $user->isAdminOnly()) {
            return '<div></div>';
        }

        return view('livewire.admin.property-switcher', [
            'properties' => $context->accessibleProperties($user),
            'canUseGlobalScope' => $user->hasGlobalPropertyScope(),
        ]);
    }
}
