@php
    $cleanTerm = fn(?string $text, string $fallback = '') => str_ireplace(
        [
            'HCN Guest House Private Limited',
            'HCN Guest House Pvt. Ltd.',
            'HCN Hospitality',
            'HCN',
            'Sanctuaries',
            'sanctuaries',
            'Sanctuary',
            'sanctuary',
        ],
        [
            'BookingHai Hospitality Private Limited',
            'BookingHai Hospitality',
            'BookingHai',
            'BookingHai',
            'Properties',
            'properties',
            'Property',
            'property',
        ],
        (string) ($text !== null && $text !== '' ? $text : $fallback),
    );

    $bhLogoIcon = file_exists(public_path('images/logo_without_name_light.png'))
        ? asset('images/logo_without_name_light.png')
        : asset('images/logo_without_name_light.PNG');

    $bhLogoFull = file_exists(public_path('images/logo_with_name_light.PNG'))
        ? asset('images/logo_with_name_light.PNG')
        : asset('images/logo_with_name_light.png');

    $coverImage = $post['featured_image'] ?: '/images/hospitality/hero-sanctuary.svg';
    $galleryImages = is_array($post['gallery_images'] ?? null)
        ? array_values(array_filter($post['gallery_images']))
        : [];
    $allLightboxPhotos = array_values(array_unique(array_merge([$coverImage], $galleryImages)));

    $cleanTitle = $cleanTerm($post['title'] ?? '');
    $cleanAuthor = $cleanTerm($post['author_name'] ?? 'BookingHai Editorial Desk');

    $sidebarProperties = \App\Models\Property::query()
        ->active()
        ->orderByDesc('is_featured')
        ->limit(3)
        ->get(['id', 'name', 'slug', 'area', 'hero_image', 'gallery_json']);
@endphp

