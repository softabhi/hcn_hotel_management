<?php

namespace App\Livewire\Admin;

use App\Models\Property;
use App\Models\SeoPage;
use App\Models\SeoRedirect;
use App\Services\AuditService;
use App\Services\CmsContentService;
use App\Services\ModuleManagerService;
use App\Services\SeoService;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.admin')]
#[Title('SEO & Sitemap Suite | HCN Control Centre')]
class SeoManager extends Component
{
    public string $activeTab = 'pages';

    // Selected SeoPage editor
    public ?int $editingPageId = null;

    public string $routeKey = '';

    public string $pageLabel = '';

    public string $pathPattern = '';

    public string $metaTitle = '';

    public string $metaDescription = '';

    public string $metaKeywords = '';

    public string $focusKeyword = '';

    public string $canonicalUrl = '';

    public string $ogTitle = '';

    public string $ogDescription = '';

    public string $ogImage = '/images/hospitality/hero-sanctuary.svg';

    public string $twitterCard = 'summary_large_image';

    public string $robots = 'index, follow';

    public string $schemaType = 'WebPage';

    public string $sitemapPriority = '0.8';

    public string $sitemapChangefreq = 'weekly';

    public bool $includeInSitemap = true;

    // Property SEO editor
    public ?int $editingPropertyId = null;

    public string $propMetaTitle = '';

    public string $propMetaDescription = '';

    public string $propMetaKeywords = '';

    public string $propCanonicalUrl = '';

    public string $propOgImage = '';

    public string $propRobots = 'index, follow';

    // Global Technical SEO
    public array $seoGlobal = [];

    // Redirect creation
    public string $redirectSource = '';

    public string $redirectTarget = '/properties';

    public int $redirectCode = 301;

    public string $redirectNotes = '';

    public ?string $flashMessage = null;

    public function mount(CmsContentService $cms): void
    {
        $user = auth()->user();
        abort_unless($user->hasPermission('seo.manage', $user->current_property_id), 403);
        abort_unless(app(ModuleManagerService::class)->isActive(ModuleManagerService::MODULE_SEO_BLOG, $user->organization_id), 404);

        $this->seoGlobal = $cms->getSection('seo_global', $user->organization_id);

        $firstPage = SeoPage::query()->where('organization_id', $user->organization_id)->orderByDesc('sitemap_priority')->first();
        if ($firstPage) {
            $this->selectPage($firstPage->id);
        }

        $firstProp = Property::query()->where('organization_id', $user->organization_id)->orderBy('id')->first();
        if ($firstProp) {
            $this->selectProperty($firstProp->id);
        }
    }

    public function switchTab(string $tab): void
    {
        if (in_array($tab, ['pages', 'properties', 'global', 'redirects'], true)) {
            $this->activeTab = $tab;
        }
    }

    public function selectPage(int $pageId): void
    {
        $user = auth()->user();
        $page = SeoPage::query()->where('organization_id', $user->organization_id)->findOrFail($pageId);

        $this->editingPageId = $page->id;
        $this->routeKey = (string) $page->route_key;
        $this->pageLabel = (string) $page->page_label;
        $this->pathPattern = (string) $page->path_pattern;
        $this->metaTitle = (string) ($page->meta_title ?? '');
        $this->metaDescription = (string) ($page->meta_description ?? '');
        $this->metaKeywords = (string) ($page->meta_keywords ?? '');
        $this->focusKeyword = (string) ($page->focus_keyword ?? '');
        $this->canonicalUrl = (string) ($page->canonical_url ?? '');
        $this->ogTitle = (string) ($page->og_title ?? '');
        $this->ogDescription = (string) ($page->og_description ?? '');
        $this->ogImage = (string) ($page->og_image ?? '/images/hospitality/hero-sanctuary.svg');
        $this->twitterCard = (string) ($page->twitter_card ?? 'summary_large_image');
        $this->robots = (string) ($page->robots ?? 'index, follow');
        $this->schemaType = (string) ($page->schema_type ?? 'WebPage');
        $this->sitemapPriority = number_format((float) ($page->sitemap_priority ?? 0.8), 1, '.', '');
        $this->sitemapChangefreq = (string) ($page->sitemap_changefreq ?? 'weekly');
        $this->includeInSitemap = (bool) $page->include_in_sitemap;
    }

    public function startNewPageRule(): void
    {
        $this->editingPageId = null;
        $this->routeKey = '';
        $this->pageLabel = '';
        $this->pathPattern = '/';
        $this->metaTitle = '';
        $this->metaDescription = '';
        $this->metaKeywords = '';
        $this->focusKeyword = '';
        $this->canonicalUrl = '';
        $this->ogTitle = '';
        $this->ogDescription = '';
        $this->ogImage = '/images/hospitality/hero-sanctuary.svg';
        $this->twitterCard = 'summary_large_image';
        $this->robots = 'index, follow';
        $this->schemaType = 'WebPage';
        $this->sitemapPriority = '0.7';
        $this->sitemapChangefreq = 'weekly';
        $this->includeInSitemap = true;
    }

