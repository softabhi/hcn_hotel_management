<?php

namespace App\Http\Middleware;

use App\Models\SeoRedirect;
use App\Services\ModuleManagerService;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use Symfony\Component\HttpFoundation\Response;

class HandleSeoRedirects
{
    public function handle(Request $request, Closure $next): Response
    {
        if (! $request->isMethod('GET')) {
            return $next($request);
        }

        if ($request->is('admin', 'admin/*', 'api/*', 'livewire/*', 'build/*', 'up', 'sitemap.xml', 'robots.txt')) {
            return $next($request);
        }

        if (! Schema::hasTable('seo_redirects')) {
            return $next($request);
        }

        if (! app(ModuleManagerService::class)->isActive(ModuleManagerService::MODULE_SEO_BLOG)) {
            return $next($request);
        }

        $path = '/'.ltrim($request->path(), '/');
        if ($path === '//') {
            $path = '/';
        }

        $redirect = SeoRedirect::query()
            ->where('is_active', true)
            ->where('source_path', $path)
            ->first();

        if ($redirect) {
            $redirect->increment('hits_count');
            $redirect->update(['last_hit_at' => now()]);

            return redirect()->to($redirect->target_url, in_array((int) $redirect->status_code, [301, 302], true) ? (int) $redirect->status_code : 301);
        }

        return $next($request);
    }
}
