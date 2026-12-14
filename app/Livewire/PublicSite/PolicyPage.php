<?php

namespace App\Livewire\PublicSite;

use App\Models\Organization;
use App\Services\CmsContentService;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.public')]
class PolicyPage extends Component
{
    public string $type = 'terms';

    public function mount(string $type): void
    {
        abort_unless(in_array($type, ['terms', 'privacy', 'cancellation', 'accessibility'], true), 404);
        $this->type = $type;
    }

    public function render(CmsContentService $cms)
    {
        $titles = [
            'terms' => 'Terms of Stay & Guest Conduct',
            'privacy' => 'Guest Data Privacy & Document Retention',
            'cancellation' => 'Cancellation, Hold Expiry & Refund Policy',
            'accessibility' => 'Digital & Physical Accessibility Commitment',
        ];

        $policies = $cms->getSection('policies');

        return view('livewire.public-site.policy-page', [
            'pageTitle' => $titles[$this->type],
            'organization' => Organization::query()->first(),
            'policyDoc' => $policies[$this->type] ?? null,
        ])->layoutData(['title' => $titles[$this->type].' | HCN Hospitality']);
    }
}