    public function saveSeoPage(AuditService $audit): void
    {
        $user = $this->authorizeSeo();

        $this->validate([
            'routeKey' => ['required', 'string', 'max:80'],
            'pageLabel' => ['required', 'string', 'max:120'],
            'pathPattern' => ['required', 'string', 'max:160'],
            'metaTitle' => ['required', 'string', 'max:120'],
            'metaDescription' => ['required', 'string', 'max:320'],
            'focusKeyword' => ['nullable', 'string', 'max:120'],
            'canonicalUrl' => ['nullable', 'string', 'max:255'],
            'robots' => ['required', 'string', 'max:60'],
            'schemaType' => ['required', 'string', 'max:60'],
            'sitemapPriority' => ['required', 'numeric', 'min:0.1', 'max:1.0'],
            'sitemapChangefreq' => ['required', Rule::in(['always', 'hourly', 'daily', 'weekly', 'monthly', 'yearly', 'never'])],
        ]);

        $payload = [
            'organization_id' => $user->organization_id,
            'route_key' => trim($this->routeKey),
            'page_label' => trim($this->pageLabel),
            'path_pattern' => str_starts_with(trim($this->pathPattern), '/') ? trim($this->pathPattern) : '/'.trim($this->pathPattern),
            'meta_title' => trim($this->metaTitle),
            'meta_description' => trim($this->metaDescription),
            'meta_keywords' => trim($this->metaKeywords) ?: null,
            'focus_keyword' => trim($this->focusKeyword) ?: null,
            'canonical_url' => trim($this->canonicalUrl) ?: null,
            'og_title' => trim($this->ogTitle) ?: trim($this->metaTitle),
            'og_description' => trim($this->ogDescription) ?: trim($this->metaDescription),
            'og_image' => trim($this->ogImage) ?: '/images/hospitality/hero-sanctuary.svg',
            'twitter_card' => $this->twitterCard,
            'robots' => $this->robots,
            'schema_type' => $this->schemaType,
            'sitemap_priority' => (float) $this->sitemapPriority,
            'sitemap_changefreq' => $this->sitemapChangefreq,
            'include_in_sitemap' => $this->includeInSitemap,
        ];

        if ($this->editingPageId) {
            $page = SeoPage::query()->where('organization_id', $user->organization_id)->findOrFail($this->editingPageId);
            $page->update($payload);
        } else {
            $page = SeoPage::query()->updateOrCreate(
                ['organization_id' => $user->organization_id, 'route_key' => $payload['route_key']],
                $payload
            );
            $this->editingPageId = $page->id;
        }

        $audit->record('seo.page_saved', $user, $user->organization_id, null, $page, null, [
            'route_key' => $page->route_key,
            'meta_title' => $page->meta_title,
        ]);

        $this->flashMessage = "Saved SEO metadata & sitemap rule for '{$page->page_label}'.";
    }

    public function selectProperty(int $propertyId): void
    {
        $user = auth()->user();
        $prop = Property::query()->where('organization_id', $user->organization_id)->findOrFail($propertyId);
        $meta = $prop->seo_metadata_json ?? [];

        $this->editingPropertyId = $prop->id;
        $this->propMetaTitle = (string) ($meta['meta_title'] ?? "{$prop->name} ({$prop->area}, {$prop->city}) | Book Direct");
        $this->propMetaDescription = (string) ($meta['meta_description'] ?? ($prop->short_summary ?? ''));
        $this->propMetaKeywords = (string) ($meta['meta_keywords'] ?? "{$prop->name}, {$prop->area} guest house, {$prop->city} stays");
        $this->propCanonicalUrl = (string) ($meta['canonical_url'] ?? '');
        $this->propOgImage = (string) ($meta['og_image'] ?? ($prop->hero_image ?? '/images/hospitality/hero-sanctuary.svg'));
        $this->propRobots = (string) ($meta['robots'] ?? 'index, follow');
    }

    public function savePropertySeo(AuditService $audit): void
    {
        $user = $this->authorizeSeo();
        if (! $this->editingPropertyId) {
            return;
        }

        $this->validate([
            'propMetaTitle' => ['required', 'string', 'max:120'],
            'propMetaDescription' => ['required', 'string', 'max:320'],
            'propRobots' => ['required', 'string', 'max:60'],
        ]);

        $prop = Property::query()->where('organization_id', $user->organization_id)->findOrFail($this->editingPropertyId);
        $meta = array_merge($prop->seo_metadata_json ?? [], [
            'meta_title' => trim($this->propMetaTitle),
            'meta_description' => trim($this->propMetaDescription),
            'meta_keywords' => trim($this->propMetaKeywords),
            'canonical_url' => trim($this->propCanonicalUrl) ?: null,
            'og_image' => trim($this->propOgImage) ?: ($prop->hero_image ?? '/images/hospitality/hero-sanctuary.svg'),
            'robots' => $this->propRobots,
        ]);

        $prop->update(['seo_metadata_json' => $meta]);
        $audit->record('seo.property_saved', $user, $user->organization_id, $prop->id, $prop, null, ['meta_title' => $meta['meta_title']]);
        $this->flashMessage = "Updated microsite SEO metadata for {$prop->name}.";
    }

