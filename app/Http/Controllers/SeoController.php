<?php

namespace App\Http\Controllers;

use App\Models\Property;
use App\Models\SeoPage;
use App\Services\CmsContentService;
use App\Services\ModuleManagerService;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Schema;
use Modules\SeoAndBlog\Models\BlogPost;

class SeoController extends Controller
{
    public function sitemap(ModuleManagerService $modules): Response
    {
        abort_unless($modules->isActive(ModuleManagerService::MODULE_SEO_BLOG), 404);

        $entries = [];

        if (Schema::hasTable('seo_pages') && SeoPage::query()->exists()) {
            $seoPages = SeoPage::query()
                ->where('include_in_sitemap', true)
                ->orderByDesc('sitemap_priority')
                ->get();

            foreach ($seoPages as $sp) {
                $entries[] = [
                    'loc' => url($sp->path_pattern),
                    'lastmod' => $sp->updated_at?->toAtomString() ?? now()->toAtomString(),
                    'changefreq' => $sp->sitemap_changefreq ?: 'weekly',
                    'priority' => number_format((float) $sp->sitemap_priority, 1),
                ];
            }
        } else {
            $defaults = ['/', '/properties', '/book', '/about', '/offers', '/contact', '/faq', '/policies/cancellation', '/policies/privacy', '/policies/terms', '/policies/accessibility'];
            foreach ($defaults as $path) {
                $entries[] = [
                    'loc' => url($path),
                    'lastmod' => now()->toAtomString(),
                    'changefreq' => 'daily',
                    'priority' => $path === '/' ? '1.0' : '0.8',
                ];
            }
        }

        $properties = Property::query()
            ->active()
            ->with(['roomTypes' => fn ($q) => $q->where('is_active', true)])
            ->get();

        foreach ($properties as $property) {
            $meta = $property->seo_metadata_json ?? [];
            if (($meta['include_in_sitemap'] ?? true) === false) {
                continue;
            }

            $entries[] = [
                'loc' => url('/properties/'.$property->slug),
                'lastmod' => $property->updated_at?->toAtomString() ?? now()->toAtomString(),
                'changefreq' => 'daily',
                'priority' => '0.9',
            ];

            foreach ($property->roomTypes as $rt) {
                $entries[] = [
                    'loc' => url('/properties/'.$property->slug.'/rooms/'.$rt->slug),
                    'lastmod' => $rt->updated_at?->toAtomString() ?? now()->toAtomString(),
                    'changefreq' => 'daily',
                    'priority' => '0.8',
                ];
            }
        }

        if (Schema::hasTable('blog_posts') && class_exists(BlogPost::class)) {
            $entries[] = [
                'loc' => url('/journal'),
                'lastmod' => now()->toAtomString(),
                'changefreq' => 'daily',
                'priority' => '0.8',
            ];

            $posts = BlogPost::query()
                ->where('status', 'published')
                ->latest('published_at')
                ->get(['slug', 'updated_at']);

            foreach ($posts as $post) {
                $entries[] = [
                    'loc' => url('/journal/'.$post->slug),
                    'lastmod' => $post->updated_at?->toAtomString() ?? now()->toAtomString(),
                    'changefreq' => 'weekly',
                    'priority' => '0.7',
                ];
            }
        }

        $xml = '<?xml version="1.0" encoding="UTF-8"?>'."\n";
        $xml .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">'."\n";
        foreach ($entries as $entry) {
            $xml .= "  <url>\n";
            $xml .= '    <loc>'.e($entry['loc'])."</loc>\n";
            $xml .= '    <lastmod>'.e($entry['lastmod'])."</lastmod>\n";
            $xml .= '    <changefreq>'.e($entry['changefreq'])."</changefreq>\n";
            $xml .= '    <priority>'.e($entry['priority'])."</priority>\n";
            $xml .= "  </url>\n";
        }
        $xml .= '</urlset>';

        return response($xml, 200, ['Content-Type' => 'application/xml; charset=utf-8']);
    }

    public function robots(CmsContentService $cms, ModuleManagerService $modules): Response
    {
        abort_unless($modules->isActive(ModuleManagerService::MODULE_SEO_BLOG), 404);

        $seoGlobal = $cms->getSection('seo_global');
        $custom = trim((string) ($seoGlobal['robots_custom_rules'] ?? ''));

        $lines = [
            'User-agent: *',
            'Allow: /',
            'Disallow: /admin',
            'Disallow: /api/v1/admin',
            'Disallow: /livewire/',
        ];

        if ($custom !== '') {
            $lines[] = '';
            $lines[] = $custom;
        }

        $lines[] = '';
        $lines[] = 'Sitemap: '.url('/sitemap.xml');

        return response(implode("\n", $lines)."\n", 200, ['Content-Type' => 'text/plain; charset=utf-8']);
    }
}
