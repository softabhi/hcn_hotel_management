<?php

namespace App\Livewire\PublicSite;

use App\Models\Coupon;
use App\Models\Property;
use App\Services\CmsContentService;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.public')]
#[Title('Curated Offers & Seasonal Packages | HCN Hospitality')]
class OffersPage extends Component
{
    public function render(CmsContentService $cms)
    {
        return view('livewire.public-site.offers-page', [
            'coupons' => Coupon::query()->with('property')->where('is_active', true)->where('is_public', true)->get(),
            'properties' => Property::query()->active()->get(),
            'cmsHero' => $cms->getSection('home_hero'),
        ]);
    }
}
