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

    $postVisualFallbacks = [
        '/images/hospitality/kolkata-heritage-lounge.svg',
        '/images/hospitality/hero-sanctuary.svg',
        '/images/hospitality/mukundapur-suite.svg',
        '/images/hospitality/culinary-thali-art.svg',
        '/images/hospitality/rooftop-infinity-pool.svg',
    ];
@endphp

<div class="bh-journal-root relative overflow-x-clip" x-data
    @mousemove.window="
        const target = $event.target.closest('.hcn-ultra-card');
        if (target) {
            const rect = target.getBoundingClientRect();
            target.style.setProperty('--mx', ($event.clientX - rect.left) + 'px');
            target.style.setProperty('--my', ($event.clientY - rect.top) + 'px');
        }
     ">

    {{-- BookingHai Livewire Filter, Search & Route Navigation Loader --}}
    @include('partials.bookinghai-loader', [
        'enableInitialPreloader' => false,
        'preloaderSubtitle' => 'Filtering BookingHai Kolkata Journal & Guides',
    ])

    {{-- EXPLICIT COMPILED-SAFE TOP CLEARANCE, SPACING, CONIC BORDERS & MOTION ENGINE --}}
    <style>
        @keyframes bhJrnlKenBurns {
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

        @keyframes bhJrnlSheen {
            0% {
                transform: translateX(-140%) skewX(-18deg);
            }

            100% {
                transform: translateX(240%) skewX(-18deg);
            }
        }

        @keyframes bhJrnlGradientShift {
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

        @keyframes bhJrnlBtnBeam {
            0% {
                transform: translateX(-160%) skewX(-22deg);
            }

            45%,
            100% {
                transform: translateX(260%) skewX(-22deg);
            }
        }

        @keyframes bhJrnlFloat {

            0%,
            100% {
                transform: translateY(0px);
            }

            50% {
                transform: translateY(-5px);
            }
        }

        /* Explicit Clearance Below Fixed Announcement Bar + Sticky Header (Fixes Touching Top Edge) */
        .bh-journal-root {
            padding-top: 9rem !important;
            padding-bottom: 5.5rem !important;
        }

        @media (max-width: 640px) {
            .bh-journal-root {
                padding-top: 8rem !important;
            }
        }

        .bh-journal-stack {
            display: flex;
            flex-direction: column;
            gap: 2.75rem !important;
        }

        .bh-breadcrumb-row {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 0.75rem;
            margin-bottom: -1.1rem !important;
        }

        .bh-breadcrumb-pill {
            display: inline-flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 0.55rem;
            padding: 0.5rem 1.1rem !important;
            border-radius: 9999px;
            background: rgba(255, 255, 255, 0.96) !important;
            border: 1px solid rgba(15, 23, 42, 0.1) !important;
            box-shadow: 0 6px 18px rgba(10, 18, 36, 0.06);
            font-size: 0.75rem;
            line-height: 1.15rem;
            color: rgba(11, 18, 32, 0.72);
        }

        .hcn-kenburns {
            animation: bhJrnlKenBurns 22s ease-in-out infinite;
            will-change: transform;
        }

        .hcn-levitate {
            animation: bhJrnlFloat 5.8s ease-in-out infinite;
        }

        .hcn-levitate-delayed {
            animation: bhJrnlFloat 7.2s ease-in-out 1.5s infinite;
        }

        .bh-text-shimmer {
            background: linear-gradient(110deg, #ff9900 0%, #e2c777 28%, #10b981 58%, #38bdf8 82%, #ff9900 100%);
            background-size: 240% auto;
            -webkit-background-clip: text;
            background-clip: text;
            -webkit-text-fill-color: transparent;
            animation: bhJrnlGradientShift 6.5s linear infinite;
        }

        .hcn-ultra-card {
            position: relative;
            transition:
                transform 0.45s cubic-bezier(0.22, 1, 0.36, 1),
                box-shadow 0.45s cubic-bezier(0.22, 1, 0.36, 1),
                border-color 0.35s ease;
        }

        .hcn-ultra-card:hover {
            transform: translateY(-5px);
            box-shadow:
                0 26px 54px -14px rgba(10, 18, 36, 0.20),
                0 0 28px -8px rgba(0, 82, 204, 0.15),
                0 0 18px -10px rgba(255, 153, 0, 0.18);
        }

        .hcn-ultra-card::before {
            content: "";
            position: absolute;
            inset: 0;
            border-radius: inherit;
            background: radial-gradient(360px circle at var(--mx, 50%) var(--my, 0%),
                    rgba(255, 153, 0, 0.10),
                    rgba(0, 82, 204, 0.05) 45%,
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
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.22), transparent);
            transform: translateX(-160%) skewX(-18deg);
            pointer-events: none;
            z-index: 2;
        }

        .hcn-ultra-card:hover::after {
            animation: bhJrnlSheen 1.1s cubic-bezier(0.22, 1, 0.36, 1);
        }

        .hcn-img-zoom {
            transition: transform 0.75s cubic-bezier(0.16, 1, 0.3, 1);
        }

        .group:hover .hcn-img-zoom {
            transform: scale(1.07);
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
            animation: bhJrnlGradientShift 7s ease infinite;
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
            box-shadow: 0 14px 28px -6px rgba(255, 153, 0, 0.36);
        }

        .bh-btn-shine::after {
            content: "";
            position: absolute;
            inset: 0;
            width: 45%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.44), transparent);
            transform: translateX(-160%) skewX(-22deg);
            animation: bhJrnlBtnBeam 3.8s cubic-bezier(0.22, 1, 0.36, 1) infinite;
            pointer-events: none;
        }

        .bh-brand-chip {
            display: inline-flex;
            align-items: center;
            gap: 0.45rem;
            padding: 0.3rem 0.85rem 0.3rem 0.35rem;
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

        .bh-brand-chip-dark {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.28rem 0.85rem 0.28rem 0.32rem;
            border-radius: 9999px;
            background: rgba(255, 255, 255, 0.12);
            border: 1px solid rgba(255, 255, 255, 0.24);
            backdrop-filter: blur(14px);
            font-size: 10px;
            font-weight: 800;
            letter-spacing: 0.18em;
            text-transform: uppercase;
            color: #f8fafc;
        }

        .bh-mini-icon-disc {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 1.4rem;
            height: 1.4rem;
            border-radius: 9999px;
            background: #ffffff;
            padding: 2px;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.18);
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

        /* High-Contrast Journal Search Box */
        .bh-journal-search {
            background-color: #091122 !important;
            border: 1px solid rgba(255, 255, 255, 0.25) !important;
            border-radius: 9999px;
            color: #ffffff !important;
            padding: 0.65rem 1.1rem 0.65rem 2.45rem !important;
            font-size: 0.75rem;
            transition: border-color 0.25s ease, box-shadow 0.25s ease;
        }

        .bh-journal-search::placeholder {
            color: rgba(241, 245, 249, 0.68) !important;
        }

        .bh-journal-search:focus {
            border-color: #ff9900 !important;
            outline: none !important;
            box-shadow: 0 0 0 3px rgba(255, 153, 0, 0.2) !important;
        }

        .bh-post-media {
            position: relative;
            display: block;
            width: 100%;
            height: 224px !important;
            overflow: hidden;
            background-color: #0b1220;
        }

        .bh-post-media-img {
            position: absolute;
            inset: 0;
            width: 100% !important;
            height: 100% !important;
            object-fit: cover !important;
            display: block;
        }
    </style>

    {{-- Ambient Decorative Background Orbs --}}
    <div
        class="aurora-orb pointer-events-none absolute top-24 -left-24 h-80 w-80 rounded-full bg-aurora-emerald/15 blur-3xl">
    </div>
    <div
        class="aurora-orb-slow pointer-events-none absolute top-64 -right-24 h-96 w-96 rounded-full bg-aurora-indigo/15 blur-3xl">
    </div>

    <div class="bh-journal-stack relative mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">

        {{-- ================================================================= --}}
        {{-- 1. BREADCRUMB BAR & BOOKINGHAI EDITORIAL CHIP                     --}}
        {{-- ================================================================= --}}
        <div class="bh-breadcrumb-row">
            <nav aria-label="Breadcrumb" class="bh-breadcrumb-pill">
                <a href="{{ route('home') }}" wire:navigate
                    class="inline-flex items-center gap-1.5 font-semibold text-obsidian transition hover:text-aurora-indigo">
                    <img src="{{ $bhLogoIcon }}" alt="BookingHai"
                        style="width: 16px; height: 16px; object-fit: contain;">
                    <span>Home</span>
                </a>
                <span class="text-obsidian/35">/</span>
                <span class="font-bold text-aurora-indigo">BookingHai Editorial Journal</span>
            </nav>

            <div class="bh-brand-chip">
                <span class="bh-mini-icon-disc">
                    <img src="{{ $bhLogoIcon }}" alt="BookingHai" class="h-full w-full object-contain">
                </span>
                <span>{{ count($posts) }} Published Kolkata Guides</span>
            </div>
        </div>

        {{-- ================================================================= --}}
        {{-- 2. AURORA EDITORIAL HERO BANNER WITH BOOKINGHAI SEAL & MINI CARDS --}}
        {{-- ================================================================= --}}
        <div
            class="aurora-hero-mesh hcn-conic-frame hcn-ultra-card relative overflow-hidden rounded-3xl p-7 text-alabaster shadow-2xl sm:p-11">
            <img src="/images/hospitality/kolkata-heritage-lounge.svg" alt=""
                class="hcn-kenburns pointer-events-none absolute inset-0 h-full w-full object-cover"
                style="opacity: 0.15;">
            <div
                class="pointer-events-none absolute inset-0 bg-gradient-to-br from-midnight/95 via-indigo-950/90 to-emerald-deep/85">
            </div>
            <div
                class="aurora-orb pointer-events-none absolute -top-20 -right-12 h-72 w-72 rounded-full bg-brass/25 blur-3xl">
            </div>

            <div class="relative z-10 grid items-center gap-8 lg:grid-cols-12">
                <div class="lg:col-span-8">
                    <div class="bh-brand-chip-dark">
                        <span class="bh-mini-icon-disc">
                            <img src="{{ $bhLogoIcon }}" alt="BookingHai" class="h-full w-full object-contain">
                        </span>
                        <span class="text-brass-light">BookingHai Editorial Journal &amp; City Guides</span>
                    </div>

                    <h1 class="mt-3.5 max-w-3xl font-serif text-3xl font-bold leading-tight text-white sm:text-5xl">
                        Stories from <span class="bh-text-shimmer">Mukundapur, Ballygunge &amp; Salt Lake Sector
                            V</span>
                    </h1>

                    <p class="mt-3 max-w-2xl text-sm leading-relaxed text-alabaster/85 sm:text-base">
                        Explore Kolkata’s culinary heritage, healthcare stay tips, remote-work capsule hubs, and
                        verified BookingHai resident conversations.
                    </p>
                </div>

                {{-- Dual Floating Neighbourhood Preview Cards --}}
                <div class="hidden grid-cols-2 gap-3 lg:col-span-4 lg:grid">
                    <div class="hcn-levitate group relative overflow-hidden rounded-2xl border border-white/25 bg-obsidian shadow-xl"
                        style="height: 128px;">
                        <img src="/images/hospitality/culinary-thali-art.svg" alt="Bengal Culinary Stories"
                            class="bh-post-media-img hcn-kenburns hcn-img-zoom">
                        <div class="absolute inset-0 bg-gradient-to-t from-midnight/95 via-midnight/25 to-transparent">
                        </div>
                        <span
                            class="absolute top-2.5 right-2.5 flex h-6 w-6 items-center justify-center rounded-full bg-white p-0.5 shadow-sm">
                            <img src="{{ $bhLogoIcon }}" alt="" class="h-full w-full object-contain">
                        </span>
                        <span
                            class="absolute bottom-2.5 left-3 right-3 text-[10px] font-bold uppercase tracking-wider text-brass-light">
                            Culinary &amp; Culture
                        </span>
                    </div>

                    <div class="hcn-levitate-delayed group relative overflow-hidden rounded-2xl border border-white/25 bg-obsidian shadow-xl"
                        style="height: 128px;">
                        <img src="/images/hospitality/mukundapur-suite.svg" alt="Medical & Tech Guides"
                            class="bh-post-media-img hcn-kenburns hcn-img-zoom">
                        <div class="absolute inset-0 bg-gradient-to-t from-midnight/95 via-midnight/25 to-transparent">
                        </div>
                        <span
                            class="absolute bottom-2.5 left-3 right-3 text-[10px] font-bold uppercase tracking-wider text-emerald-300">
                            Corridor Stay Tips
                        </span>
                    </div>
                </div>
            </div>

            {{-- Category Filter Pills + High-Contrast Live Search --}}
            <div
                class="relative z-10 mt-7 flex flex-wrap items-center justify-between gap-4 border-t border-white/15 pt-5">
                <div class="flex flex-wrap gap-2">
                    <button type="button" wire:click="selectCategory('')"
                        class="rounded-full px-4 py-2 text-xs font-bold uppercase tracking-wider transition duration-300 {{ $category === '' ? 'btn-aurora-gold bh-btn-shine shadow-lg scale-[1.03]' : 'border border-white/20 bg-white/10 text-white hover:bg-white/20' }}">
                        All Stories
                    </button>
                    @foreach ($categories as $cat)
                        <button type="button" wire:click="selectCategory('{{ $cat->slug }}')"
                            class="rounded-full px-4 py-2 text-xs font-semibold transition duration-300 {{ $category === $cat->slug ? 'btn-aurora-gold bh-btn-shine font-bold shadow-lg scale-[1.03]' : 'border border-white/20 bg-white/10 text-white hover:bg-white/20' }}">
                            {{ $cleanTerm($cat->name) }}
                        </button>
                    @endforeach
                </div>

                <div class="relative w-full sm:w-72">
                    <span class="pointer-events-none absolute inset-y-0 left-3.5 flex items-center text-brass-light">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M21 21l-4.35-4.35m1.85-5.15a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                    </span>
                    <input type="search" wire:model.live.debounce.300ms="search" placeholder="Search Kolkata guides..."
                        class="bh-journal-search w-full">
                </div>
            </div>
        </div>

        {{-- ================================================================= --}}
        {{-- 3. EDITORIAL STORIES GRID                                         --}}
        {{-- ================================================================= --}}
        <div class="grid gap-7 md:grid-cols-2 lg:grid-cols-3">
            @forelse ($posts as $pIdx => $post)
                @php
                    $fallbackImg = $postVisualFallbacks[$pIdx % count($postVisualFallbacks)];
                    $postImg = $post['thumbnail_image'] ?? $post['featured_image'] ?: $fallbackImg;
                    $cleanTitle = $cleanTerm($post['title'] ?? '');
                    $cleanExcerpt = $cleanTerm($post['excerpt'] ?? '');
                    $cleanAuthor = $cleanTerm($post['author_name'] ?? 'BookingHai Editorial Desk');
                @endphp
                <article class="glass-card hcn-ultra-card group flex flex-col overflow-hidden rounded-3xl">
                    <a href="{{ route('blog.show', $post['slug']) }}" wire:navigate class="bh-post-media">
                        <img src="{{ $postImg }}"
                            alt="{{ $cleanTerm($post['featured_image_alt'] ?? $cleanTitle) }}"
                            onerror="this.onerror=null;this.src='{{ $fallbackImg }}';"
                            class="bh-post-media-img hcn-img-zoom">
                        <div
                            class="pointer-events-none absolute inset-0 bg-gradient-to-t from-midnight/90 via-midnight/20 to-transparent">
                        </div>

                        <span
                            class="absolute top-3.5 left-3.5 rounded-full border border-white/20 bg-midnight/85 px-3 py-1 text-[10px] font-bold uppercase tracking-wider text-brass-light backdrop-blur-md">
                            {{ $cleanTerm($post['category_name'] ?? 'Journal') }}
                        </span>

                        <span
                            class="absolute top-3.5 right-3.5 flex h-8 w-8 items-center justify-center rounded-xl bg-white p-1 shadow-md transition duration-300 group-hover:scale-110">
                            <img src="{{ $bhLogoIcon }}" alt="BookingHai" class="h-full w-full object-contain">
                        </span>
                    </a>

                    <div class="relative z-10 flex flex-1 flex-col justify-between p-6">
                        <div>
                            <div class="flex items-center justify-between text-[11px] font-medium text-charcoal/60">
                                <span>{{ $post['published_date'] ?? '' }} &middot; {{ $post['reading_minutes'] ?? 4 }}
                                    min read</span>
                                <span
                                    class="rounded-full bg-linen px-2.5 py-0.5 font-mono text-[10px] font-bold text-obsidian/70">
                                    💬 {{ $post['comments_count'] ?? 0 }} &middot; ♥ {{ $post['likes_count'] ?? 0 }}
                                </span>
                            </div>

                            <h2
                                class="mt-2.5 font-serif text-xl font-bold leading-snug text-obsidian transition group-hover:text-aurora-indigo">
                                <a href="{{ route('blog.show', $post['slug']) }}" wire:navigate>
                                    {{ $cleanTitle }}
                                </a>
                            </h2>

                            <p class="mt-2 line-clamp-3 text-xs leading-relaxed text-charcoal/80">
                                {{ $cleanExcerpt }}
                            </p>
                        </div>

                        <div class="mt-5 flex items-center justify-between border-t border-sandstone/70 pt-4 text-xs">
                            <div class="flex items-center gap-2">
                                <span
                                    class="flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-obsidian font-serif text-[11px] font-bold text-brass-light">
                                    {{ mb_strtoupper(mb_substr($cleanAuthor ?: 'B', 0, 1)) }}
                                </span>
                                <span
                                    class="truncate text-[11px] font-semibold text-obsidian/80">{{ $cleanAuthor }}</span>
                            </div>

                            <a href="{{ route('blog.show', $post['slug']) }}" wire:navigate
                                class="inline-flex items-center gap-1 font-bold text-aurora-indigo transition group-hover:translate-x-1 hover:underline">
                                <span>Read Story</span>
                                <span>&rarr;</span>
                            </a>
                        </div>
                    </div>
                </article>
            @empty
                <div class="glass-card hcn-conic-frame hcn-ultra-card col-span-full rounded-3xl p-12 text-center">
                    <div class="relative z-10 mx-auto max-w-md">
                        <div
                            class="mx-auto mb-4 flex h-14 w-14 items-center justify-center rounded-2xl border border-sandstone bg-white p-2.5 shadow-md">
                            <img src="{{ $bhLogoIcon }}" alt="BookingHai" class="h-full w-full object-contain">
                        </div>
                        <h3 class="font-serif text-2xl font-bold text-obsidian">No Journal Stories Match Your Filter
                        </h3>
                        <p class="mt-1.5 text-xs text-charcoal/70 sm:text-sm">
                            Try clearing your search keyword or switching back to All Stories to browse our Kolkata
                            neighbourhood guides.
                        </p>
                        <button type="button" wire:click="selectCategory(''); $set('search', '')"
                            class="btn-aurora bh-btn-shine mt-5 inline-flex rounded-full px-6 py-2.5 text-xs font-bold uppercase tracking-widest text-white shadow-md">
                            Show All Stories &rarr;
                        </button>
                    </div>
                </div>
            @endforelse
        </div>

        {{-- ================================================================= --}}
        {{-- 4. BOTTOM BOOKINGHAI CONCIERGE & STAY CTA BANNER                  --}}
        {{-- ================================================================= --}}
        <div
            class="aurora-hero-mesh hcn-conic-frame hcn-ultra-card relative overflow-hidden rounded-3xl p-8 text-alabaster shadow-2xl sm:p-10">
            <img src="/images/hospitality/concierge-welcome.svg" alt=""
                class="hcn-kenburns pointer-events-none absolute inset-0 h-full w-full object-cover"
                style="opacity: 0.15;">
            <div
                class="pointer-events-none absolute inset-0 bg-gradient-to-r from-midnight via-midnight/90 to-midnight/75">
            </div>

            <div class="relative z-10 flex flex-col items-start justify-between gap-6 lg:flex-row lg:items-center">
                <div class="max-w-xl">
                    <div class="inline-flex items-center gap-3" style="margin-bottom: 0.75rem;">
                        <span class="bh-wordmark-badge">
                            <img src="{{ $bhLogoFull }}" alt="BookingHai"
                                style="height: 20px; width: auto; object-fit: contain;">
                        </span>
                        <span class="text-[11px] font-bold uppercase tracking-[0.22em] text-brass-light">Stay Where the
                            Stories Unfold</span>
                    </div>
                    <h3 class="font-serif text-2xl font-bold text-white sm:text-3xl">
                        Planning a Visit to Mukundapur, Salt Lake or Ballygunge?
                    </h3>
                    <p class="mt-1.5 text-sm text-alabaster/80">
                        Reserve direct on BookingHai with instant 30-minute room &amp; pod holds and automated SAC
                        996311 GST invoices.
                    </p>
                </div>

                <div class="flex flex-wrap gap-3">
                    <a href="{{ route('book') }}" wire:navigate data-magnetic
                        class="btn-aurora-gold bh-btn-shine rounded-full px-7 py-3.5 text-xs font-bold uppercase tracking-widest shadow-xl">
                        Book Direct Now &rarr;
                    </a>
                    <a href="{{ route('properties.index') }}" wire:navigate
                        class="rounded-full border border-white/25 bg-white/10 px-6 py-3.5 text-xs font-bold uppercase tracking-widest text-white transition hover:bg-white/20">
                        Explore Properties
                    </a>
                </div>
            </div>
        </div>

    </div>
</div>