<div class="bh-article-root relative overflow-x-clip" x-data="{
    lightboxOpen: false,
    lightboxPhotos: @js($allLightboxPhotos),
    lightboxIdx: 0,
    copiedLink: false,
    openLightbox(idx = 0) {
        this.lightboxIdx = idx || 0;
        this.lightboxOpen = true;
        document.body.style.overflow = 'hidden';
    },
    closeLightbox() {
        this.lightboxOpen = false;
        document.body.style.overflow = '';
    },
    nextLightbox() {
        if (this.lightboxPhotos.length > 1) {
            this.lightboxIdx = (this.lightboxIdx + 1) % this.lightboxPhotos.length;
        }
    },
    prevLightbox() {
        if (this.lightboxPhotos.length > 1) {
            this.lightboxIdx = (this.lightboxIdx - 1 + this.lightboxPhotos.length) % this.lightboxPhotos.length;
        }
    },
    copyArticleUrl() {
        if (navigator.clipboard) {
            navigator.clipboard.writeText(window.location.href);
        }
        this.copiedLink = true;
        setTimeout(() => { this.copiedLink = false; }, 2200);
    }
}"
    @keydown.escape.window="if (lightboxOpen) closeLightbox()"
    @keydown.arrow-right.window="if (lightboxOpen) nextLightbox()"
    @keydown.arrow-left.window="if (lightboxOpen) prevLightbox()"
    @mousemove.window="
        const target = $event.target.closest('.hcn-ultra-card');
        if (target) {
            const rect = target.getBoundingClientRect();
            target.style.setProperty('--mx', ($event.clientX - rect.left) + 'px');
            target.style.setProperty('--my', ($event.clientY - rect.top) + 'px');
        }
     ">

    {{-- BookingHai Livewire Like, Comment & Route Navigation Loader --}}
    @include('partials.bookinghai-loader', [
        'enableInitialPreloader' => false,
        'preloaderSubtitle' => 'Syncing BookingHai Editorial Story',
    ])

    {{-- FULL-WIDTH 1280PX MAGAZINE GRID, PROSE TYPOGRAPHY & HD LIGHTBOX ENGINE --}}
    <style>
        @keyframes bhArtKenBurns {
            0% {
                transform: scale(1) translate3d(0, 0, 0);
            }

            50% {
                transform: scale(1.06) translate3d(-1%, -0.8%, 0);
            }

            100% {
                transform: scale(1) translate3d(0, 0, 0);
            }
        }

        @keyframes bhArtSheen {
            0% {
                transform: translateX(-140%) skewX(-18deg);
            }

            100% {
                transform: translateX(240%) skewX(-18deg);
            }
        }

        @keyframes bhArtGradientShift {
            0% {
                background-position: 0% 50%;
            }

            50% {
                background-position: 100% 50%;
            }

            100% {
                background-position: 0% 50%;
            }
        }

        @keyframes bhArtBtnBeam {
            0% {
                transform: translateX(-160%) skewX(-22deg);
            }

            45%,
            100% {
                transform: translateX(260%) skewX(-22deg);
            }
        }

        .bh-article-root {
            padding-top: 9rem !important;
            padding-bottom: 5.5rem !important;
        }

        @media (max-width: 640px) {
            .bh-article-root {
                padding-top: 8rem !important;
            }
        }

        /* Full Navbar-Aligned Container (1280px max-w-7xl — eliminates empty side gutters) */
        .bh-article-container {
            width: 100%;
            max-width: 80rem !important;
            margin-left: auto;
            margin-right: auto;
            padding-left: 1rem;
            padding-right: 1rem;
            display: flex;
            flex-direction: column;
            gap: 2.25rem !important;
        }

        @media (min-width: 640px) {
            .bh-article-container {
                padding-left: 1.5rem;
                padding-right: 1.5rem;
            }
        }

        @media (min-width: 1024px) {
            .bh-article-container {
                padding-left: 2rem;
                padding-right: 2rem;
            }
        }

        /* Explicit 2-Column Editorial Magazine Grid */
        .bh-magazine-grid {
            display: grid;
            grid-template-columns: 1fr;
            gap: 2.25rem;
            align-items: start;
        }

        @media (min-width: 1024px) {
            .bh-magazine-grid {
                grid-template-columns: minmax(0, 1fr) 360px;
            }
        }

        @media (min-width: 1280px) {
            .bh-magazine-grid {
                grid-template-columns: minmax(0, 1fr) 390px;
            }
        }

        .bh-main-col-stack {
            display: flex;
            flex-direction: column;
            gap: 2.25rem !important;
        }

        .bh-side-col-stack {
            display: flex;
            flex-direction: column;
            gap: 1.5rem !important;
        }

        @media (min-width: 1024px) {
            .bh-side-sticky {
                position: sticky;
                top: 6.75rem;
            }
        }

        /* Hero Split Header Banner */
        .bh-hero-split {
            display: grid;
            grid-template-columns: 1fr;
            gap: 2rem;
            align-items: center;
        }

        @media (min-width: 1024px) {
            .bh-hero-split {
                grid-template-columns: 7fr 5fr;
            }
        }

        .bh-breadcrumb-row {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 0.75rem;
            margin-bottom: -0.5rem !important;
        }

        .bh-breadcrumb-pill {
            display: inline-flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 0.55rem;
            padding: 0.5rem 1.15rem !important;
            border-radius: 9999px;
            background: rgba(255, 255, 255, 0.96) !important;
            border: 1px solid rgba(15, 23, 42, 0.1) !important;
            box-shadow: 0 6px 18px rgba(10, 18, 36, 0.06);
            font-size: 0.75rem;
            line-height: 1.15rem;
            color: rgba(11, 18, 32, 0.72);
        }

        .hcn-kenburns {
            animation: bhArtKenBurns 22s ease-in-out infinite;
            will-change: transform;
        }

        .hcn-ultra-card {
            position: relative;
            transition:
                transform 0.45s cubic-bezier(0.22, 1, 0.36, 1),
                box-shadow 0.45s cubic-bezier(0.22, 1, 0.36, 1),
                border-color 0.35s ease;
        }

        .hcn-ultra-card:hover {
            transform: translateY(-3px);
            box-shadow:
                0 24px 52px -14px rgba(10, 18, 36, 0.16),
                0 0 26px -8px rgba(0, 82, 204, 0.12),
                0 0 18px -10px rgba(255, 153, 0, 0.15);
        }

        .hcn-ultra-card::before {
            content: "";
            position: absolute;
            inset: 0;
            border-radius: inherit;
            background: radial-gradient(380px circle at var(--mx, 50%) var(--my, 0%),
                    rgba(255, 153, 0, 0.08),
                    rgba(0, 82, 204, 0.04) 45%,
                    transparent 75%);
            opacity: 0;
            transition: opacity 0.35s ease;
            pointer-events: none;
            z-index: 1;
        }

        .hcn-ultra-card:hover::before {
            opacity: 1;
        }

        .hcn-ultra-card::after {
            content: "";
            position: absolute;
            inset: 0;
            width: 55%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
            transform: translateX(-160%) skewX(-18deg);
            pointer-events: none;
            z-index: 2;
        }

        .hcn-ultra-card:hover::after {
            animation: bhArtSheen 1.1s cubic-bezier(0.22, 1, 0.36, 1);
        }

        .hcn-img-zoom {
            transition: transform 0.75s cubic-bezier(0.16, 1, 0.3, 1);
        }

        .group:hover .hcn-img-zoom {
            transform: scale(1.06);
        }

        .hcn-conic-frame {
            position: relative;
        }

        .hcn-conic-frame::before {
            content: "";
            position: absolute;
            inset: -1px;
            border-radius: inherit;
            padding: 1.35px;
            background: linear-gradient(125deg, #ff9900, #0052cc, #10b981, #e2c777, #ff9900);
            background-size: 260% 260%;
            animation: bhArtGradientShift 7s ease infinite;
            -webkit-mask: linear-gradient(#fff 0 0) content-box, linear-gradient(#fff 0 0);
            -webkit-mask-composite: xor;
            mask-composite: exclude;
            pointer-events: none;
        }

        .bh-btn-shine {
            position: relative;
            overflow: hidden;
            transition: transform 0.3s cubic-bezier(0.22, 1, 0.36, 1), box-shadow 0.3s ease;
        }

        .bh-btn-shine:hover {
            transform: translateY(-2px) scale(1.02);
            box-shadow: 0 14px 28px -6px rgba(0, 82, 204, 0.34);
        }

        .bh-btn-shine::after {
            content: "";
            position: absolute;
            inset: 0;
            width: 45%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.44), transparent);
            transform: translateX(-160%) skewX(-22deg);
            animation: bhArtBtnBeam 3.8s cubic-bezier(0.22, 1, 0.36, 1) infinite;
            pointer-events: none;
        }

        .bh-brand-chip {
            display: inline-flex;
            align-items: center;
            gap: 0.45rem;
            padding: 0.28rem 0.85rem 0.28rem 0.32rem;
            border-radius: 9999px;
            background: rgba(255, 255, 255, 0.96);
            border: 1px solid rgba(15, 23, 42, 0.1);
            box-shadow: 0 4px 14px rgba(10, 18, 36, 0.06);
            font-size: 10px;
            font-weight: 800;
            letter-spacing: 0.16em;
            text-transform: uppercase;
            color: #0b1220;
        }

        .bh-mini-icon-disc {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 1.35rem;
            height: 1.35rem;
            border-radius: 9999px;
            background: #ffffff;
            padding: 2px;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.16);
            flex-shrink: 0;
        }

        .bh-wordmark-badge {
            display: inline-flex;
            align-items: center;
            background: #ffffff;
            border-radius: 0.75rem;
            padding: 0.28rem 0.65rem;
            box-shadow: 0 8px 20px rgba(10, 18, 36, 0.18);
            border: 1px solid rgba(15, 23, 42, 0.08);
        }

        /* Editorial Cover Image Stage inside Split Hero */
        .bh-cover-stage {
            position: relative;
            width: 100%;
            height: 340px !important;
            overflow: hidden;
            border-radius: 1.25rem;
            background-color: #0b1220;
            cursor: zoom-in;
        }

        @media (max-width: 640px) {
            .bh-cover-stage {
                height: 250px !important;
            }
        }

        .bh-cover-stage-img {
            position: absolute;
            inset: 0;
            width: 100% !important;
            height: 100% !important;
            object-fit: cover !important;
            display: block;
        }

        /* Luxury Editorial Article Prose Typography */
        .bh-editorial-prose h2 {
            font-family: var(--font-serif, Georgia, serif);
            font-size: 1.65rem;
            font-weight: 700;
            color: #0b1220;
            margin-top: 2rem;
            margin-bottom: 0.85rem;
            line-height: 1.25;
        }

        .bh-editorial-prose h3 {
            font-family: var(--font-serif, Georgia, serif);
            font-size: 1.3rem;
            font-weight: 700;
            color: #0b1220;
            margin-top: 1.6rem;
            margin-bottom: 0.65rem;
        }

        .bh-editorial-prose p {
            margin-bottom: 1.15rem;
            line-height: 1.84;
        }

        .bh-editorial-prose ul,
        .bh-editorial-prose ol {
            margin: 1rem 0 1.25rem 1.35rem;
            line-height: 1.75;
        }

        .bh-editorial-prose blockquote {
            border-left: 4px solid #ff9900;
            background: rgba(248, 245, 239, 0.85);
            padding: 1rem 1.35rem;
            border-radius: 0 1rem 1rem 0;
            font-style: italic;
            color: #1e293b;
            margin: 1.5rem 0;
        }

        .bh-editorial-prose img,
        .bh-editorial-prose figure img {
            border-radius: 1.25rem;
            margin: 1.5rem 0;
            box-shadow: 0 12px 32px rgba(10, 18, 36, 0.12);
        }

        /* Crisp Comment Form Inputs */
        .bh-comment-input {
            background-color: #ffffff;
            border: 1px solid rgba(15, 23, 42, 0.14);
            border-radius: 0.85rem;
            color: #0b1220;
            transition: border-color 0.25s ease, box-shadow 0.25s ease;
        }

        .bh-comment-input:focus {
            border-color: #0052cc;
            outline: none;
            box-shadow: 0 0 0 3px rgba(0, 82, 204, 0.14);
        }

        .bh-comment-select {
            appearance: none !important;
            -webkit-appearance: none !important;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 24 24' stroke='%230b1220' stroke-width='2'%3E%3Cpath stroke-linecap='round' stroke-linejoin='round' d='M19 9l-7 7-7-7'/%3E%3C/svg%3E") !important;
            background-repeat: no-repeat !important;
            background-position: right 0.8rem center !important;
            background-size: 0.9rem 0.9rem !important;
            padding-right: 2.25rem !important;
        }

        .bh-comment-select option {
            background-color: #ffffff !important;
            color: #0b1220 !important;
        }

        /* Fullscreen HD Lightbox Modal */
        .bh-hd-modal-backdrop {
            position: fixed;
            inset: 0;
            z-index: 99995;
            background: rgba(5, 10, 22, 0.94);
            backdrop-filter: blur(18px);
            -webkit-backdrop-filter: blur(18px);
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 1.25rem;
        }

        .bh-hd-modal-card {
            position: relative;
            width: 100%;
            max-width: 1080px;
            border-radius: 1.5rem;
            background: #091122;
            border: 1px solid rgba(255, 255, 255, 0.18);
            box-shadow: 0 32px 80px rgba(0, 0, 0, 0.85);
            overflow: hidden;
            display: flex;
            flex-direction: column;
        }

        .bh-hd-viewport {
            position: relative;
            width: 100%;
            height: 70vh;
            min-height: 320px;
            max-height: 720px;
            background: #050914;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
        }

        .bh-hd-full-img {
            width: 100%;
            height: 100%;
            object-fit: contain;
            display: block;
        }

        .bh-hd-nav-btn {
            position: absolute;
            top: 50%;
            transform: translateY(-50%);
            z-index: 20;
            width: 44px;
            height: 44px;
            border-radius: 9999px;
            background: rgba(9, 17, 34, 0.88);
            border: 1px solid rgba(255, 255, 255, 0.28);
            color: #ffffff;
            font-size: 18px;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.2s ease;
        }

        .bh-hd-nav-btn:hover {
            background: #ffffff;
            color: #091122;
            transform: translateY(-50%) scale(1.06);
        }
    </style>

    {{-- Subtle Ambient Decorative Orbs --}}
    <div
        class="aurora-orb pointer-events-none absolute top-24 -left-24 h-80 w-80 rounded-full bg-aurora-emerald/12 blur-3xl">
    </div>
    <div
        class="aurora-orb-slow pointer-events-none absolute top-64 -right-24 h-96 w-96 rounded-full bg-aurora-indigo/12 blur-3xl">
    </div>

    <article class="bh-article-container relative">

        {{-- ================================================================= --}}
        {{-- 1. FULL-WIDTH BREADCRUMB & READING METRICS                        --}}
        {{-- ================================================================= --}}
        <div class="bh-breadcrumb-row">
            <nav aria-label="Breadcrumb" class="bh-breadcrumb-pill">
                <a href="{{ route('home') }}" wire:navigate
                    class="inline-flex items-center gap-1.5 font-semibold text-obsidian transition hover:text-aurora-indigo">
                    <img src="{{ $bhLogoIcon }}" alt="BookingHai"
                        style="width: 15px; height: 15px; object-fit: contain;">
                    <span>Home</span>
                </a>
                <span class="text-obsidian/35">/</span>
                <a href="{{ route('blog.index') }}" wire:navigate
                    class="font-semibold text-aurora-indigo hover:underline">
                    Kolkata Journal
                </a>
                <span class="text-obsidian/35">/</span>
                <span class="font-bold text-obsidian">{{ \Illuminate\Support\Str::limit($cleanTitle, 52) }}</span>
            </nav>

            <div class="bh-brand-chip">
                <span class="bh-mini-icon-disc">
                    <img src="{{ $bhLogoIcon }}" alt="BookingHai" class="h-full w-full object-contain">
                </span>
                <span>{{ $post['published_date'] }} · {{ $post['reading_minutes'] }} min · 👁
                    {{ number_format((int) ($post['views_count'] ?? 0)) }}</span>
            </div>
        </div>

        {{-- ================================================================= --}}
        {{-- 2. FULL-WIDTH SPLIT EDITORIAL HERO: STORY COPY + HD COVER STAGE   --}}
        {{-- ================================================================= --}}
        <header class="glass-card hcn-conic-frame hcn-ultra-card overflow-hidden rounded-3xl p-6 shadow-xl sm:p-9">
            <div class="bh-hero-split relative z-10">
                {{-- Left: Category, Title, Excerpt, Author & Share/Appreciate --}}
                <div style="display: flex; flex-direction: column; justify-content: space-between; gap: 1.25rem;">
                    <div>
                        <div class="flex flex-wrap items-center justify-between gap-2.5">
                            <span
                                class="inline-flex items-center gap-1.5 rounded-full border border-aurora-indigo/25 bg-aurora-indigo/10 px-3.5 py-1 text-[10px] font-bold uppercase tracking-widest text-aurora-indigo">
                                <span>✦</span>
                                <span>{{ $cleanTerm($post['category_name'] ?? 'Kolkata Guide') }}</span>
                            </span>

                            <a href="{{ route('blog.index') }}" wire:navigate
                                class="text-xs font-bold text-obsidian/65 transition hover:text-aurora-indigo">
                                &larr; All Journal Stories
                            </a>
                        </div>

                        <h1 class="mt-4 font-serif text-3xl font-bold leading-tight text-obsidian sm:text-5xl">
                            {{ $cleanTitle }}
                        </h1>

                        <p class="mt-3.5 text-sm leading-relaxed text-charcoal/85 sm:text-base">
                            {{ $cleanTerm($post['excerpt'] ?? '') }}
                        </p>
                    </div>

                    <div class="flex flex-wrap items-center justify-between gap-4 border-t border-sandstone/75 pt-5">
                        <div class="flex items-center gap-3">
                            <span
                                class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-obsidian font-serif text-sm font-bold text-brass-light shadow-sm">
                                {{ mb_strtoupper(mb_substr($cleanAuthor ?: 'B', 0, 1)) }}
                            </span>
                            <div>
                                <div class="text-xs font-bold text-obsidian">By {{ $cleanAuthor }}</div>
                                <div class="text-[11px] text-charcoal/60">BookingHai Editorial Desk · Verified Kolkata
                                    Guide</div>
                            </div>
                        </div>

                        <div class="flex flex-wrap items-center gap-2.5">
                            <button type="button" @click="copyArticleUrl()"
                                class="inline-flex items-center gap-1.5 rounded-full border border-sandstone bg-white px-4 py-2 text-xs font-bold text-obsidian transition hover:border-aurora-indigo hover:text-aurora-indigo">
                                <span x-text="copiedLink ? '✓ Link Copied' : '🔗 Share'">🔗 Share</span>
                            </button>

                            <button type="button" wire:click="toggleLike"
                                class="inline-flex items-center gap-1.5 rounded-full px-5 py-2 text-xs font-bold shadow-sm transition duration-300 {{ $liked ? 'btn-aurora text-white scale-[1.03]' : 'border border-aurora-indigo/30 bg-white text-aurora-indigo hover:bg-aurora-indigo hover:text-white' }}">
                                <span>♥ {{ $liked ? 'Appreciated' : 'Appreciate Story' }}</span>
                                <span class="font-mono">({{ $post['likes_count'] }})</span>
                            </button>
                        </div>
                    </div>
                </div>

                {{-- Right: Featured Cover Image Stage with HD Lightbox Trigger --}}
                <div class="bh-cover-stage group shadow-lg" @click="openLightbox(0)"
                    title="Click to inspect full HD image">
                    <img src="{{ $coverImage }}" alt="{{ $cleanTerm($post['featured_image_alt'] ?? $cleanTitle) }}"
                        onerror="this.onerror=null;this.src='/images/hospitality/hero-sanctuary.svg';"
                        class="bh-cover-stage-img hcn-kenburns hcn-img-zoom">
                    <div
                        class="pointer-events-none absolute inset-0 bg-gradient-to-t from-midnight/85 via-transparent to-midnight/20">
                    </div>

                    <span class="bh-wordmark-badge pointer-events-none absolute top-4 left-4">
                        <img src="{{ $bhLogoFull }}" alt="BookingHai"
                            style="height: 18px; width: auto; object-fit: contain;">
                    </span>

                    <button type="button" @click.stop="openLightbox(0)"
                        class="absolute right-4 bottom-4 inline-flex items-center gap-1.5 rounded-full border border-white/30 bg-midnight/85 px-4 py-2 text-[11px] font-extrabold uppercase tracking-wider text-brass-light shadow-lg backdrop-blur-md transition hover:scale-105 hover:bg-white hover:text-obsidian">
                        <span>⛶ INSPECT HD</span>
                    </button>
                </div>
            </div>
        </header>

        {{-- ================================================================= --}}
        {{-- 3. FULL-WIDTH 2-COLUMN EDITORIAL BODY + STICKY BOOKINGHAI SIDEBAR --}}
        {{-- ================================================================= --}}
        <div class="bh-magazine-grid">

            {{-- LEFT MAIN EDITORIAL COLUMN --}}
            <div class="bh-main-col-stack">
                {{-- Rich Story Body Prose --}}
                <div
                    class="glass-card hcn-ultra-card hcn-article-prose bh-editorial-prose rounded-3xl p-7 text-[15px] leading-relaxed text-charcoal sm:p-10">
                    <div class="relative z-10">
                        {!! $cleanTerm($post['body_html'] ?? '') !!}
                    </div>
                </div>

                {{-- Supplementary Story Gallery --}}
                @if (!empty($galleryImages))
                    <div>
                        <div class="mb-3 flex items-center justify-between">
                            <span class="text-[11px] font-bold uppercase tracking-[0.22em] text-aurora-indigo">Story
                                Visual Gallery</span>
                            <span class="font-mono text-xs font-semibold text-obsidian/60">📷
                                {{ count($galleryImages) }} Perspectives</span>
                        </div>

                        <div class="grid gap-4 sm:grid-cols-3">
                            @foreach ($galleryImages as $gImg)
                                @php $modalIdx = array_search($gImg, $allLightboxPhotos, true); @endphp
                                <div class="glass-card hcn-ultra-card group cursor-zoom-in overflow-hidden rounded-2xl p-1.5"
                                    @click="openLightbox({{ $modalIdx !== false ? $modalIdx : 0 }})">
                                    <div class="relative overflow-hidden rounded-xl bg-obsidian" style="height: 168px;">
                                        <img src="{{ $gImg }}" alt="{{ $cleanTitle }}"
                                            onerror="this.onerror=null;this.src='/images/hospitality/kolkata-heritage-lounge.svg';"
                                            class="bh-cover-stage-img hcn-img-zoom">
                                        <span
                                            class="pointer-events-none absolute right-2.5 bottom-2.5 rounded-full bg-midnight/85 px-2.5 py-1 text-[10px] font-bold text-brass-light backdrop-blur-md">
                                            ⛶ HD
                                        </span>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif

                {{-- Topic Tags --}}
                @if (!empty($post['tags']))
                    <div class="flex flex-wrap items-center gap-2">
                        <span
                            class="mr-1 text-[11px] font-bold uppercase tracking-widest text-obsidian/50">Topics:</span>
                        @foreach ($post['tags'] as $tag)
                            <span
                                class="rounded-full border border-sandstone bg-white px-3.5 py-1.5 text-xs font-semibold text-obsidian/80 shadow-2xs">
                                #{{ $cleanTerm($tag) }}
                            </span>
                        @endforeach
                    </div>
                @endif

                {{-- Reader Comments Section --}}
                @if ($post['allow_comments'])
                    <section id="comments"
                        class="glass-card hcn-conic-frame hcn-ultra-card overflow-hidden rounded-3xl p-6 sm:p-9">
                        <div class="relative z-10" style="display: flex; flex-direction: column; gap: 1.5rem;">
                            <div
                                class="flex flex-wrap items-center justify-between gap-3 border-b border-sandstone/75 pb-4">
                                <div class="flex items-center gap-3">
                                    <span class="bh-mini-icon-disc" style="width: 28px; height: 28px;">
                                        <img src="{{ $bhLogoIcon }}" alt="BookingHai"
                                            class="h-full w-full object-contain">
                                    </span>
                                    <div>
                                        <p
                                            class="text-[10px] font-bold uppercase tracking-[0.22em] text-aurora-emerald">
                                            Guest &amp; Reader Community</p>
                                        <h2 class="font-serif text-2xl font-bold text-obsidian">
                                            Reader Conversations ({{ count($post['comments']) }})
                                        </h2>
                                    </div>
                                </div>
                                <span
                                    class="rounded-full border border-emerald-500/25 bg-emerald-500/10 px-3 py-1 text-[11px] font-bold text-emerald-800">
                                    ✓ Synced with BookingHai App
                                </span>
                            </div>

                            @if ($commentFeedback)
                                <div
                                    class="flex items-center gap-2.5 rounded-2xl border border-emerald-400/40 bg-emerald-50 px-4 py-3 text-xs font-bold text-emerald-900">
                                    <span
                                        class="flex h-5 w-5 shrink-0 items-center justify-center rounded-full bg-emerald-600 text-[10px] text-white">✓</span>
                                    <span>{{ $cleanTerm($commentFeedback) }}</span>
                                </div>
                            @endif

                            {{-- Existing Comments --}}
                            <div style="display: flex; flex-direction: column; gap: 1rem;">
                                @forelse ($post['comments'] as $c)
                                    <div class="rounded-2xl border border-sandstone/80 bg-white/90 p-5 shadow-2xs">
                                        <div class="flex flex-wrap items-center justify-between gap-2 text-xs">
                                            <div class="flex items-center gap-2.5">
                                                <span
                                                    class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-obsidian font-serif text-xs font-bold text-brass-light">
                                                    {{ mb_strtoupper(mb_substr($c['author_name'] ?? 'G', 0, 1)) }}
                                                </span>
                                                <div>
                                                    <strong
                                                        class="font-bold text-obsidian">{{ $c['author_name'] }}</strong>
                                                    <span
                                                        class="ml-2 text-amber-500">{{ str_repeat('★', (int) ($c['rating'] ?? 5)) }}</span>
                                                </div>
                                            </div>
                                            <span
                                                class="text-[11px] font-medium text-charcoal/55">{{ $c['created_human'] }}</span>
                                        </div>

                                        <p class="mt-3 text-xs leading-relaxed text-charcoal/85 sm:text-sm">
                                            {{ $cleanTerm($c['comment_body'] ?? '') }}
                                        </p>

                                        @if (!empty($c['admin_reply']))
                                            <div
                                                class="mt-3.5 flex items-start gap-2.5 rounded-xl border border-emerald-500/25 bg-emerald-500/[0.06] px-4 py-3 text-xs text-charcoal">
                                                <img src="{{ $bhLogoIcon }}" alt="BookingHai"
                                                    style="width: 16px; height: 16px; object-fit: contain;"
                                                    class="mt-0.5 shrink-0">
                                                <div>
                                                    <strong class="font-bold text-emerald-900">BookingHai Desk
                                                        Reply:</strong>
                                                    {{ $cleanTerm($c['admin_reply']) }}
                                                </div>
                                            </div>
                                        @endif
                                    </div>
                                @empty
                                    <div
                                        class="rounded-2xl border border-dashed border-sandstone bg-linen/60 p-6 text-center text-xs text-charcoal/70">
                                        Be the first BookingHai guest or reader to share your thoughts or Kolkata travel
                                        tips on this story.
                                    </div>
                                @endforelse
                            </div>

                            {{-- Leave Comment Form --}}
                            <form wire:submit="postComment" class="border-t border-sandstone/75 pt-6"
                                style="display: flex; flex-direction: column; gap: 1rem;">
                                <h3 class="font-serif text-xl font-bold text-obsidian">Share a Comment or Question</h3>

                                <div class="grid gap-3.5 sm:grid-cols-3">
                                    <div>
                                        <label
                                            class="block text-[11px] font-bold uppercase tracking-wider text-obsidian/70">Your
                                            Name *</label>
                                        <input type="text" wire:model="commentName"
                                            placeholder="e.g. Subhashis Roy"
                                            class="bh-comment-input mt-1.5 w-full px-3.5 py-2.5 text-xs font-medium">
                                        @error('commentName')
                                            <p class="mt-1 text-xs font-semibold text-rose-600">{{ $message }}</p>
                                        @enderror
                                    </div>

                                    <div>
                                        <label
                                            class="block text-[11px] font-bold uppercase tracking-wider text-obsidian/70">Email
                                            (Optional)</label>
                                        <input type="email" wire:model="commentEmail"
                                            placeholder="reader@example.com"
                                            class="bh-comment-input mt-1.5 w-full px-3.5 py-2.5 text-xs font-medium">
                                    </div>

                                    <div>
                                        <label
                                            class="block text-[11px] font-bold uppercase tracking-wider text-obsidian/70">Story
                                            Rating</label>
                                        <select wire:model="commentRating"
                                            class="bh-comment-input bh-comment-select mt-1.5 w-full px-3.5 py-2.5 text-xs font-bold">
                                            <option value="5">★★★★★ (5/5)</option>
                                            <option value="4">★★★★☆ (4/5)</option>
                                            <option value="3">★★★☆☆ (3/5)</option>
                                            <option value="2">★★☆☆☆ (2/5)</option>
                                            <option value="1">★☆☆☆☆ (1/5)</option>
                                        </select>
                                    </div>
                                </div>

                                <div>
                                    <label
                                        class="block text-[11px] font-bold uppercase tracking-wider text-obsidian/70">Your
                                        Comment *</label>
                                    <textarea wire:model="commentBody" rows="3"
                                        placeholder="Share your Kolkata stay experience, neighbourhood tip, or question..."
                                        class="bh-comment-input mt-1.5 w-full px-4 py-3 text-xs leading-relaxed sm:text-sm"></textarea>
                                    @error('commentBody')
                                        <p class="mt-1 text-xs font-semibold text-rose-600">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div class="flex justify-end">
                                    <button type="submit" data-magnetic
                                        class="btn-aurora bh-btn-shine rounded-full px-7 py-3 text-xs font-bold uppercase tracking-widest text-white shadow-lg">
                                        Publish Comment &rarr;
                                    </button>
                                </div>
                            </form>
                        </div>
                    </section>
                @endif
            </div>

            {{-- RIGHT STICKY MAGAZINE SIDEBAR (FILLS RIGHT COLUMN WITH USEFUL STAYS & ACTIONS) --}}
            <aside class="bh-side-col-stack bh-side-sticky">

                {{-- A. Direct BookingHai Reserve Box --}}
                <div
                    class="aurora-hero-mesh hcn-conic-frame hcn-ultra-card relative overflow-hidden rounded-3xl p-6 text-alabaster shadow-2xl">
                    <img src="/images/hospitality/concierge-welcome.svg" alt=""
                        class="hcn-kenburns pointer-events-none absolute inset-0 h-full w-full object-cover"
                        style="opacity: 0.16;">
                    <div
                        class="pointer-events-none absolute inset-0 bg-gradient-to-b from-midnight/90 via-midnight/90 to-midnight">
                    </div>

                    <div class="relative z-10">
                        <div class="flex items-center justify-between">
                            <span class="bh-wordmark-badge">
                                <img src="{{ $bhLogoFull }}" alt="BookingHai"
                                    style="height: 18px; width: auto; object-fit: contain;">
                            </span>
                            <span
                                class="rounded-full bg-emerald-500/20 px-2.5 py-0.5 font-mono text-[10px] font-bold text-emerald-300">
                                WELCOME10
                            </span>
                        </div>

                        <h3 class="mt-4 font-serif text-2xl font-bold text-white">
                            Stay Where This Story Unfolds
                        </h3>
                        <p class="mt-1.5 text-xs leading-relaxed text-alabaster/80">
                            Book suites or capsule pods directly on BookingHai with 10% instant direct savings,
                            30-minute lock protection, and SAC 996311 GST billing.
                        </p>

                        <div class="mt-5" style="display: flex; flex-direction: column; gap: 0.65rem;">
                            <a href="{{ route('book', ['coupon' => 'WELCOME10']) }}" wire:navigate
                                class="btn-aurora-gold bh-btn-shine block w-full rounded-full py-3 text-center text-xs font-bold uppercase tracking-widest shadow-lg">
                                Lock Stay with WELCOME10 &rarr;
                            </a>
                            <a href="{{ route('contact') }}" wire:navigate
                                class="block w-full rounded-full border border-white/25 bg-white/10 py-2.5 text-center text-xs font-bold uppercase tracking-wider text-white transition hover:bg-white/20">
                                Ask 24×7 Kolkata Desk
                            </a>
                        </div>
                    </div>
                </div>

                {{-- B. Curated Kolkata Properties Directory --}}
                @if ($sidebarProperties->isNotEmpty())
                    <div class="glass-card hcn-ultra-card rounded-3xl p-5">
                        <div class="relative z-10">
                            <div class="flex items-center justify-between border-b border-sandstone/75 pb-3">
                                <div>
                                    <p class="text-[10px] font-bold uppercase tracking-widest text-aurora-indigo">
                                        Explore Addresses</p>
                                    <h3 class="font-serif text-lg font-bold text-obsidian">BookingHai Kolkata
                                        Properties</h3>
                                </div>
                                <img src="{{ $bhLogoIcon }}" alt=""
                                    style="width: 20px; height: 20px; object-fit: contain;">
                            </div>

                            <div class="mt-4" style="display: flex; flex-direction: column; gap: 0.75rem;">
                                @foreach ($sidebarProperties as $sProp)
                                    @php
                                        $spImg =
                                            $sProp->hero_image ?:
                                            $sProp->gallery_json[0] ?? '/images/hospitality/mukundapur-suite.svg';
                                    @endphp
                                    <a href="{{ route('properties.show', $sProp->slug) }}" wire:navigate
                                        class="group flex items-center gap-3 rounded-2xl border border-sandstone/75 bg-white/90 p-2.5 transition hover:border-aurora-indigo/45">
                                        <img src="{{ $spImg }}" alt="{{ $cleanTerm($sProp->name) }}"
                                            onerror="this.onerror=null;this.src='/images/hospitality/mukundapur-suite.svg';"
                                            style="width: 58px; height: 46px; object-fit: cover;"
                                            class="shrink-0 rounded-xl border border-sandstone">
                                        <div class="min-w-0 flex-1">
                                            <div
                                                class="truncate font-serif text-sm font-bold text-obsidian group-hover:text-aurora-indigo">
                                                {{ $cleanTerm($sProp->name) }}
                                            </div>
                                            <div class="truncate text-[11px] text-charcoal/65">{{ $sProp->area }}
                                            </div>
                                        </div>
                                        <span class="text-xs font-bold text-aurora-indigo">&rarr;</span>
                                    </a>
                                @endforeach
                            </div>
                        </div>
                    </div>
                @endif

                {{-- C. Quick Community Actions --}}
                <div class="glass-card hcn-ultra-card rounded-3xl p-5">
                    <div class="relative z-10 flex items-center justify-between gap-3">
                        <div class="text-xs">
                            <div class="font-bold text-obsidian">Enjoyed this Kolkata guide?</div>
                            <div class="text-[11px] text-charcoal/65">Join the conversation below</div>
                        </div>
                        <a href="#comments"
                            class="rounded-full border border-sandstone bg-linen px-4 py-2 text-xs font-bold text-aurora-indigo transition hover:border-aurora-indigo hover:bg-white">
                            💬 {{ count($post['comments'] ?? []) }} Comments
                        </a>
                    </div>
                </div>

            </aside>
        </div>

    </article>

    {{-- ===================================================================== --}}
    {{-- FULLSCREEN MULTI-PHOTO HD POPUP LIGHTBOX MODAL                        --}}
    {{-- ===================================================================== --}}
    <div x-show="lightboxOpen" x-transition.opacity x-cloak style="display: none;" @click.self="closeLightbox()"
        class="bh-hd-modal-backdrop" role="dialog" aria-modal="true">

        <div class="bh-hd-modal-card" @click.stop>
            <div
                class="flex items-center justify-between border-b border-white/15 bg-[#0b1428] px-5 py-3.5 text-white">
                <div class="flex items-center gap-3">
                    <span class="flex h-8 w-8 items-center justify-center rounded-xl bg-white p-1 shadow-sm">
                        <img src="{{ $bhLogoIcon }}" alt="BookingHai" class="h-full w-full object-contain">
                    </span>
                    <div>
                        <p class="line-clamp-1 font-serif text-sm font-bold sm:text-base">{{ $cleanTitle }}</p>
                        <p class="font-mono text-[11px] text-brass-light"
                            x-text="'Story Gallery · Photo ' + (lightboxIdx + 1) + ' of ' + lightboxPhotos.length"></p>
                    </div>
                </div>

                <button type="button" @click="closeLightbox()" aria-label="Close HD Gallery"
                    class="flex h-9 w-9 items-center justify-center rounded-full border border-white/25 bg-white/10 text-sm font-bold text-white transition hover:border-rose-500 hover:bg-rose-600">
                    ✕
                </button>
            </div>

            <div class="bh-hd-viewport">
                <template x-if="lightboxPhotos.length > 1">
                    <button type="button" @click="prevLightbox()" style="left: 1rem;" class="bh-hd-nav-btn"
                        aria-label="Previous image">
                        &larr;
                    </button>
                </template>

                <img :src="lightboxPhotos[lightboxIdx]" alt="{{ $cleanTitle }}"
                    onerror="this.onerror=null;this.src='/images/hospitality/hero-sanctuary.svg';"
                    class="bh-hd-full-img">

                <template x-if="lightboxPhotos.length > 1">
                    <button type="button" @click="nextLightbox()" style="right: 1rem;" class="bh-hd-nav-btn"
                        aria-label="Next image">
                        &rarr;
                    </button>
                </template>
            </div>
        </div>
    </div>
</div>
