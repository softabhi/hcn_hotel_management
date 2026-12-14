<?php

namespace App\Livewire\Admin;

use Illuminate\Contracts\View\View;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.admin')]
#[Title('Module Uninstalled | HCN Control Centre')]
class ModuleUninstalledNotice extends Component
{
    public function render(): View
    {
        return view('livewire.admin.module-uninstalled-notice');
    }
}