    public function saveGlobalSeo(CmsContentService $cms, AuditService $audit): void
    {
        $user = $this->authorizeSeo();

        $this->validate([
            'seoGlobal.site_name' => ['required', 'string', 'max:120'],
            'seoGlobal.default_meta_description' => ['required', 'string', 'max:320'],
            'seoGlobal.default_robots' => ['required', 'string', 'max:60'],
        ]);

        $this->seoGlobal['enable_json_ld'] = (bool) ($this->seoGlobal['enable_json_ld'] ?? false);
        $cms->saveSection('seo_global', $this->seoGlobal, $user->organization_id, $user->id);

        $audit->record('seo.global_saved', $user, $user->organization_id, null, null, null, [
            'site_name' => $this->seoGlobal['site_name'],
            'enable_json_ld' => $this->seoGlobal['enable_json_ld'],
        ]);

        $this->flashMessage = 'Global technical SEO, verification tokens, GA4 & robots.txt configuration saved.';
    }

    public function createRedirect(AuditService $audit): void
    {
        $user = $this->authorizeSeo();

        $source = '/'.ltrim(trim($this->redirectSource), '/');
        $target = trim($this->redirectTarget);

        $this->validate([
            'redirectSource' => ['required', 'string', 'max:250'],
            'redirectTarget' => ['required', 'string', 'max:500'],
            'redirectCode' => ['required', Rule::in([301, 302])],
        ]);

        $redirect = SeoRedirect::query()->updateOrCreate(
            ['source_path' => $source],
            [
                'organization_id' => $user->organization_id,
                'target_url' => str_starts_with($target, 'http') ? $target : '/'.ltrim($target, '/'),
                'status_code' => $this->redirectCode,
                'is_active' => true,
                'notes' => trim($this->redirectNotes) ?: null,
            ]
        );

        $audit->record('seo.redirect_saved', $user, $user->organization_id, null, $redirect, null, [
            'source_path' => $redirect->source_path,
            'target_url' => $redirect->target_url,
            'status_code' => $redirect->status_code,
        ]);

        $this->redirectSource = '';
        $this->redirectNotes = '';
        $this->flashMessage = "HTTP {$redirect->status_code} redirect active: {$redirect->source_path} -> {$redirect->target_url}";
    }

    public function toggleRedirect(int $redirectId, AuditService $audit): void
    {
        $user = $this->authorizeSeo();
        $redirect = SeoRedirect::query()->where('organization_id', $user->organization_id)->findOrFail($redirectId);
        $redirect->update(['is_active' => ! $redirect->is_active]);
        $audit->record('seo.redirect_toggled', $user, $user->organization_id, null, $redirect, null, ['is_active' => $redirect->is_active]);
        $this->flashMessage = "Redirect {$redirect->source_path} ".($redirect->is_active ? 'enabled' : 'paused').'.';
    }

    public function deleteRedirect(int $redirectId, AuditService $audit): void
    {
        $user = $this->authorizeSeo();
        $redirect = SeoRedirect::query()->where('organization_id', $user->organization_id)->findOrFail($redirectId);
        $path = $redirect->source_path;
        $redirect->delete();
        $audit->record('seo.redirect_deleted', $user, $user->organization_id, null, null, ['source_path' => $path], null);
        $this->flashMessage = "Removed redirect {$path}.";
    }

    public function render(SeoService $seoService)
    {
        $user = auth()->user();

        $pages = SeoPage::query()
            ->where('organization_id', $user->organization_id)
            ->orderByDesc('sitemap_priority')
            ->orderBy('route_key')
            ->get()
            ->map(function (SeoPage $p) use ($seoService) {
                $p->setAttribute('seo_audit', $seoService->analyzeScore([
                    'meta_title' => $p->meta_title,
                    'meta_description' => $p->meta_description,
                    'focus_keyword' => $p->focus_keyword,
                    'og_image' => $p->og_image,
                    'robots' => $p->robots,
                ]));

                return $p;
            });

        $currentScore = $seoService->analyzeScore([
            'meta_title' => $this->metaTitle,
            'meta_description' => $this->metaDescription,
            'focus_keyword' => $this->focusKeyword,
            'og_image' => $this->ogImage,
            'robots' => $this->robots,
        ]);

        $propertyScore = $seoService->analyzeScore([
            'meta_title' => $this->propMetaTitle,
            'meta_description' => $this->propMetaDescription,
            'focus_keyword' => 'Kolkata',
            'og_image' => $this->propOgImage,
            'robots' => $this->propRobots,
        ]);

        return view('livewire.admin.seo-manager', [
            'seoPages' => $pages,
            'currentScore' => $currentScore,
            'propertyScore' => $propertyScore,
            'properties' => Property::query()->where('organization_id', $user->organization_id)->orderBy('id')->get(),
            'redirects' => SeoRedirect::query()->where('organization_id', $user->organization_id)->latest('id')->get(),
        ]);
    }

    private function authorizeSeo()
    {
        $user = auth()->user();
        abort_unless($user && $user->hasPermission('seo.manage', $user->current_property_id), 403);

        return $user;
    }
}
