<?php

namespace App\Livewire\PublicSite;

use App\Models\Property;
use App\Services\CmsContentService;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.public')]
#[Title('Frequently Asked Questions | HCN Hospitality')]
class FaqPage extends Component
{
    public string $selectedCategory = 'all';

    public ?int $openIndex = 0;

    public function selectCategory(string $category): void
    {
        $this->selectedCategory = $category;
        $this->openIndex = 0;
    }

    public function toggleItem(int $index): void
    {
        $this->openIndex = $this->openIndex === $index ? null : $index;
    }

    public function render(CmsContentService $cms)
    {
        $allFaqs = $cms->getSection('faqs');
        $categories = collect($allFaqs)->pluck('category')->filter()->unique()->values()->all();
        $filtered = $this->selectedCategory === 'all'
            ? $allFaqs
            : collect($allFaqs)->where('category', $this->selectedCategory)->values()->all();

        return view('livewire.public-site.faq-page', [
            'properties' => Property::query()->active()->orderBy('name')->get(),
            'faqs' => $filtered,
            'categories' => $categories,
            'totalFaqsCount' => count($allFaqs),
        ]);
    }
}
