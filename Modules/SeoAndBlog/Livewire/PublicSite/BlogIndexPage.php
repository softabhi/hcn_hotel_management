<?php

namespace Modules\SeoAndBlog\Livewire\PublicSite;

use App\Services\ModuleManagerService;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Modules\SeoAndBlog\Models\BlogCategory;
use Modules\SeoAndBlog\Services\SeoAndBlogService;

#[Layout('layouts.public')]
#[Title('Kolkata Hospitality Journal & Neighbourhood Guides | HCN Hospitality')]
class BlogIndexPage extends Component
{
    public string $category = '';

    public string $search = '';

    public function mount(ModuleManagerService $modules): void
    {
        abort_unless($modules->isActive(ModuleManagerService::MODULE_SEO_BLOG), 404);
    }

    public function selectCategory(string $slug): void
    {
        $this->category = $slug;
    }

    public function render(SeoAndBlogService $service, ModuleManagerService $modules)
    {
        abort_unless($modules->isActive(ModuleManagerService::MODULE_SEO_BLOG), 404);

        $categories = BlogCategory::query()
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->get();

        $posts = $service->publicPostsPayload(
            $this->category !== '' ? $this->category : null,
            $this->search !== '' ? $this->search : null,
            30
        );

        return view('seo-blog::public.blog-index', [
            'categories' => $categories,
            'posts' => $posts,
        ]);
    }
}
