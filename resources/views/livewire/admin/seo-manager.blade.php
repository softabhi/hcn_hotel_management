<div class="space-y-6">
    <div class="glass-card rounded-3xl p-6 shadow-sm">
        <div class="flex flex-wrap items-center justify-between gap-4">
            <div>
                <p class="text-[11px] font-bold uppercase tracking-[0.22em] text-aurora-emerald">Search Intelligence & Technical SEO</p>
                <h1 class="mt-1 font-serif text-3xl font-bold text-obsidian">Backend SEO, JSON-LD & Sitemap Suite</h1>
                <p class="mt-1 text-sm text-charcoal/70">Configure per-route meta tags, live Google SERP snippets, property microsite SEO, Schema.org structured data, XML sitemap priorities, robots.txt & 301/302 redirects.</p>
            </div>
            <div class="flex flex-wrap gap-2">
                <a href="{{ url('/sitemap.xml') }}" target="_blank" class="rounded-xl border border-aurora-emerald/30 bg-aurora-emerald/10 px-4 py-2 text-xs font-semibold text-aurora-emerald transition hover:bg-aurora-emerald/20">
                    Open /sitemap.xml &nearr;
                </a>
                <a href="{{ url('/robots.txt') }}" target="_blank" class="rounded-xl border border-sandstone bg-white px-4 py-2 text-xs font-semibold text-obsidian transition hover:border-aurora-indigo">
                    Open /robots.txt &nearr;
                </a>
            </div>
        </div>

        <div class="mt-5 flex flex-wrap gap-2 border-t border-sandstone/70 pt-4">
            @foreach([
                'pages' => '1. Route Meta & SERP Audit',
                'properties' => '2. Property Microsite SEO',
                'global' => '3. Global Technical, Analytics & Schema',
                'redirects' => '4. HTTP 301/302 Redirects',
            ] as $tabKey => $tabLabel)
                <button wire:click="switchTab('{{ $tabKey }}')"
                        type="button"
                        class="rounded-full px-4 py-2 text-xs font-semibold transition {{ $activeTab === $tabKey ? 'btn-aurora text-white shadow-md' : 'border border-sandstone bg-white/80 text-charcoal hover:border-aurora-indigo' }}">
                    {{ $tabLabel }}
                </button>
            @endforeach
        </div>
    </div>

    @if($flashMessage)
        <div class="rounded-2xl border border-aurora-emerald/30 bg-aurora-emerald/10 px-5 py-3 text-sm font-medium text-forest">
            {{ $flashMessage }}
        </div>
    @endif

    @if($activeTab === 'pages')
        <div class="grid gap-6 lg:grid-cols-12">
            <div class="glass-card rounded-3xl p-5 lg:col-span-6">
                <div class="mb-4 flex items-center justify-between">
                    <h2 class="font-serif text-lg font-semibold text-obsidian">Indexed Routes & Sitemap Matrix ({{ $seoPages->count() }})</h2>
                    <button type="button" wire:click="startNewPageRule" class="rounded-xl border border-aurora-indigo/40 bg-aurora-indigo/10 px-3 py-1.5 text-xs font-semibold text-aurora-indigo">
                        + New SEO Route
                    </button>
                </div>

                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-sandstone text-left text-xs" data-page-size="8" data-pager-key="seo-pages-tbl">
                        <thead class="bg-linen/70 text-[11px] uppercase tracking-wider text-charcoal/70">
                            <tr>
                                <th class="px-3 py-2.5">Route / Page</th>
                                <th class="px-3 py-2.5">Score</th>
                                <th class="px-3 py-2.5">Sitemap</th>
                                <th class="px-3 py-2.5">Action</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-sandstone/60">
                            @foreach($seoPages as $pg)
                                @php $audit = $pg->seo_audit; @endphp
                                <tr class="{{ $editingPageId === $pg->id ? 'bg-aurora-indigo/5' : '' }}">
                                    <td class="px-3 py-2.5">
                                        <p class="font-semibold text-obsidian">{{ $pg->page_label }}</p>
                                        <p class="font-mono text-[11px] text-charcoal/60">{{ $pg->path_pattern }}</p>
                                    </td>
                                    <td class="px-3 py-2.5">
                                        <span class="inline-flex items-center rounded-full px-2.5 py-0.5 text-[11px] font-bold {{ ($audit['score'] ?? 0) >= 80 ? 'bg-aurora-emerald/15 text-aurora-emerald' : 'bg-aurora-amber/20 text-amber-burnt' }}">
                                            {{ $audit['score'] }}% ({{ $audit['grade'] }})
                                        </span>
                                    </td>
                                    <td class="px-3 py-2.5 font-mono text-[11px]">
                                        {{ $pg->include_in_sitemap ? number_format((float) $pg->sitemap_priority, 1) . ' · ' . $pg->sitemap_changefreq : 'Excluded' }}
                                    </td>
                                    <td class="px-3 py-2.5">
                                        <button type="button" wire:click="selectPage({{ $pg->id }})" class="rounded-lg bg-obsidian px-2.5 py-1 text-[11px] font-semibold text-white hover:bg-aurora-indigo">
                                            Inspect
                                        </button>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="space-y-5 lg:col-span-6">
                {{-- Live Google SERP Preview & SEO Audit Score --}}
                <div class="glass-card rounded-3xl p-5 space-y-4">
                    <div class="flex flex-wrap items-center justify-between gap-2 border-b border-sandstone/70 pb-3">
                        <p class="text-xs font-bold uppercase tracking-wider text-aurora-indigo">Live Google SERP Snippet Preview</p>
                        <span class="rounded-full px-3 py-1 text-xs font-bold {{ $currentScore['score'] >= 80 ? 'bg-aurora-emerald/15 text-aurora-emerald' : 'bg-aurora-amber/20 text-amber-burnt' }}">
                            SEO Health: {{ $currentScore['score'] }}% &middot; Grade {{ $currentScore['grade'] }}
                        </span>
                    </div>

                    <div class="rounded-2xl border border-sandstone bg-white p-4 shadow-xs">
                        <p class="text-[11px] text-forest">{{ url($pathPattern ?: '/') }}</p>
                        <p class="mt-0.5 text-lg font-medium leading-snug text-[#1a0dab]">{{ $metaTitle ?: 'Page Meta Title Preview...' }}</p>
                        <p class="mt-1 text-xs leading-relaxed text-[#4d5156]">{{ Str::limit($metaDescription ?: 'Write a compelling 110-160 character meta description with your Kolkata focus keyword...', 162) }}</p>
                    </div>

                    <div class="grid gap-1.5 sm:grid-cols-2">
                        @foreach($currentScore['checks'] as $chk)
                            <div class="flex items-center gap-2 rounded-xl px-2.5 py-1.5 text-[11px] {{ $chk['passed'] ? 'bg-aurora-emerald/10 text-forest' : 'bg-aurora-rose/10 text-aurora-rose' }}">
                                <span class="font-bold">{{ $chk['passed'] ? '✓' : '!' }}</span>
                                <span>{{ $chk['label'] }}</span>
                            </div>
                        @endforeach
                    </div>
                </div>

                {{-- Editor Form --}}
                <form wire:submit="saveSeoPage" class="glass-card rounded-3xl p-6 space-y-3 text-xs">
                    <h3 class="font-serif text-lg font-semibold text-obsidian">Edit Route Meta & OpenGraph</h3>

                    <div class="grid gap-3 sm:grid-cols-3">
                        <div>
                            <label class="font-semibold text-charcoal/70">Route Key</label>
                            <input type="text" wire:model="routeKey" class="mt-1 w-full rounded-xl border border-sandstone bg-white px-2.5 py-1.5 font-mono">
                        </div>
                        <div>
                            <label class="font-semibold text-charcoal/70">Page Label</label>
                            <input type="text" wire:model="pageLabel" class="mt-1 w-full rounded-xl border border-sandstone bg-white px-2.5 py-1.5">
                        </div>
                        <div>
                            <label class="font-semibold text-charcoal/70">URL Path</label>
                            <input type="text" wire:model.live="pathPattern" class="mt-1 w-full rounded-xl border border-sandstone bg-white px-2.5 py-1.5 font-mono">
                        </div>
                    </div>

                    <div>
                        <div class="flex justify-between">
                            <label class="font-semibold text-charcoal/70">Meta Title</label>
                            <span class="font-mono text-[11px] text-charcoal/60">{{ mb_strlen($metaTitle) }} chars</span>
                        </div>
                        <input type="text" wire:model.live="metaTitle" class="mt-1 w-full rounded-xl border border-sandstone bg-white px-3 py-2 font-semibold">
                    </div>

                    <div>
                        <div class="flex justify-between">
                            <label class="font-semibold text-charcoal/70">Meta Description</label>
                            <span class="font-mono text-[11px] text-charcoal/60">{{ mb_strlen($metaDescription) }} chars</span>
                        </div>
                        <textarea wire:model.live="metaDescription" rows="2" class="mt-1 w-full rounded-xl border border-sandstone bg-white px-3 py-2"></textarea>
                    </div>

                    <div class="grid gap-3 sm:grid-cols-2">
                        <div>
                            <label class="font-semibold text-charcoal/70">Focus Keyword</label>
                            <input type="text" wire:model.live="focusKeyword" class="mt-1 w-full rounded-xl border border-sandstone bg-white px-2.5 py-1.5">
                        </div>
                        <div>
                            <label class="font-semibold text-charcoal/70">Robots Directive</label>
                            <select wire:model.live="robots" class="mt-1 w-full rounded-xl border border-sandstone bg-white px-2.5 py-1.5">
                                <option value="index, follow">index, follow</option>
                                <option value="noindex, follow">noindex, follow</option>
                                <option value="noindex, nofollow">noindex, nofollow</option>
                            </select>
                        </div>
                        <div>
                            <label class="font-semibold text-charcoal/70">OpenGraph Image URL</label>
                            <input type="text" wire:model.live="ogImage" class="mt-1 w-full rounded-xl border border-sandstone bg-white px-2.5 py-1.5">
                        </div>
                        <div>
                            <label class="font-semibold text-charcoal/70">Schema.org Type</label>
                            <select wire:model="schemaType" class="mt-1 w-full rounded-xl border border-sandstone bg-white px-2.5 py-1.5">
                                @foreach(['WebPage', 'LodgingBusiness', 'CollectionPage', 'AboutPage', 'ContactPage', 'FAQPage', 'OfferCatalog', 'ReservationPackage'] as $st)
                                    <option value="{{ $st }}">{{ $st }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="font-semibold text-charcoal/70">Sitemap Priority (0.1–1.0)</label>
                            <input type="number" step="0.1" min="0.1" max="1.0" wire:model="sitemapPriority" class="mt-1 w-full rounded-xl border border-sandstone bg-white px-2.5 py-1.5">
                        </div>
                        <div>
                            <label class="font-semibold text-charcoal/70">Change Frequency</label>
                            <select wire:model="sitemapChangefreq" class="mt-1 w-full rounded-xl border border-sandstone bg-white px-2.5 py-1.5">
                                @foreach(['daily', 'weekly', 'monthly', 'yearly'] as $cf)
                                    <option value="{{ $cf }}">{{ ucfirst($cf) }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="flex flex-wrap items-center justify-between gap-3 pt-2">
                        <label class="flex items-center gap-2 font-semibold text-charcoal">
                            <input type="checkbox" wire:model="includeInSitemap" class="rounded border-sandstone text-aurora-emerald">
                            Include Route in /sitemap.xml
                        </label>
                        <button type="submit" class="btn-aurora rounded-xl px-6 py-2.5 text-xs font-semibold text-white">Save Route SEO</button>
                    </div>
                </form>
            </div>
        </div>
    @elseif($activeTab === 'properties')
        <div class="grid gap-6 lg:grid-cols-12">
            <div class="glass-card rounded-3xl p-5 lg:col-span-5">
                <h2 class="font-serif text-lg font-semibold text-obsidian">Property Microsites ({{ $properties->count() }})</h2>
                <div class="mt-4 space-y-2.5" data-js-list data-page-size="5" data-pager-key="seo-props-list">
                    @foreach($properties as $prop)
                        <button type="button" wire:click="selectProperty({{ $prop->id }})"
                                class="w-full rounded-2xl border p-4 text-left transition {{ $editingPropertyId === $prop->id ? 'border-aurora-indigo bg-aurora-indigo/5' : 'border-sandstone bg-white/80 hover:border-aurora-emerald' }}">
                            <div class="flex items-center justify-between">
                                <span class="font-serif font-semibold text-obsidian">{{ $prop->name }}</span>
                                <span class="font-mono text-[11px] font-bold text-aurora-indigo">{{ $prop->code }}</span>
                            </div>
                            <p class="mt-1 text-xs text-charcoal/70">/properties/{{ $prop->slug }}</p>
                        </button>
                    @endforeach
                </div>
            </div>

            <form wire:submit="savePropertySeo" class="glass-card rounded-3xl p-6 space-y-4 text-xs lg:col-span-7">
                <div class="flex items-center justify-between border-b border-sandstone/70 pb-3">
                    <h2 class="font-serif text-xl font-semibold text-obsidian">Property Microsite SEO Overrides</h2>
                    <span class="rounded-full bg-aurora-emerald/15 px-3 py-1 font-bold text-aurora-emerald">
                        Score: {{ $propertyScore['score'] }}% ({{ $propertyScore['grade'] }})
                    </span>
                </div>

                <div>
                    <label class="font-semibold text-charcoal/70">Microsite Meta Title</label>
                    <input type="text" wire:model.live="propMetaTitle" class="mt-1 w-full rounded-xl border border-sandstone bg-white px-3 py-2 font-semibold">
                </div>
                <div>
                    <label class="font-semibold text-charcoal/70">Microsite Meta Description</label>
                    <textarea wire:model.live="propMetaDescription" rows="3" class="mt-1 w-full rounded-xl border border-sandstone bg-white px-3 py-2"></textarea>
                </div>
                <div>
                    <label class="font-semibold text-charcoal/70">Keywords</label>
                    <input type="text" wire:model="propMetaKeywords" class="mt-1 w-full rounded-xl border border-sandstone bg-white px-3 py-2">
                </div>
                <div class="grid gap-3 sm:grid-cols-2">
                    <div>
                        <label class="font-semibold text-charcoal/70">Canonical Override URL (optional)</label>
                        <input type="text" wire:model="propCanonicalUrl" placeholder="Auto-generated if blank" class="mt-1 w-full rounded-xl border border-sandstone bg-white px-3 py-2">
                    </div>
                    <div>
                        <label class="font-semibold text-charcoal/70">OpenGraph Image URL</label>
                        <input type="text" wire:model.live="propOgImage" class="mt-1 w-full rounded-xl border border-sandstone bg-white px-3 py-2">
                    </div>
                    <div>
                        <label class="font-semibold text-charcoal/70">Robots Directive</label>
                        <select wire:model.live="propRobots" class="mt-1 w-full rounded-xl border border-sandstone bg-white px-3 py-2">
                            <option value="index, follow">index, follow</option>
                            <option value="noindex, follow">noindex, follow</option>
                        </select>
                    </div>
                </div>
                <button type="submit" class="btn-aurora rounded-2xl px-6 py-3 text-xs font-semibold text-white">Save Property Microsite SEO</button>
            </form>
        </div>
    @elseif($activeTab === 'global')
        <form wire:submit="saveGlobalSeo" class="glass-card rounded-3xl p-6 space-y-5 text-xs">
            <h2 class="font-serif text-xl font-semibold text-obsidian">Global Technical SEO, JSON-LD, Analytics & robots.txt</h2>

            <div class="grid gap-4 md:grid-cols-3">
                <div>
                    <label class="font-semibold text-charcoal/70">Site Brand Name</label>
                    <input type="text" wire:model="seoGlobal.site_name" class="mt-1 w-full rounded-xl border border-sandstone bg-white px-3 py-2">
                </div>
                <div>
                    <label class="font-semibold text-charcoal/70">Schema Organization Type</label>
                    <select wire:model="seoGlobal.organization_schema_type" class="mt-1 w-full rounded-xl border border-sandstone bg-white px-3 py-2">
                        <option value="LodgingBusiness">LodgingBusiness</option>
                        <option value="Hotel">Hotel</option>
                        <option value="Hostel">Hostel</option>
                        <option value="Organization">Organization</option>
                    </select>
                </div>
                <div>
                    <label class="font-semibold text-charcoal/70">Price Range (Schema)</label>
                    <input type="text" wire:model="seoGlobal.price_range" class="mt-1 w-full rounded-xl border border-sandstone bg-white px-3 py-2">
                </div>
                <div>
                    <label class="font-semibold text-charcoal/70">Google Search Console Token</label>
                    <input type="text" wire:model="seoGlobal.google_site_verification" placeholder="google-site-verification content" class="mt-1 w-full rounded-xl border border-sandstone bg-white px-3 py-2 font-mono">
                </div>
                <div>
                    <label class="font-semibold text-charcoal/70">Bing Webmaster Token</label>
                    <input type="text" wire:model="seoGlobal.bing_site_verification" placeholder="msvalidate.01 content" class="mt-1 w-full rounded-xl border border-sandstone bg-white px-3 py-2 font-mono">
                </div>
                <div>
                    <label class="font-semibold text-charcoal/70">Google Analytics 4 ID</label>
                    <input type="text" wire:model="seoGlobal.google_analytics_id" placeholder="G-XXXXXXXXXX" class="mt-1 w-full rounded-xl border border-sandstone bg-white px-3 py-2 font-mono">
                </div>
                <div class="md:col-span-2">
                    <label class="font-semibold text-charcoal/70">Default Fallback Meta Description</label>
                    <textarea wire:model="seoGlobal.default_meta_description" rows="2" class="mt-1 w-full rounded-xl border border-sandstone bg-white px-3 py-2"></textarea>
                </div>
                <div>
                    <label class="font-semibold text-charcoal/70">Default Robots Tag</label>
                    <input type="text" wire:model="seoGlobal.default_robots" class="mt-1 w-full rounded-xl border border-sandstone bg-white px-3 py-2">
                    <label class="mt-3 flex items-center gap-2 font-semibold text-obsidian">
                        <input type="checkbox" wire:model="seoGlobal.enable_json_ld" class="rounded border-sandstone text-aurora-emerald">
                        Emit Schema.org JSON-LD Graph
                    </label>
                </div>
                <div class="md:col-span-3">
                    <label class="font-semibold text-charcoal/70">Custom robots.txt Additional Rules</label>
                    <textarea wire:model="seoGlobal.robots_custom_rules" rows="3" placeholder="e.g. Disallow: /private-preview/" class="mt-1 w-full rounded-xl border border-sandstone bg-white px-3 py-2 font-mono"></textarea>
                </div>

                <div class="md:col-span-3 rounded-2xl border border-sandstone bg-linen/60 p-4 space-y-3">
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <div>
                            <h3 class="font-serif text-base font-bold text-obsidian">Header, Body &amp; Footer Tag / Script Importer</h3>
                            <p class="text-[11px] text-charcoal/70">Inject Google Tag Manager, Meta Pixel, Microsoft Clarity, verification meta tags, or live-chat scripts globally into the Frontend Website.</p>
                        </div>
                        <label class="inline-flex items-center gap-2 rounded-full border border-sandstone bg-white px-3.5 py-1.5 text-xs font-semibold text-obsidian">
                            <input type="checkbox" wire:model="seoGlobal.enable_custom_scripts" class="rounded border-sandstone text-aurora-emerald">
                            Enable Custom Tags &amp; Scripts
                        </label>
                    </div>

                    <div class="grid gap-3 md:grid-cols-3">
                        <div>
                            <label class="font-semibold text-charcoal/80">Header Scripts &amp; Meta Tags (&lt;head&gt;)</label>
                            <textarea wire:model="seoGlobal.head_custom_scripts" rows="4" placeholder="&lt;!-- GTM / Meta Pixel / Verification tags --&gt;" class="mt-1 w-full rounded-xl border border-sandstone bg-white px-3 py-2 font-mono text-[11px]"></textarea>
                        </div>
                        <div>
                            <label class="font-semibold text-charcoal/80">After &lt;body&gt; Open Tag (GTM noscript)</label>
                            <textarea wire:model="seoGlobal.body_start_scripts" rows="4" placeholder="&lt;!-- Optional &lt;noscript&gt; snippet --&gt;" class="mt-1 w-full rounded-xl border border-sandstone bg-white px-3 py-2 font-mono text-[11px]"></textarea>
                        </div>
                        <div>
                            <label class="font-semibold text-charcoal/80">Footer Scripts (Before &lt;/body&gt;)</label>
                            <textarea wire:model="seoGlobal.footer_custom_scripts" rows="4" placeholder="&lt;!-- Conversion / Chat / Retargeting scripts --&gt;" class="mt-1 w-full rounded-xl border border-sandstone bg-white px-3 py-2 font-mono text-[11px]"></textarea>
                        </div>
                    </div>
                </div>
            </div>

            <button type="submit" class="btn-aurora rounded-2xl px-8 py-3 text-xs font-semibold text-white">Save Global Technical SEO</button>
        </form>
    @else
        <div class="grid gap-6 lg:grid-cols-12">
            <form wire:submit="createRedirect" class="glass-card rounded-3xl p-6 space-y-3 text-xs lg:col-span-4">
                <h2 class="font-serif text-xl font-semibold text-obsidian">Add 301 / 302 URL Redirect</h2>
                <p class="text-charcoal/70">Prevent 404 link rot and preserve Google PageRank across legacy slugs.</p>
                <div>
                    <label class="font-semibold text-charcoal/70">Source Path (e.g. /old-stays)</label>
                    <input type="text" wire:model="redirectSource" required class="mt-1 w-full rounded-xl border border-sandstone bg-white px-3 py-2 font-mono">
                </div>
                <div>
                    <label class="font-semibold text-charcoal/70">Target URL (e.g. /properties)</label>
                    <input type="text" wire:model="redirectTarget" required class="mt-1 w-full rounded-xl border border-sandstone bg-white px-3 py-2 font-mono">
                </div>
                <div>
                    <label class="font-semibold text-charcoal/70">HTTP Status Code</label>
                    <select wire:model="redirectCode" class="mt-1 w-full rounded-xl border border-sandstone bg-white px-3 py-2">
                        <option value="301">301 Moved Permanently</option>
                        <option value="302">302 Temporary Redirect</option>
                    </select>
                </div>
                <div>
                    <label class="font-semibold text-charcoal/70">Notes</label>
                    <input type="text" wire:model="redirectNotes" class="mt-1 w-full rounded-xl border border-sandstone bg-white px-3 py-2">
                </div>
                <button type="submit" class="btn-aurora w-full rounded-xl py-2.5 text-xs font-semibold text-white">Activate Redirect Rule</button>
            </form>

            <div class="glass-card rounded-3xl p-6 lg:col-span-8">
                <h2 class="mb-4 font-serif text-xl font-semibold text-obsidian">Active URL Redirect Ledger ({{ $redirects->count() }})</h2>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-sandstone text-left text-xs" data-page-size="8" data-pager-key="seo-redirects-tbl">
                        <thead class="bg-linen/70 text-[11px] uppercase tracking-wider text-charcoal/70">
                            <tr>
                                <th class="px-3 py-2.5">Source &rarr; Target</th>
                                <th class="px-3 py-2.5">Code</th>
                                <th class="px-3 py-2.5">Hits</th>
                                <th class="px-3 py-2.5">Status</th>
                                <th class="px-3 py-2.5">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-sandstone/60">
                            @forelse($redirects as $rd)
                                <tr>
                                    <td class="px-3 py-2.5">
                                        <p class="font-mono font-semibold text-obsidian">{{ $rd->source_path }}</p>
                                        <p class="font-mono text-[11px] text-aurora-indigo">&rarr; {{ $rd->target_url }}</p>
                                        @if($rd->notes)
                                            <p class="text-[10px] text-charcoal/60">{{ $rd->notes }}</p>
                                        @endif
                                    </td>
                                    <td class="px-3 py-2.5 font-mono font-bold">{{ $rd->status_code }}</td>
                                    <td class="px-3 py-2.5 font-mono">{{ number_format($rd->hits_count) }}</td>
                                    <td class="px-3 py-2.5">
                                        <button type="button" wire:click="toggleRedirect({{ $rd->id }})" class="rounded-full px-2.5 py-0.5 text-[11px] font-semibold {{ $rd->is_active ? 'bg-aurora-emerald/15 text-aurora-emerald' : 'bg-sandstone text-charcoal' }}">
                                            {{ $rd->is_active ? 'Active' : 'Paused' }}
                                        </button>
                                    </td>
                                    <td class="px-3 py-2.5">
                                        <button type="button" wire:click="deleteRedirect({{ $rd->id }})" class="font-semibold text-aurora-rose hover:underline">Delete</button>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="5" class="px-3 py-6 text-center text-charcoal/60">No redirects configured yet.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    @endif
</div>
