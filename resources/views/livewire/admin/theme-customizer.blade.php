<div
    class="space-y-6"
    x-on:hcn-admin-theme-updated.window="
        const styleEl = document.getElementById('hcn-dynamic-admin-theme');
        if (styleEl && $event.detail && $event.detail.css) {
            styleEl.textContent = $event.detail.css;
        }
        const fontEl = document.getElementById('hcn-dynamic-fonts');
        if (fontEl && $event.detail && $event.detail.fontsUrl) {
            fontEl.setAttribute('href', $event.detail.fontsUrl);
        }
    "
>
    {{-- Page Header --}}
    <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
        <div>
            <p class="text-[11px] font-bold uppercase tracking-[0.26em] text-brass">OMNI-CHANNEL DESIGN TOKENS</p>
            <h1 class="mt-1 font-serif text-3xl font-bold text-obsidian sm:text-4xl">Theme, Colors &amp; Brand Studio</h1>
            <p class="mt-1.5 max-w-3xl text-sm text-obsidian/70">
                Customize every color, gradient, typography family, corner radius, glass surface, and animated splash screen token across your
                <strong>Laravel Front Website</strong>, <strong>Admin Control Centre Backend</strong>, and <strong>Flutter App</strong> in real time.
            </p>
        </div>
        <div class="flex flex-wrap items-center gap-2.5">
            <button
                type="button"
                wire:click="syncScopesFromWebsite"
                class="rounded-full border border-indigo-500/25 bg-indigo-500/10 px-4 py-2 text-xs font-semibold text-indigo-900 transition hover:bg-indigo-500/20"
            >
                ⇄ Sync Admin &amp; App from Website
            </button>
            <button
                type="button"
                wire:click="resetToDefault"
                wire:confirm="Reset all Front Website, Admin Control Centre, and Flutter App colors back to Calcutta Aurora defaults?"
                class="rounded-full border border-sandstone bg-white/85 px-4 py-2 text-xs font-semibold text-obsidian/80 transition hover:bg-rose-50 hover:text-rose-700"
            >
                ↺ Reset Defaults
            </button>
            <button
                type="button"
                wire:click="saveTheme"
                class="btn-aurora inline-flex items-center gap-2 px-5 py-2.5 text-xs font-bold uppercase tracking-widest shadow-lg"
            >
                <span wire:loading.remove wire:target="saveTheme">Save &amp; Publish Everywhere</span>
                <span wire:loading wire:target="saveTheme">Publishing...</span>
            </button>
        </div>
    </div>

    @if($flashMessage)
        <div class="rounded-2xl border border-emerald-500/30 bg-emerald-500/10 px-4 py-3 text-sm font-medium text-emerald-950 shadow-sm">
            {{ $flashMessage }}
        </div>
    @endif

    {{-- Scope Navigation Tabs --}}
    <div class="glass-card flex flex-wrap gap-2 p-2">
        @php
            $tabs = [
                'presets_brand' => ['label' => '1 · Presets, Fonts & Shapes', 'badge' => 'Global'],
                'web_theme' => ['label' => '2 · Front Public Website', 'badge' => count(array_merge(...array_values($webColorGroups))).' Colors'],
                'admin_theme' => ['label' => '3 · Admin Backend Panel', 'badge' => count(array_merge(...array_values($adminColorGroups))).' Colors'],
                'flutter_app_theme' => ['label' => '4 · Flutter App & Splash', 'badge' => 'Live API'],
            ];
        @endphp
        @foreach($tabs as $tabKey => $meta)
            <button
                type="button"
                wire:click="switchTab('{{ $tabKey }}')"
                class="flex items-center gap-2 rounded-xl px-4 py-2.5 text-xs font-bold transition {{ $activeTab === $tabKey ? 'btn-aurora shadow-md' : 'text-obsidian/75 hover:bg-obsidian/5' }}"
            >
                <span>{{ $meta['label'] }}</span>
                <span class="rounded-full {{ $activeTab === $tabKey ? 'bg-white/20 text-white' : 'bg-sandstone/60 text-obsidian/75' }} px-2 py-0.5 text-[10px] uppercase tracking-wider">
                    {{ $meta['badge'] }}
                </span>
            </button>
        @endforeach
    </div>

    {{-- ======================================================================
         TAB 1: CURATED PRESETS, TYPOGRAPHY & GLOBAL SHAPE TOKENS
         ====================================================================== --}}
    @if($activeTab === 'presets_brand')
        <div class="space-y-6">
            <div class="glass-card p-6">
                <div class="flex flex-wrap items-center justify-between gap-3">
                    <div>
                        <span class="text-[10px] font-bold uppercase tracking-[0.22em] text-brass">ONE-CLICK LUXURY PALETTES</span>
                        <h2 class="mt-1 font-serif text-2xl font-semibold text-obsidian">Curated Hospitality Theme Presets</h2>
                        <p class="text-xs text-obsidian/65">Click any preset to apply coordinated colors across Website, Admin Backend, and Flutter App — then fine-tune any token.</p>
                    </div>
                    <span class="rounded-full border border-brass/35 bg-brass/10 px-3 py-1 text-[11px] font-bold uppercase tracking-wider text-obsidian">
                        Active: {{ $presets[$activePreset]['name'] ?? 'Custom Palette' }}
                    </span>
                </div>

                <div class="mt-5 grid gap-4 md:grid-cols-2 xl:grid-cols-5">
                    @foreach($presets as $pKey => $preset)
                        @php $isCurrent = $activePreset === $pKey; @endphp
                        <div class="flex flex-col justify-between rounded-2xl border {{ $isCurrent ? 'border-emerald-deep ring-2 ring-emerald-deep/25 bg-white' : 'border-sandstone bg-white/80' }} p-4 shadow-sm transition hover:-translate-y-0.5 hover:shadow-md">
                            <div>
                                <div class="flex items-center gap-1.5">
                                    @foreach($preset['swatches'] as $hex)
                                        <span class="h-6 flex-1 rounded-lg border border-black/10 shadow-inner" style="background-color: {{ $hex }}"></span>
                                    @endforeach
                                </div>
                                <h3 class="mt-3 font-serif text-lg font-bold text-obsidian">{{ $preset['name'] }}</h3>
                                <p class="mt-1 text-xs leading-relaxed text-obsidian/65">{{ $preset['tagline'] }}</p>
                            </div>
                            <button
                                type="button"
                                wire:click="applyPreset('{{ $pKey }}')"
                                class="mt-4 w-full rounded-xl px-3 py-2 text-xs font-bold uppercase tracking-wider transition {{ $isCurrent ? 'bg-emerald-deep text-white' : 'border border-sandstone bg-linen text-obsidian hover:bg-emerald-deep hover:text-white' }}"
                            >
                                {{ $isCurrent ? '✓ Active Preset' : 'Apply Preset' }}
                            </button>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="grid gap-6 lg:grid-cols-2">
                {{-- Brand Identity & Splash Copy --}}
                <div class="glass-card space-y-4 p-6">
                    <div>
                        <span class="text-[10px] font-bold uppercase tracking-[0.22em] text-brass">IDENTITY &amp; SPLASH MONOGRAM</span>
                        <h2 class="mt-1 font-serif text-2xl font-semibold text-obsidian">Brand Titles &amp; Entry Curtain</h2>
                    </div>

                    <div class="grid gap-4 sm:grid-cols-3">
                        <div>
                            <label class="block text-xs font-semibold text-obsidian/80">Crest Monogram</label>
                            <input type="text" maxlength="6" wire:model="brand.monogram" class="mt-1 w-full rounded-xl border border-sandstone bg-white px-3.5 py-2 text-sm font-bold tracking-widest text-obsidian">
                        </div>
                        <div class="sm:col-span-2">
                            <label class="block text-xs font-semibold text-obsidian/80">Global Project / Brand Name (Everywhere)</label>
                            <input type="text" maxlength="60" wire:model="brand.brand_title" class="mt-1 w-full rounded-xl border border-sandstone bg-white px-3.5 py-2 text-sm font-semibold text-obsidian">
                        </div>
                    </div>

                    <div class="grid gap-4 sm:grid-cols-2">
                        <div>
                            <label class="block text-xs font-semibold text-obsidian/80">Header Subtitle (Web &amp; App)</label>
                            <input type="text" maxlength="80" wire:model="brand.brand_subtitle" class="mt-1 w-full rounded-xl border border-sandstone bg-white px-3.5 py-2 text-sm text-obsidian">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-obsidian/80">Admin Panel OS Subtitle</label>
                            <input type="text" maxlength="60" wire:model="brand.admin_subtitle" class="mt-1 w-full rounded-xl border border-sandstone bg-white px-3.5 py-2 text-sm text-obsidian">
                        </div>
                    </div>

                    <div class="rounded-2xl border border-sandstone bg-linen/70 p-4">
                        <div class="flex flex-wrap items-center justify-between gap-3">
                            <div>
                                <p class="text-xs font-bold text-obsidian">Global Brand Logo &amp; Favicon (Web, Admin, Invoices &amp; Flutter App)</p>
                                <p class="text-[11px] text-obsidian/65">Uploading a logo automatically updates Header, Sidebar, Thermal Bills, GST Invoices, Emails &amp; Flutter Splash.</p>
                            </div>
                            @if(!empty($brand['logo_url']))
                                <div class="flex items-center gap-2">
                                    <img src="{{ $brand['logo_url'] }}" alt="Logo" class="h-10 w-10 rounded-xl border border-sandstone bg-white object-cover">
                                    <button type="button" wire:click="removeBrandLogo" class="rounded-lg bg-rose-500/10 px-2.5 py-1 text-[10px] font-bold text-rose-700 hover:bg-rose-500/20">Remove Logo</button>
                                </div>
                            @endif
                        </div>
                        <div class="mt-3 grid gap-3 sm:grid-cols-2">
                            <div>
                                <label class="mb-1 block text-[11px] font-semibold text-obsidian/75">Upload Brand Logo (PNG/JPG/WebP)</label>
                                <input type="file" wire:model="brandLogoUpload" accept="image/*" class="w-full rounded-xl border border-sandstone bg-white px-3 py-1.5 text-xs">
                            </div>
                            <div>
                                <label class="mb-1 block text-[11px] font-semibold text-obsidian/75">Upload Browser Favicon (Optional)</label>
                                <input type="file" wire:model="faviconUpload" accept="image/*" class="w-full rounded-xl border border-sandstone bg-white px-3 py-1.5 text-xs">
                            </div>
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-obsidian/80">Splash Screen Eyebrow Tagline (Web Curtain &amp; Flutter Splash)</label>
                        <input type="text" maxlength="90" wire:model="brand.splash_tagline" class="mt-1 w-full rounded-xl border border-sandstone bg-white px-3.5 py-2 text-sm text-obsidian">
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-obsidian/80">Flutter Splash Progress Label</label>
                        <input type="text" maxlength="80" wire:model="brand.splash_loading_text" class="mt-1 w-full rounded-xl border border-sandstone bg-white px-3.5 py-2 text-sm text-obsidian">
                    </div>

                    <div class="grid gap-3 pt-2 sm:grid-cols-2">
                        <label class="flex cursor-pointer items-center gap-3 rounded-xl border border-sandstone bg-white/80 p-3">
                            <input type="checkbox" wire:model="brand.enable_aurora_animations" class="h-4 w-4 rounded accent-emerald-700">
                            <span class="text-xs font-semibold text-obsidian">Enable Ambient Aurora Motion</span>
                        </label>
                        <label class="flex cursor-pointer items-center gap-3 rounded-xl border border-sandstone bg-white/80 p-3">
                            <input type="checkbox" wire:model="brand.enable_entry_curtain" class="h-4 w-4 rounded accent-emerald-700">
                            <span class="text-xs font-semibold text-obsidian">Enable Website Monogram Entry Curtain</span>
                        </label>
                    </div>
                </div>

                {{-- Typography & Geometry --}}
                <div class="glass-card space-y-4 p-6">
                    <div>
                        <span class="text-[10px] font-bold uppercase tracking-[0.22em] text-brass">TYPOGRAPHY &amp; GEOMETRY</span>
                        <h2 class="mt-1 font-serif text-2xl font-semibold text-obsidian">Fonts, Radii &amp; Glassmorphism</h2>
                    </div>

                    <div class="grid gap-4 sm:grid-cols-3">
                        <div>
                            <label class="block text-xs font-semibold text-obsidian/80">Editorial Heading Font</label>
                            <select wire:model="brand.heading_font" class="mt-1 w-full rounded-xl border border-sandstone bg-white px-3 py-2 text-sm text-obsidian">
                                @foreach(array_keys($fontCatalog['heading']) as $fontName)
                                    <option value="{{ $fontName }}">{{ $fontName }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-obsidian/80">UI &amp; Body Sans Font</label>
                            <select wire:model="brand.body_font" class="mt-1 w-full rounded-xl border border-sandstone bg-white px-3 py-2 text-sm text-obsidian">
                                @foreach(array_keys($fontCatalog['body']) as $fontName)
                                    <option value="{{ $fontName }}">{{ $fontName }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-obsidian/80">Tariff &amp; Folio Mono Font</label>
                            <select wire:model="brand.mono_font" class="mt-1 w-full rounded-xl border border-sandstone bg-white px-3 py-2 text-sm text-obsidian">
                                @foreach(array_keys($fontCatalog['mono']) as $fontName)
                                    <option value="{{ $fontName }}">{{ $fontName }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="grid gap-4 pt-2 sm:grid-cols-3">
                        <div class="rounded-xl border border-sandstone bg-white/80 p-3.5">
                            <div class="flex justify-between text-xs font-semibold">
                                <span>Card Radius</span>
                                <span class="font-mono text-emerald-deep">{{ $brand['card_radius_px'] ?? 24 }}px</span>
                            </div>
                            <input type="range" min="8" max="36" wire:model.live="brand.card_radius_px" class="mt-2 w-full accent-emerald-700">
                        </div>
                        <div class="rounded-xl border border-sandstone bg-white/80 p-3.5">
                            <div class="flex justify-between text-xs font-semibold">
                                <span>Button Radius</span>
                                <span class="font-mono text-emerald-deep">{{ ($brand['button_radius_px'] ?? 999) >= 100 ? 'Pill' : ($brand['button_radius_px'] ?? 24).'px' }}</span>
                            </div>
                            <input type="range" min="8" max="60" value="{{ min(60, (int) ($brand['button_radius_px'] ?? 60)) }}" wire:change="$set('brand.button_radius_px', $event.target.value >= 56 ? 999 : $event.target.value)" class="mt-2 w-full accent-emerald-700">
                        </div>
                        <div class="rounded-xl border border-sandstone bg-white/80 p-3.5">
                            <div class="flex justify-between text-xs font-semibold">
                                <span>Glass Blur</span>
                                <span class="font-mono text-emerald-deep">{{ $brand['glass_blur_px'] ?? 20 }}px</span>
                            </div>
                            <input type="range" min="0" max="32" wire:model.live="brand.glass_blur_px" class="mt-2 w-full accent-emerald-700">
                        </div>
                    </div>

                    <div class="flex justify-end pt-2">
                        <button type="button" wire:click="saveTheme" class="btn-aurora px-5 py-2.5 text-xs font-bold uppercase tracking-widest">
                            Save Brand &amp; Typography
                        </button>
                    </div>
                </div>
            </div>
        </div>
    @endif

    {{-- ======================================================================
         TAB 2: LARAVEL FRONT PUBLIC WEBSITE COLORS
         ====================================================================== --}}
    @if($activeTab === 'web_theme')
        <div class="grid gap-6 xl:grid-cols-3">
            <div class="space-y-6 xl:col-span-2">
                @foreach($webColorGroups as $groupTitle => $fields)
                    <div class="glass-card p-6">
                        <h2 class="font-serif text-xl font-bold text-obsidian">{{ $groupTitle }}</h2>
                        <div class="mt-4 grid gap-4 sm:grid-cols-2 md:grid-cols-3">
                            @foreach($fields as $token => $label)
                                <div class="rounded-2xl border border-sandstone bg-white/85 p-3 shadow-xs">
                                    <label class="block text-[11px] font-semibold text-obsidian/80">{{ $label }}</label>
                                    <div class="mt-2 flex items-center gap-2">
                                        <input
                                            type="color"
                                            wire:model.live="web.{{ $token }}"
                                            class="h-9 w-11 cursor-pointer rounded-lg border border-black/15 bg-transparent p-0.5"
                                        >
                                        <input
                                            type="text"
                                            maxlength="7"
                                            wire:model.blur="web.{{ $token }}"
                                            class="w-full rounded-lg border border-sandstone bg-linen/60 px-2.5 py-1.5 font-mono text-xs font-semibold uppercase text-obsidian"
                                        >
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endforeach
            </div>

            {{-- Live Front Website Preview Card --}}
            <div class="space-y-4">
                <div class="glass-card sticky top-4 overflow-hidden p-5">
                    <div class="flex items-center justify-between">
                        <span class="text-[10px] font-bold uppercase tracking-[0.22em] text-brass">LIVE FRONTEND PREVIEW</span>
                        <a href="{{ route('home') }}" target="_blank" class="text-xs font-semibold text-emerald-deep underline">Open Website ↗</a>
                    </div>

                    <div class="mt-3 overflow-hidden rounded-2xl border border-black/10 shadow-lg" style="background-color: {{ $web['canvas_bg'] ?? '#FAF7F2' }}; color: {{ $web['text_primary'] ?? '#11161C' }};">
                        <div class="px-3 py-1.5 text-center text-[10px] font-semibold text-white" style="background: linear-gradient(90deg, {{ $web['announcement_start'] ?? '#0B101E' }}, {{ $web['announcement_end'] ?? '#0F5E4E' }});">
                            DIRECT BOOKING PRIVILEGE · WELCOME10
                        </div>
                        <div class="p-5 text-white" style="background: radial-gradient(at 15% 20%, {{ $web['aurora_emerald'] ?? '#10B981' }}44 0px, transparent 55%), radial-gradient(at 85% 25%, {{ $web['aurora_indigo'] ?? '#6366F1' }}44 0px, transparent 55%), {{ $web['hero_dark_bg'] ?? '#090D18' }};">
                            <span class="inline-block rounded-full border border-white/20 bg-white/10 px-2.5 py-0.5 text-[9px] font-bold uppercase tracking-widest" style="color: {{ $web['accent_gold_light'] ?? '#E8CA82' }};">
                                {{ $brand['monogram'] ?? 'HCN' }} · {{ $brand['brand_subtitle'] ?? 'Kolkata' }}
                            </span>
                            <h3 class="mt-2 font-serif text-xl font-bold leading-snug">{{ $brand['brand_title'] ?? 'HCN Hospitality' }}</h3>
                            <p class="mt-1 text-[11px] opacity-80">Quiet luxury suites &amp; architectural capsule pods.</p>
                            <div class="mt-4">
                                <span
                                    class="inline-block px-4 py-2 text-[10px] font-bold uppercase tracking-widest shadow-md"
                                    style="border-radius: {{ $brand['button_radius_px'] ?? 999 }}px; color: {{ $web['button_text'] ?? '#FAF7F2' }}; background: linear-gradient(135deg, {{ $web['button_grad_start'] ?? '#0F5E4E' }}, {{ $web['button_grad_mid'] ?? '#4338CA' }}, {{ $web['button_grad_end'] ?? '#B89146' }});"
                                >
                                    Reserve Stay →
                                </span>
                            </div>
                        </div>
                        <div class="space-y-3 p-4">
                            <div class="p-3.5 shadow-xs" style="background-color: {{ $web['card_surface'] ?? '#FFFFFF' }}; border: 1px solid {{ $web['border_sandstone'] ?? '#E2D7C3' }}; border-radius: {{ $brand['card_radius_px'] ?? 24 }}px;">
                                <div class="flex items-center justify-between">
                                    <span class="text-[10px] font-bold uppercase" style="color: {{ $web['primary_brand'] ?? '#0F5E4E' }};">Guest House</span>
                                    <span class="font-mono text-xs font-bold" style="color: {{ $web['accent_gold'] ?? '#B89146' }};">₹2,400/night</span>
                                </div>
                                <p class="mt-1 font-serif text-base font-bold" style="color: {{ $web['text_primary'] ?? '#11161C' }};">HCN Mukundapur Sanctuary</p>
                                <p class="text-[11px]" style="color: {{ $web['text_secondary'] ?? '#2B333C' }};">Steps from Medica Superspecialty with verified GST billing.</p>
                            </div>
                        </div>
                    </div>

                    <button type="button" wire:click="saveTheme" class="btn-aurora mt-4 w-full py-2.5 text-xs font-bold uppercase tracking-widest">
                        Save Front Website Colors
                    </button>
                </div>
            </div>
        </div>
    @endif

    {{-- ======================================================================
         TAB 3: LARAVEL ADMIN CONTROL CENTRE BACKEND COLORS
         ====================================================================== --}}
    @if($activeTab === 'admin_theme')
        <div class="grid gap-6 xl:grid-cols-3">
            <div class="space-y-6 xl:col-span-2">
                @foreach($adminColorGroups as $groupTitle => $fields)
                    <div class="glass-card p-6">
                        <h2 class="font-serif text-xl font-bold text-obsidian">{{ $groupTitle }}</h2>
                        <div class="mt-4 grid gap-4 sm:grid-cols-2 md:grid-cols-3">
                            @foreach($fields as $token => $label)
                                <div class="rounded-2xl border border-sandstone bg-white/85 p-3 shadow-xs">
                                    <label class="block text-[11px] font-semibold text-obsidian/80">{{ $label }}</label>
                                    <div class="mt-2 flex items-center gap-2">
                                        <input
                                            type="color"
                                            wire:model.live="admin.{{ $token }}"
                                            class="h-9 w-11 cursor-pointer rounded-lg border border-black/15 bg-transparent p-0.5"
                                        >
                                        <input
                                            type="text"
                                            maxlength="7"
                                            wire:model.blur="admin.{{ $token }}"
                                            class="w-full rounded-lg border border-sandstone bg-linen/60 px-2.5 py-1.5 font-mono text-xs font-semibold uppercase text-obsidian"
                                        >
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endforeach
            </div>

            {{-- Live Admin Control Centre Shell Preview --}}
            <div class="space-y-4">
                <div class="glass-card sticky top-4 p-5">
                    <span class="text-[10px] font-bold uppercase tracking-[0.22em] text-brass">LIVE BACKEND PREVIEW</span>
                    <div class="mt-3 overflow-hidden rounded-2xl border border-black/15 shadow-lg">
                        <div class="px-3 py-1.5 text-[9px] font-bold uppercase tracking-widest" style="background: linear-gradient(90deg, {{ $admin['banner_global_start'] ?? '#0B101E' }}, {{ $admin['banner_global_end'] ?? '#1E1B4B' }}); color: {{ $admin['accent_gold_light'] ?? '#E8CA82' }};">
                            ● GROUP CONTROL CENTRE · CONSOLIDATED
                        </div>
                        <div class="grid grid-cols-12" style="min-height: 220px;">
                            <div class="col-span-5 space-y-2 p-3" style="background: linear-gradient(180deg, {{ $admin['sidebar_bg_start'] ?? '#090D18' }}, {{ $admin['sidebar_bg_mid'] ?? '#0B101E' }}, {{ $admin['sidebar_bg_end'] ?? '#18232A' }}); color: {{ $admin['sidebar_text'] ?? '#FAF7F2' }};">
                                <div class="font-serif text-xs font-bold">{{ $brand['monogram'] ?? 'HCN' }} Control</div>
                                <div class="rounded-lg px-2 py-1.5 text-[10px] font-semibold" style="background: linear-gradient(90deg, {{ $admin['sidebar_active_start'] ?? '#10B981' }}55, {{ $admin['sidebar_active_end'] ?? '#6366F1' }}55);">
                                    Overview
                                </div>
                                <div class="px-2 py-1 text-[10px] opacity-70">Tape Chart</div>
                                <div class="px-2 py-1 text-[10px] opacity-70">Modules</div>
                                <div class="px-2 py-1 text-[10px] opacity-70">Theme Studio</div>
                            </div>
                            <div class="col-span-7 space-y-2.5 p-3" style="background-color: {{ $admin['workspace_bg'] ?? '#FAF7F2' }}; color: {{ $admin['text_primary'] ?? '#11161C' }};">
                                <div class="rounded-lg px-2.5 py-1.5 text-[10px] font-medium shadow-2xs" style="background-color: {{ $admin['header_bg'] ?? '#FFFFFF' }}; border: 1px solid {{ $admin['border_color'] ?? '#E2D7C3' }};">
                                    ⌕ Search bookings...
                                </div>
                                <div class="rounded-xl p-3 shadow-2xs" style="background-color: {{ $admin['card_bg'] ?? '#FFFFFF' }}; border: 1px solid {{ $admin['border_color'] ?? '#E2D7C3' }};">
                                    <span class="text-[9px] font-bold uppercase" style="color: {{ $admin['accent_primary'] ?? '#0F5E4E' }};">RevPAR &amp; Occupancy</span>
                                    <div class="mt-1 font-mono text-sm font-bold">₹4,82,900</div>
                                    <span class="mt-2 inline-block rounded-full px-2.5 py-0.5 text-[9px] font-bold text-white" style="background-color: {{ $admin['accent_primary'] ?? '#0F5E4E' }};">
                                        Action Button
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <button type="button" wire:click="saveTheme" class="btn-aurora mt-4 w-full py-2.5 text-xs font-bold uppercase tracking-widest">
                        Save &amp; Apply to Control Centre
                    </button>
                </div>
            </div>
        </div>
    @endif

    {{-- ======================================================================
         TAB 4: FLUTTER MOBILE / WEB / DESKTOP APP & ULTRA-PREMIUM SPLASH
         ====================================================================== --}}
    @if($activeTab === 'flutter_app_theme')
        @php
            $bhSplashLogo = file_exists(public_path('images/logo_without_name_light.png'))
                ? asset('images/logo_without_name_light.png')
                : asset('images/logo_without_name_light.PNG');
            $isDarkAppPreview = !empty($app['dark_mode_default']);
            $previewCanvas = $isDarkAppPreview ? '#060D1C' : '#F8FAFC';
            $previewText = $isDarkAppPreview ? '#F8FAFC' : '#0F172A';
            $previewSubtext = $isDarkAppPreview ? '#CBD5E1' : '#475569';
            $previewCard = $isDarkAppPreview ? '#111E36' : '#FFFFFF';
            $previewBorder = $isDarkAppPreview ? 'rgba(255,255,255,0.14)' : '#CBD8EA';
            $rawSplashTitle = trim((string) ($brand['brand_title'] ?? 'BookingHai'));
            $cleanSplashTitle = ($rawSplashTitle === '' || stripos($rawSplashTitle, 'HCN PMS') !== false) ? 'BookingHai' : $rawSplashTitle;
            $rawSplashLoad = str_ireplace(['SANCTUARIES', 'SANCTUARY'], ['PROPERTIES', 'PROPERTY'], trim((string) ($brand['splash_loading_text'] ?? 'PREPARING LIVE CONCIERGE')));
        @endphp
        <style>
            @keyframes bhPreviewSpinCw { from { transform: rotate(0deg); } to { transform: rotate(360deg); } }
            @keyframes bhPreviewSpinCcw { from { transform: rotate(360deg); } to { transform: rotate(0deg); } }
            @keyframes bhPreviewFloat { 0%, 100% { transform: translateY(0) scale(1); } 50% { transform: translateY(-4px) scale(1.04); } }
            @keyframes bhPreviewComet { 0% { width: 18%; } 65% { width: 92%; } 100% { width: 100%; } }
            @keyframes bhPreviewSheen { 0% { transform: translateX(-160%) skewX(-22deg); } 55%, 100% { transform: translateX(240%) skewX(-22deg); } }
        </style>
        <div class="grid gap-6 xl:grid-cols-12">
            <div class="space-y-6 xl:col-span-7">
                <div class="glass-card p-6">
                    <div class="flex flex-wrap items-center justify-between gap-4">
                        <div>
                            <span class="text-[10px] font-bold uppercase tracking-[0.22em] text-[#0052CC]">FLUTTER RUNTIME CONTROLS · BLUE &amp; ORANGE LOCKED</span>
                            <h2 class="mt-1 font-serif text-xl font-bold text-obsidian">App Mode, Radii &amp; Animated Splash Timing</h2>
                        </div>
                        <div class="flex flex-wrap items-center gap-2">
                            <button
                                type="button"
                                wire:click="applyFlutterBlueOrangeDefaults"
                                class="rounded-full border border-[#0052CC]/30 bg-gradient-to-r from-[#0052CC]/10 to-[#FF8A00]/15 px-3.5 py-2 text-[11px] font-bold text-[#0052CC] transition hover:from-[#0052CC] hover:to-[#FF8A00] hover:text-white"
                            >
                                ✦ Sync Blue &amp; Orange Tokens
                            </button>
                            <label class="flex cursor-pointer items-center gap-2.5 rounded-full border border-sandstone bg-white px-4 py-2 text-xs font-bold text-obsidian shadow-2xs">
                                <input type="checkbox" wire:model.live="app.dark_mode_default" class="h-4 w-4 rounded accent-[#0052CC]">
                                <span>Dark Mode Default in App</span>
                            </label>
                        </div>
                    </div>

                    <div class="mt-4 grid gap-4 sm:grid-cols-3">
                        <div class="rounded-xl border border-sandstone bg-white/90 p-3.5">
                            <div class="flex justify-between text-xs font-semibold">
                                <span>App Card Radius</span>
                                <span class="font-mono font-bold text-[#0052CC]">{{ $app['card_radius'] ?? 24 }}dp</span>
                            </div>
                            <input type="range" min="8" max="36" wire:model.live="app.card_radius" class="mt-2 w-full accent-[#0052CC]">
                        </div>
                        <div class="rounded-xl border border-sandstone bg-white/90 p-3.5">
                            <div class="flex justify-between text-xs font-semibold">
                                <span>App Button Radius</span>
                                <span class="font-mono font-bold text-[#EA580C]">{{ ($app['button_radius'] ?? 999) >= 100 ? 'Pill' : ($app['button_radius'] ?? 24).'dp' }}</span>
                            </div>
                            <input type="range" min="8" max="60" value="{{ min(60, (int) ($app['button_radius'] ?? 60)) }}" wire:change="$set('app.button_radius', $event.target.value >= 56 ? 999 : $event.target.value)" class="mt-2 w-full accent-[#F97316]">
                        </div>
                        <div class="rounded-xl border border-sandstone bg-white/90 p-3.5">
                            <div class="flex justify-between text-xs font-semibold">
                                <span>Splash Duration</span>
                                <span class="font-mono font-bold text-[#0052CC]">{{ max(3800, (int) ($app['splash_duration_ms'] ?? 3800)) }}ms</span>
                            </div>
                            <input type="range" min="2000" max="5500" step="100" wire:model.live="app.splash_duration_ms" class="mt-2 w-full accent-[#0052CC]">
                        </div>
                    </div>
                </div>

                @foreach($appColorGroups as $groupTitle => $fields)
                    <div class="glass-card p-6">
                        <h2 class="font-serif text-xl font-bold text-obsidian">{{ $groupTitle }}</h2>
                        <div class="mt-4 grid gap-4 sm:grid-cols-2 md:grid-cols-3">
                            @foreach($fields as $token => $label)
                                <div class="rounded-2xl border border-sandstone bg-white/90 p-3 shadow-xs">
                                    <label class="block text-[11px] font-semibold text-obsidian/80">{{ $label }}</label>
                                    <div class="mt-2 flex items-center gap-2">
                                        <input
                                            type="color"
                                            wire:model.live="app.{{ $token }}"
                                            class="h-9 w-11 cursor-pointer rounded-lg border border-black/15 bg-transparent p-0.5"
                                        >
                                        <input
                                            type="text"
                                            maxlength="7"
                                            wire:model.blur="app.{{ $token }}"
                                            class="w-full rounded-lg border border-sandstone bg-linen/60 px-2.5 py-1.5 font-mono text-xs font-semibold uppercase text-obsidian"
                                        >
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endforeach
            </div>

            {{-- Live Flutter Mobile App + Animated 3D BH Logo Splash Dual Frame Preview (Exact Match to Flutter App) --}}
            <div class="space-y-4 xl:col-span-5">
                <div class="glass-card sticky top-4 space-y-4 p-5">
                    <div class="flex items-center justify-between gap-2">
                        <span class="text-[10px] font-bold uppercase tracking-[0.22em] text-[#0052CC]">FLUTTER LIVE APP &amp; SPLASH PREVIEW</span>
                        <span class="inline-flex items-center gap-1.5 rounded-full bg-gradient-to-r from-[#0052CC]/12 to-[#FF8A00]/18 px-2.5 py-0.5 text-[9px] font-extrabold uppercase tracking-wider text-[#0052CC]">
                            <span class="h-1.5 w-1.5 animate-pulse rounded-full bg-[#FF8A00]"></span>
                            Blue &amp; Orange v2
                        </span>
                    </div>

                    <div class="grid grid-cols-1 gap-3.5 sm:grid-cols-2">
                        {{-- Frame 1: Exact Replica of Flutter HcnAnimatedSplashScreen --}}
                        <div
                            class="relative flex flex-col items-center justify-between overflow-hidden rounded-[2rem] border-2 border-white/15 p-4 text-center text-white shadow-2xl"
                            style="min-height: 330px; background: radial-gradient(circle at 16% 18%, rgba(255, 138, 0, 0.28), transparent 48%), radial-gradient(circle at 84% 22%, rgba(14, 122, 254, 0.34), transparent 52%), radial-gradient(circle at 80% 84%, rgba(0, 82, 204, 0.42), transparent 55%), linear-gradient(150deg, #050A15 0%, #09152E 52%, #0D2247 100%);"
                        >
                            {{-- Top Pill --}}
                            <div class="inline-flex items-center gap-1.5 rounded-full border border-[#FFB84D]/35 bg-white/[0.07] px-2.5 py-1 text-[7px] font-extrabold uppercase tracking-[0.18em] text-[#FFB84D]">
                                <span class="h-1.5 w-1.5 animate-pulse rounded-full bg-[#0E7AFE]"></span>
                                BOOKINGHAI HOSPITALITY OS
                            </div>

                            {{-- Centerpiece: Dual-Tone Blue & Orange Orbit Rings + Glowing White BH Logo Medallion --}}
                            <div class="my-2 flex flex-col items-center">
                                <div class="relative flex h-24 w-24 items-center justify-center">
                                    {{-- Outer Conic Ring --}}
                                    <div class="absolute inset-0 rounded-full border-2 border-white/10" style="border-top-color: #FF8A00; border-right-color: #0E7AFE; box-shadow: 0 0 22px rgba(14,122,254,0.35); animation: bhPreviewSpinCw 5s linear infinite;"></div>
                                    {{-- Inner Dashed Ring --}}
                                    <div class="absolute inset-2 rounded-full border border-dashed border-white/20" style="border-bottom-color: #00B4FF; border-left-color: #FFB84D; animation: bhPreviewSpinCcw 7s linear infinite;"></div>
                                    {{-- Glowing Circular White Medallion Holding BH Splash Logo --}}
                                    <div
                                        class="relative z-10 flex h-16 w-16 items-center justify-center overflow-hidden rounded-full p-[2.5px]"
                                        style="background: conic-gradient(from 0deg, #FF8A00, #FFC837, #00B4FF, #0052CC, #FF8A00); box-shadow: -4px -4px 18px rgba(255,138,0,0.36), 4px 6px 22px rgba(0,82,204,0.48); animation: bhPreviewFloat 2.8s ease-in-out infinite;"
                                    >
                                        <div class="relative flex h-full w-full items-center justify-center overflow-hidden rounded-full bg-gradient-to-br from-white via-[#F8FAFF] to-[#EEF4FF] p-2.5">
                                            <img src="{{ $bhSplashLogo }}" alt="BookingHai Splash Logo" class="h-full w-full object-contain">
                                            <div class="pointer-events-none absolute -inset-4 w-1/2 bg-gradient-to-r from-transparent via-white/80 to-transparent" style="animation: bhPreviewSheen 2.6s ease-in-out infinite;"></div>
                                        </div>
                                    </div>
                                </div>

                                {{-- Brand Title & Diamond Filigree --}}
                                <div class="mt-3 font-serif text-base font-bold tracking-wide text-white">{{ $cleanSplashTitle }}</div>
                                <div class="mt-1 flex items-center gap-1.5 opacity-80">
                                    <span class="h-[1px] w-6 bg-gradient-to-r from-transparent to-[#FFB84D]"></span>
                                    <span class="text-[7px] text-[#FFB84D]">✦</span>
                                    <span class="h-[1px] w-6 bg-gradient-to-l from-transparent to-[#00B4FF]"></span>
                                </div>
                                <div class="mt-1.5 flex flex-wrap justify-center gap-1">
                                    <span class="rounded-full bg-white/10 px-1.5 py-0.5 text-[6.5px] font-bold tracking-wider text-sky-200">MUKUNDAPUR</span>
                                    <span class="rounded-full bg-white/10 px-1.5 py-0.5 text-[6.5px] font-bold tracking-wider text-amber-200">SALT LAKE</span>
                                </div>
                            </div>

                            {{-- Bottom Comet Progress Bar --}}
                            <div class="w-full space-y-1.5">
                                <div class="h-1.5 w-full overflow-hidden rounded-full bg-white/12 p-[1px]">
                                    <div class="h-full rounded-full" style="background: linear-gradient(90deg, #0052CC 0%, #00B4FF 50%, #FF8A00 100%); box-shadow: 0 0 10px rgba(255,138,0,0.65); animation: bhPreviewComet 3.4s ease-in-out infinite;"></div>
                                </div>
                                <div class="text-[7px] font-bold uppercase tracking-[0.18em] text-slate-300/85">{{ $rawSplashLoad ?: 'PREPARING LIVE CONCIERGE' }}</div>
                            </div>
                        </div>

                        {{-- Frame 2: Exact Replica of Flutter MainShellScreen + ExploreScreen --}}
                        <div
                            class="flex flex-col justify-between rounded-[2rem] border-2 p-3 shadow-2xl transition-colors duration-300"
                            style="min-height: 330px; background-color: {{ $previewCanvas }}; color: {{ $previewText }}; border-color: {{ $isDarkAppPreview ? 'rgba(56,189,248,0.25)' : 'rgba(15,23,42,0.12)' }};"
                        >
                            <div class="space-y-2.5">
                                {{-- Top Glass App Bar --}}
                                <div class="flex items-center justify-between rounded-2xl px-2 py-1.5 shadow-xs" style="background-color: {{ $previewCard }}; border: 1px solid {{ $previewBorder }};">
                                    <div class="flex items-center gap-1.5 min-w-0">
                                        <span class="flex h-5 w-5 shrink-0 items-center justify-center rounded-lg text-[9px] font-bold text-white" style="background: linear-gradient(135deg, #0052CC, #FF8A00);">☰</span>
                                        <img src="{{ $bhSplashLogo }}" alt="BH" class="h-5 w-5 shrink-0 rounded-full bg-white p-0.5 object-contain ring-1 ring-slate-200">
                                        <div class="min-w-0 leading-none">
                                            <div class="truncate font-serif text-[10px] font-bold">{{ $cleanSplashTitle }}</div>
                                            <div class="mt-0.5 text-[6px] font-extrabold uppercase tracking-wider text-[#F97316]">● KOLKATA PROPERTIES</div>
                                        </div>
                                    </div>
                                    <span class="flex h-5 w-5 items-center justify-center rounded-lg text-[9px]" style="background-color: {{ $isDarkAppPreview ? 'rgba(255,138,0,0.18)' : 'rgba(0,82,204,0.10)' }}; color: {{ $isDarkAppPreview ? '#FFB84D' : '#0052CC' }};">
                                        {{ $isDarkAppPreview ? '☀' : '☾' }}
                                    </span>
                                </div>

                                {{-- Blue & Orange Aurora Hero Card --}}
                                <div class="rounded-2xl p-3 text-white shadow-md" style="background: linear-gradient(135deg, #061024 0%, #0044AA 54%, #D95B00 100%); border-radius: {{ min(20, max(10, (int) ($app['card_radius'] ?? 24))) }}px;">
                                    <div class="flex items-center justify-between">
                                        <span class="rounded-full bg-white/15 px-2 py-0.5 text-[6.5px] font-extrabold uppercase tracking-wider text-[#FFB84D]">BOOKINGHAI KOLKATA</span>
                                        <span class="text-[6.5px] font-bold text-sky-200">● LIVE FOLIO</span>
                                    </div>
                                    <div class="mt-1.5 font-serif text-xs font-bold leading-tight">Quiet luxury suites &amp; hostel pods</div>
                                    <div class="mt-2.5 flex items-center gap-1.5">
                                        <span
                                            class="inline-block px-2.5 py-1 text-[7.5px] font-extrabold uppercase tracking-wider text-white shadow"
                                            style="border-radius: {{ $app['button_radius'] ?? 999 }}px; background: linear-gradient(135deg, #EA580C, #FF8A00);"
                                        >
                                            Reserve Stay
                                        </span>
                                        <span
                                            class="inline-block border border-white/30 bg-white/10 px-2 py-1 text-[7px] font-bold uppercase text-white"
                                            style="border-radius: {{ $app['button_radius'] ?? 999 }}px;"
                                        >
                                            Properties
                                        </span>
                                    </div>
                                </div>

                                {{-- Property Preview Card --}}
                                <div class="p-2.5 shadow-2xs" style="background-color: {{ $previewCard }}; border: 1px solid {{ $previewBorder }}; border-radius: {{ min(18, max(8, (int) ($app['card_radius'] ?? 24))) }}px;">
                                    <div class="flex items-center justify-between">
                                        <span class="rounded-full bg-[#0052CC]/12 px-2 py-0.5 text-[7px] font-extrabold uppercase text-[#0E7AFE]">PROPERTY</span>
                                        <span class="font-mono text-[8px] font-bold text-[#F97316]">₹2,400/night</span>
                                    </div>
                                    <div class="mt-1 font-serif text-[11px] font-bold">Mukundapur Executive Suites</div>
                                    <div class="text-[8px]" style="color: {{ $previewSubtext }};">📍 EM Bypass · Direct SAC 996311 GST</div>
                                </div>
                            </div>

                            {{-- 5-Tab Floating Glass Bottom Bar --}}
                            <div class="mt-2 flex items-center justify-between rounded-full px-1.5 py-1 text-[7px] font-bold text-white shadow-lg" style="background-color: #070E1E; border: 1px solid rgba(14,122,254,0.30);">
                                <span class="rounded-full px-2 py-0.5 text-white shadow" style="background: linear-gradient(135deg, #0052CC, #FF8A00);">Home</span>
                                <span class="px-1 opacity-75">Properties</span>
                                <span class="px-1 text-[#FFB84D]">Reserve</span>
                                <span class="px-1 opacity-75">Stays</span>
                                <span class="px-1 opacity-75">Account</span>
                            </div>
                        </div>
                    </div>

                    <p class="text-[11px] leading-relaxed text-obsidian/70">
                        Synced with the Flutter app via <code class="rounded bg-linen px-1.5 py-0.5 font-mono text-[10px]">GET /api/v1/bootstrap</code> &amp; <code class="rounded bg-linen px-1.5 py-0.5 font-mono text-[10px]">GET /api/v1/theme</code>. Brand colors stay locked to BookingHai Royal Blue &amp; Sunset Orange matching your splash logo.
                    </p>

                    <button
                        type="button"
                        wire:click="saveTheme"
                        class="w-full rounded-full py-3 text-xs font-extrabold uppercase tracking-[0.18em] text-white shadow-lg transition hover:-translate-y-0.5"
                        style="background: linear-gradient(135deg, #0052CC 0%, #0E7AFE 52%, #FF8A00 100%); box-shadow: 0 14px 28px -10px rgba(0, 82, 204, 0.55);"
                    >
                        Save &amp; Sync Flutter App Theme
                    </button>
                </div>
            </div>
        </div>
    @endif
</div>
