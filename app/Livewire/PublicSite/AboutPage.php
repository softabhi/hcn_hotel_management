<?php

namespace App\Livewire\PublicSite;

use App\Models\Organization;
use App\Models\Property;
use App\Services\CmsContentService;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.public')]
#[Title('Our Heritage & Philosophy | HCN Hospitality Collection')]
class AboutPage extends Component
{
    public function render(CmsContentService $cms)
    {
        return view('livewire.public-site.about-page', [
            'organization' => Organization::query()->first(),
            'properties' => Property::query()->active()->withCount(['roomTypes', 'rooms', 'beds'])->orderBy('name')->get(),
            'cmsAbout' => $cms->getSection('about_page'),
            'cmsStats' => $cms->getSection('home_stats'),
        ]);
    }
}
