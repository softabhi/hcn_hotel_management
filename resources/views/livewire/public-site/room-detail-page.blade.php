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

    $roomGallery = array_values(array_filter($roomType->allGalleryImages()));
    if (empty($roomGallery)) {
        $roomGallery = [
            $property->hero_image ?: '/images/hospitality/mukundapur-suite.svg',
            '/images/hospitality/kolkata-heritage-lounge.svg',
            '/images/hospitality/rooftop-infinity-pool.svg',
        ];
    }
    $currentHeroPhoto = $activePhoto ?: $roomGallery[0] ?? '/images/hospitality/mukundapur-suite.svg';
    $currentHeroIdx = array_search($currentHeroPhoto, $roomGallery, true);
    if ($currentHeroIdx === false) {
        $currentHeroIdx = 0;
    }

    $whatsappDirectUrl = method_exists($property, 'whatsappClickToChatUrl')
        ? $property->whatsappClickToChatUrl(
            "Hello BookingHai Desk, I would like to enquire about {$roomType->name} at {$property->name} ({$checkIn} to {$checkOut}).",
        )
        : null;
@endphp

<div class="relative overflow-x-clip" style="padding-top: 8.85rem; padding-bottom: 6rem;" x-data="{
    lightboxOpen: false,
    lightboxPhotos: @js($roomGallery),
    lightboxIdx: {{ (int) $currentHeroIdx }},
    lightboxTitle: @js($cleanTerm($roomType->name)),
    openLightbox(photos, idx = 0, title = '') {
        if (Array.isArray(photos) && photos.length) {
            this.lightboxPhotos = photos;
        }
        this.lightboxIdx = idx || 0;
        if (title) this.lightboxTitle = title;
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

    {{-- BookingHai Livewire Action & Navigation Loader --}}
    @include('partials.bookinghai-loader', [
        'enableInitialPreloader' => false,
        'preloaderSubtitle' => 'Updating Live Room Quote & Inventory',
    ])

    {{-- COMPILED-SAFE LUXURY SPACING, BREADCRUMB CLEARANCE, SPEC TILES & HD LIGHTBOX --}}
    <style>
        @keyframes bhRoomKenBurns {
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

        @keyframes bhRoomSheen {
            0% {
                transform: translateX(-140%) skewX(-18deg);
            }

            100% {
                transform: translateX(240%) skewX(-18deg);
            }
        }

        @keyframes bhRoomGradientFlow {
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

        @keyframes bhRoomBtnBeam {
            0% {
                transform: translateX(-160%) skewX(-22deg);
            }

            45%,
            100% {
                transform: translateX(260%) skewX(-22deg);
            }
        }

        @keyframes bhRoomFloat {

            0%,
            100% {
                transform: translateY(0px);
            }

            50% {
                transform: translateY(-5px);
            }
        }

        .hcn-kenburns {
            animation: bhRoomKenBurns 22s ease-in-out infinite;
            will-change: transform;
        }

        .hcn-levitate {
            animation: bhRoomFloat 5.8s ease-in-out infinite;
        }

        /* Explicit Breadcrumb Bar & Row Clearance */
        .bh-breadcrumb-row {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 0.85rem;
            margin-bottom: 1.85rem !important;
        }

        .bh-breadcrumb-pill {
            display: inline-flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 0.55rem;
            padding: 0.55rem 1.15rem !important;
            border-radius: 9999px;
            background: rgba(255, 255, 255, 0.96) !important;
            border: 1px solid rgba(15, 23, 42, 0.1) !important;
            box-shadow: 0 6px 18px rgba(10, 18, 36, 0.06);
            font-size: 0.75rem;
            line-height: 1.15rem;
            color: rgba(11, 18, 32, 0.72);
        }

        /* Explicit Vertical Stack Spacing */
        .bh-room-stack {
            display: flex;
            flex-direction: column;
            gap: 2.25rem !important;
        }

        .bh-gallery-stack {
            display: flex;
            flex-direction: column;
            gap: 1rem !important;
        }

        .hcn-ultra-card {
            position: relative;
            transition:
                transform 0.45s cubic-bezier(0.22, 1, 0.36, 1),
                box-shadow 0.45s cubic-bezier(0.22, 1, 0.36, 1),
                border-color 0.35s ease;
        }

        .hcn-ultra-card:hover {
            transform: translateY(-4px);
            box-shadow:
                0 24px 52px -14px rgba(10, 18, 36, 0.18),
                0 0 28px -8px rgba(0, 82, 204, 0.14),
                0 0 18px -10px rgba(255, 153, 0, 0.18);
        }

        .hcn-ultra-card::before {
            content: "";
            position: absolute;
            inset: 0;
            border-radius: inherit;
            background: radial-gradient(340px circle at var(--mx, 50%) var(--my, 0%),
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
            animation: bhRoomSheen 1.1s cubic-bezier(0.22, 1, 0.36, 1);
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
            animation: bhRoomGradientFlow 7s ease infinite;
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
            transform: translateY(-2px) scale(1.015);
            box-shadow: 0 16px 32px -8px rgba(0, 82, 204, 0.38);
        }

        .bh-btn-shine::after {
            content: "";
            position: absolute;
            inset: 0;
            width: 45%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.42), transparent);
            transform: translateX(-160%) skewX(-22deg);
            animation: bhRoomBtnBeam 3.8s cubic-bezier(0.22, 1, 0.36, 1) infinite;
            pointer-events: none;
        }

        .bh-brand-chip {
            display: inline-flex;
            align-items: center;
            gap: 0.45rem;
            padding: 0.32rem 0.85rem 0.32rem 0.35rem;
            border-radius: 9999px;
            background: rgba(255, 255, 255, 0.96);
            border: 1px solid rgba(15, 23, 42, 0.1);
            box-shadow: 0 6px 18px rgba(10, 18, 36, 0.06);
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

        /* Crisp High-Contrast Architectural Spec Tiles */
        .bh-spec-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 0.85rem;
            margin-top: 1.5rem;
        }

        @media (min-width: 640px) {
            .bh-spec-grid {
                grid-template-columns: repeat(4, minmax(0, 1fr));
            }
        }

        .bh-spec-tile {
            position: relative;
            overflow: hidden;
            border-radius: 1rem;
            background: linear-gradient(145deg, #ffffff 0%, #f8f5ef 100%) !important;
            border: 1px solid rgba(15, 23, 42, 0.1) !important;
            padding: 1rem !important;
            box-shadow: 0 4px 12px rgba(10, 18, 36, 0.04);
            transition: transform 0.28s ease, border-color 0.28s ease;
        }

        .bh-spec-tile:hover {
            transform: translateY(-2px);
            border-color: rgba(0, 82, 204, 0.35) !important;
        }

        .bh-spec-watermark {
            position: absolute;
            inset: 0;
            width: 100% !important;
            height: 100% !important;
            object-fit: cover !important;
            opacity: 0.055 !important;
            pointer-events: none;
        }

        /* Explicit Section Banner Header With Proper Left/Right Padding */
        .bh-banner-header {
            position: relative;
            height: 118px !important;
            width: 100%;
            overflow: hidden;
            background-color: #0b1220;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 1.25rem 1.75rem !important;
        }

        .bh-banner-bg-img {
            position: absolute;
            inset: 0;
            width: 100% !important;
            height: 100% !important;
            object-fit: cover !important;
            opacity: 0.45 !important;
            pointer-events: none;
        }

        /* Explicit Hero Stage Overlay Bar */
        .bh-stage-bottom-bar {
            position: absolute;
            left: 1.25rem;
            right: 1.25rem;
            bottom: 1.15rem;
            z-index: 10;
            display: flex;
            flex-wrap: wrap;
            align-items: flex-end;
            justify-content: space-between;
            gap: 0.75rem;
            color: #ffffff;
        }

        .bh-quote-input {
            background-color: #ffffff;
            border: 1px solid rgba(15, 23, 42, 0.14);
            border-radius: 0.85rem;
            transition: border-color 0.25s ease, box-shadow 0.25s ease;
        }

        .bh-quote-input:focus {
            border-color: #0052cc;
            outline: none;
            box-shadow: 0 0 0 3px rgba(0, 82, 204, 0.14);
        }

        /* Fullscreen Multi-Photo HD Lightbox Modal */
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
            max-width: 1120px;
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
            min-height: 340px;
            max-height: 740px;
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
        class="aurora-orb pointer-events-none absolute top-16 -left-28 h-80 w-80 rounded-full bg-aurora-emerald/15 blur-3xl">
    </div>
    <div
        class="aurora-orb-slow pointer-events-none absolute top-40 -right-28 h-96 w-96 rounded-full bg-aurora-indigo/15 blur-3xl">
    </div>

    <div class="relative mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">

        {{-- ================================================================= --}}
        {{-- 1. LUXURY GLASS BREADCRUMB & BOOKINGHAI DIRECT BADGE              --}}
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
                <a href="{{ route('properties.index') }}" wire:navigate
                    class="font-medium transition hover:text-aurora-indigo">Properties</a>
                <span class="text-obsidian/35">/</span>
                <a href="{{ route('properties.show', $property->slug) }}" wire:navigate
                    class="font-medium transition hover:text-aurora-indigo">
                    {{ $cleanTerm($property->name) }}
                </a>
                <span class="text-obsidian/35">/</span>
                <span class="font-bold text-aurora-indigo">{{ $cleanTerm($roomType->name) }}</span>
            </nav>

            <div class="bh-brand-chip">
                <span class="bh-mini-icon-disc">
                    <img src="{{ $bhLogoIcon }}" alt="BookingHai" class="h-full w-full object-contain">
                </span>
                <span>BookingHai Direct Inventory · Zero Markup</span>
            </div>
        </div>

        <div class="grid gap-10 lg:grid-cols-12">
            {{-- ============================================================= --}}
            {{-- LEFT COLUMN (7 COLS): EXPLICIT SPACED STACK (.bh-room-stack)  --}}
            {{-- ============================================================= --}}
            <div class="bh-room-stack lg:col-span-7">

                {{-- A. HERO ARCHITECTURAL STAGE & THUMBNAIL LENS SWITCHER --}}
                <div class="bh-gallery-stack">
                    <div
                        class="glass-card hcn-conic-frame hcn-ultra-card group relative overflow-hidden rounded-3xl bg-obsidian p-2 shadow-2xl">
                        <div class="relative aspect-[16/10] cursor-zoom-in overflow-hidden rounded-2xl bg-obsidian"
                            @click="openLightbox(@js($roomGallery), {{ (int) $currentHeroIdx }}, @js($cleanTerm($roomType->name)))">
                            <img src="{{ $currentHeroPhoto }}" alt="{{ $cleanTerm($roomType->name) }}"
                                onerror="this.onerror=null;this.src='/images/hospitality/mukundapur-suite.svg';"
                                class="hcn-kenburns hcn-img-zoom h-full w-full object-cover">
                            <div
                                class="pointer-events-none absolute inset-0 bg-gradient-to-t from-midnight/95 via-midnight/20 to-transparent">
                            </div>

                            {{-- Top-Left Live Telemetry Pill --}}
                            <div
                                class="hcn-levitate pointer-events-none absolute top-4 left-4 inline-flex items-center gap-2 rounded-full border border-emerald-400/35 bg-midnight/85 py-1 pr-3.5 pl-1.5 text-[10px] font-bold uppercase tracking-wider text-emerald-300 backdrop-blur-md">
                                <span class="bh-mini-icon-disc" style="width: 18px; height: 18px;">
                                    <img src="{{ $bhLogoIcon }}" alt="" class="h-full w-full object-contain">
                                </span>
                                <span>{{ $roomType->isBedInventory() ? 'Capsule Pod / Bed Inventory' : 'Whole Private Suite Inventory' }}</span>
                            </div>

                            {{-- Top-Right BookingHai Wordmark Badge --}}
                            <div class="bh-wordmark-badge pointer-events-none absolute top-4 right-4">
                                <img src="{{ $bhLogoFull }}" alt="BookingHai"
                                    style="height: 19px; width: auto; object-fit: contain;">
                            </div>

                            {{-- Bottom Overlay Caption + Fullscreen Zoom Trigger --}}
                            <div class="bh-stage-bottom-bar">
                                <div>
                                    <p class="text-[10px] font-bold uppercase tracking-[0.22em] text-brass-light">
                                        {{ $cleanTerm($property->name) }} &middot; {{ $property->area }}
                                    </p>
                                    <p class="mt-0.5 font-serif text-xl font-bold sm:text-2xl">
                                        {{ $cleanTerm($roomType->name) }}</p>
                                </div>

                                <button type="button"
                                    @click.stop="openLightbox(@js($roomGallery), {{ (int) $currentHeroIdx }}, @js($cleanTerm($roomType->name)))"
                                    class="inline-flex items-center gap-1.5 rounded-full border border-white/30 bg-midnight/85 px-4 py-2 text-[11px] font-extrabold uppercase tracking-wider text-brass-light shadow-lg backdrop-blur-md transition hover:scale-105 hover:bg-white hover:text-obsidian">
                                    <span>⛶ INSPECT HD</span>
                                </button>
                            </div>
                        </div>
                    </div>

                    @if (count($roomGallery) > 1)
                        <div class="hcn-inner-scroll flex items-center gap-3 overflow-x-auto py-1">
                            @foreach ($roomGallery as $pIdx => $photoUrl)
                                <button type="button" wire:click="selectPhoto('{{ $photoUrl }}')"
                                    style="width: 96px; height: 64px;"
                                    class="group relative shrink-0 overflow-hidden rounded-2xl border-2 transition duration-300 {{ $currentHeroPhoto === $photoUrl ? 'border-[#ff9900] ring-2 ring-[#0052cc]/30 shadow-md opacity-100' : 'border-sandstone/80 bg-white opacity-70 hover:opacity-100' }}">
                                    <img src="{{ $photoUrl }}"
                                        alt="{{ $cleanTerm($roomType->name) }} view {{ $pIdx + 1 }}"
                                        onerror="this.onerror=null;this.src='/images/hospitality/mukundapur-suite.svg';"
                                        class="h-full w-full object-cover transition duration-500 group-hover:scale-110">
                                </button>
                            @endforeach
                        </div>
                    @endif
                </div>

                {{-- B. EDITORIAL TITLE, POLICY CHIPS & CRISP HIGH-CONTRAST ARCHITECTURAL SPECS --}}
                <div class="glass-card hcn-ultra-card overflow-hidden rounded-3xl p-6 sm:p-8">
                    <div class="relative z-10">
                        <div class="flex flex-wrap items-center gap-2">
                            <span
                                class="rounded-full bg-obsidian px-3.5 py-1 text-[10px] font-bold uppercase tracking-widest text-brass-light">
                                {{ $roomType->isBedInventory() ? 'Hostel Bed / Dormitory Inventory' : 'Whole Room Inventory' }}
                            </span>
                            @if ($roomType->dorm_gender_policy && $roomType->dorm_gender_policy !== 'any')
                                <span
                                    class="rounded-full border border-emerald-500/30 bg-emerald-500/10 px-3.5 py-1 text-[10px] font-bold uppercase tracking-wider text-emerald-800">
                                    Wing Policy: {{ str_replace('_', ' ', $roomType->dorm_gender_policy) }}
                                </span>
                            @endif
                            @if ($roomType->is_accessible)
                                <span
                                    class="rounded-full border border-aurora-indigo/30 bg-aurora-indigo/10 px-3.5 py-1 text-[10px] font-bold uppercase tracking-wider text-aurora-indigo">
                                    ♿ Step-Free Accessible Unit
                                </span>
                            @endif
                            <span
                                class="rounded-full border border-brass/35 bg-brass/10 px-3 py-1 text-[10px] font-bold uppercase tracking-wider text-amber-burnt">
                                SAC 996311 GST Ready
                            </span>
                        </div>

                        <h1 class="mt-4 font-serif text-3xl font-bold tracking-tight text-obsidian sm:text-5xl">
                            {{ $cleanTerm($roomType->name) }}
                        </h1>

                        <p class="mt-3 text-sm leading-relaxed text-charcoal/85 sm:text-base">
                            {{ $cleanTerm($roomType->description ?: $roomType->short_description) }}
                        </p>

                        {{-- 4 High-Contrast Spec Tiles --}}
                        <dl class="bh-spec-grid text-xs">
                            @foreach ([['label' => 'Max Capacity', 'val' => $roomType->max_adults . ' Adults · ' . $roomType->max_children . ' Child', 'img' => '/images/hospitality/mukundapur-suite.svg', 'icon' => '👥'], ['label' => 'Bed Config', 'val' => $roomType->bed_configuration ?: 'Orthopedic Luxury', 'img' => '/images/hospitality/hero-sanctuary.svg', 'icon' => '🛏️'], ['label' => 'Floor Area', 'val' => $roomType->room_size_sqft ? $roomType->room_size_sqft . ' sq.ft' : 'Architectural Bay', 'img' => '/images/hospitality/kolkata-heritage-lounge.svg', 'icon' => '📐'], ['label' => 'Aspect / View', 'val' => $roomType->view_type ?: 'Serene Courtyard', 'img' => '/images/hospitality/rooftop-infinity-pool.svg', 'icon' => '🌿']] as $spec)
                                <div class="bh-spec-tile">
                                    <img src="{{ $spec['img'] }}" alt="" class="bh-spec-watermark">
                                    <dt
                                        class="relative z-10 flex items-center gap-1.5 text-[10px] font-extrabold uppercase tracking-wider text-aurora-indigo">
                                        <span>{{ $spec['icon'] }}</span>
                                        <span>{{ $spec['label'] }}</span>
                                    </dt>
                                    <dd class="relative z-10 mt-1.5 font-serif text-base font-bold text-obsidian">
                                        {{ $spec['val'] }}
                                    </dd>
                                </div>
                            @endforeach
                        </dl>
                    </div>
                </div>

                {{-- C. INCLUDED PROPERTY AMENITIES --}}
                <div class="glass-card hcn-ultra-card overflow-hidden rounded-3xl">
                    <div class="bh-banner-header">
                        <img src="/images/hospitality/kolkata-heritage-lounge.svg" alt="BookingHai Amenities"
                            class="bh-banner-bg-img hcn-kenburns">
                        <div
                            class="pointer-events-none absolute inset-0 bg-gradient-to-r from-midnight/95 via-midnight/80 to-midnight/45">
                        </div>

                        <div class="relative z-10">
                            <p class="text-[10px] font-bold uppercase tracking-[0.22em] text-brass-light">
                                BookingHai Standard Inclusions
                            </p>
                            <h2 class="mt-1 font-serif text-2xl font-bold text-white">
                                Included Room &amp; Property Amenities
                            </h2>
                        </div>

                        <span
                            class="relative z-10 flex h-11 w-11 shrink-0 items-center justify-center rounded-2xl bg-white p-2 shadow-lg">
                            <img src="{{ $bhLogoIcon }}" alt="BookingHai" class="h-full w-full object-contain">
                        </span>
                    </div>

                    <div class="relative z-10 p-6 sm:p-7">
                        <div class="flex flex-wrap gap-2.5">
                            @foreach ($roomType->amenities as $amenity)
                                <span
                                    class="inline-flex items-center gap-2 rounded-full border border-sandstone bg-white px-4 py-2 text-xs font-semibold text-obsidian shadow-2xs transition hover:-translate-y-0.5 hover:border-aurora-emerald">
                                    <span
                                        class="flex h-4 w-4 items-center justify-center rounded-full bg-aurora-emerald/15 text-[10px] font-bold text-aurora-emerald">&#10003;</span>
                                    <span>{{ $cleanTerm($amenity->name) }}</span>
                                </span>
                            @endforeach
                            @foreach ($roomType->amenities_list_json ?? [] as $customAmenity)
                                <span
                                    class="inline-flex items-center gap-2 rounded-full border border-brass/35 bg-linen px-4 py-2 text-xs font-semibold text-obsidian transition hover:-translate-y-0.5 hover:border-brass">
                                    <span class="text-brass">✦</span>
                                    <span>{{ $cleanTerm($customAmenity) }}</span>
                                </span>
                            @endforeach
                        </div>
                    </div>
                </div>

                {{-- D. INDIVIDUAL PHYSICAL ROOMS / DORMITORY PODS --}}
                @if ($roomType->rooms->isNotEmpty())
                    <div>
                        <div class="mb-4 flex flex-wrap items-end justify-between gap-3">
                            <div>
                                <p class="text-[11px] font-bold uppercase tracking-[0.22em] text-aurora-indigo">
                                    Physical Unit Architecture</p>
                                <h2 class="mt-0.5 font-serif text-2xl font-bold text-obsidian sm:text-3xl">
                                    {{ $roomType->isBedInventory() ? 'Dormitory Rooms & Individual Capsule Pods' : 'Individual Suites & Physical Rooms' }}
                                </h2>
                            </div>
                            <span
                                class="rounded-full border border-sandstone bg-white px-3.5 py-1 font-mono text-xs font-semibold text-obsidian">
                                {{ $roomType->rooms->count() }} Verified
                                {{ $roomType->rooms->count() === 1 ? 'Unit' : 'Units' }}
                            </span>
                        </div>

                        <div class="grid gap-4 sm:grid-cols-2">
                            @foreach ($roomType->rooms as $rmIdx => $rm)
                                @php
                                    $rmPhotos = is_array($rm->images_json)
                                        ? array_values(array_filter($rm->images_json))
                                        : [];
                                    $unitHeroImg =
                                        $rmPhotos[0] ??
                                        ($roomGallery[$rmIdx % count($roomGallery)] ??
                                            '/images/hospitality/mukundapur-suite.svg');
                                    $unitGalleryForModal = !empty($rmPhotos) ? $rmPhotos : [$unitHeroImg];
                                @endphp
                                <div class="glass-card hcn-ultra-card group overflow-hidden rounded-3xl text-xs">
                                    <div class="relative overflow-hidden bg-obsidian" style="height: 156px;">
                                        <img src="{{ $unitHeroImg }}" alt="Room {{ $rm->room_number }}"
                                            onerror="this.onerror=null;this.src='/images/hospitality/mukundapur-suite.svg';"
                                            class="hcn-img-zoom h-full w-full object-cover">
                                        <div
                                            class="absolute inset-0 bg-gradient-to-t from-midnight/90 via-midnight/25 to-transparent">
                                        </div>

                                        <div class="absolute top-3 left-3 flex items-center gap-2">
                                            <span
                                                class="rounded-full bg-midnight/85 px-3 py-1 font-mono text-[11px] font-bold text-white backdrop-blur-md">
                                                Room {{ $rm->room_number }}
                                            </span>
                                            @if ($rm->floor_label)
                                                <span
                                                    class="rounded-full bg-white/20 px-2.5 py-0.5 text-[10px] font-semibold text-alabaster backdrop-blur-md">
                                                    {{ $rm->floor_label }}
                                                </span>
                                            @endif
                                        </div>

                                        <div class="absolute bottom-3 right-3 flex items-center gap-1.5">
                                            <button type="button"
                                                @click="openLightbox(@js($unitGalleryForModal), 0, 'Room {{ $rm->room_number }} · {{ addslashes($cleanTerm($roomType->name)) }}')"
                                                class="rounded-full border border-white/25 bg-midnight/85 px-2.5 py-1 text-[10px] font-bold text-white backdrop-blur-md transition hover:bg-white hover:text-obsidian">
                                                ⛶ HD
                                            </button>
                                            <button type="button" wire:click="selectPhoto('{{ $unitHeroImg }}')"
                                                class="rounded-full border border-white/25 bg-midnight/85 px-2.5 py-1 text-[10px] font-semibold text-brass-light backdrop-blur-md transition hover:bg-white hover:text-obsidian">
                                                Stage &uarr;
                                            </button>
                                        </div>
                                    </div>

                                    <div class="relative z-10 p-4">
                                        @if (count($rmPhotos) > 1)
                                            <div class="hcn-inner-scroll mb-3 flex gap-1.5 overflow-x-auto pb-1">
                                                @foreach ($rmPhotos as $rp)
                                                    <button type="button"
                                                        wire:click="selectPhoto('{{ $rp }}')"
                                                        style="width: 56px; height: 40px;"
                                                        class="shrink-0 overflow-hidden rounded-lg border transition {{ $currentHeroPhoto === $rp ? 'border-[#ff9900] ring-2 ring-[#0052cc]/30' : 'border-sandstone opacity-75 hover:opacity-100' }}">
                                                        <img src="{{ $rp }}"
                                                            alt="Room {{ $rm->room_number }}"
                                                            class="h-full w-full object-cover">
                                                    </button>
                                                @endforeach
                                            </div>
                                        @endif

                                        @if ($rm->beds->isNotEmpty())
                                            <p
                                                class="mb-1.5 text-[10px] font-bold uppercase tracking-wider text-obsidian/55">
                                                Individual Berths / Pods</p>
                                            <div class="flex flex-wrap gap-1.5">
                                                @foreach ($rm->beds as $bd)
                                                    <span
                                                        class="inline-flex items-center gap-1 rounded-lg border border-sandstone/80 bg-linen px-2.5 py-1 font-mono text-[10px] font-semibold text-obsidian">
                                                        <span
                                                            class="h-1.5 w-1.5 rounded-full bg-aurora-emerald"></span>
                                                        {{ $bd->bed_code }}
                                                        ({{ str_replace('_', ' ', $bd->bed_type) }})
                                                    </span>
                                                @endforeach
                                            </div>
                                        @else
                                            <div
                                                class="flex items-center justify-between text-[11px] text-charcoal/75">
                                                <span>Sanitized Private En-Suite Unit</span>
                                                <span class="font-semibold text-aurora-emerald">BookingHai
                                                    Verified</span>
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif

                {{-- E. 7-DAY LIVE INVENTORY RADAR STRIP --}}
                <div class="glass-card hcn-ultra-card rounded-3xl p-6">
                    <div class="relative z-10">
                        <div class="flex flex-wrap items-center justify-between gap-2">
                            <div>
                                <p class="text-[10px] font-bold uppercase tracking-[0.22em] text-aurora-emerald">
                                    Real-Time Database Ledger</p>
                                <h2 class="mt-0.5 font-serif text-2xl font-bold text-obsidian">7-Day Live Availability
                                    Strip</h2>
                            </div>
                            <span
                                class="inline-flex items-center gap-1.5 rounded-full border border-emerald-500/25 bg-emerald-500/10 px-3 py-1 text-[10px] font-bold uppercase tracking-wider text-emerald-800">
                                <span class="h-2 w-2 animate-ping rounded-full bg-emerald-500"></span>
                                Live Sync
                            </span>
                        </div>

                        <div
                            class="hcn-inner-scroll mt-4 grid min-w-[520px] grid-cols-7 gap-2.5 overflow-x-auto text-center text-xs sm:min-w-0">
                            @foreach ($sevenDayStrip as $slot)
                                @php $hasStock = $slot['available'] > 0; @endphp
                                <div
                                    class="rounded-2xl border p-3 transition duration-300 hover:-translate-y-1 {{ $hasStock ? 'border-emerald-500/25 bg-gradient-to-b from-white to-emerald-500/[0.06] shadow-2xs' : 'border-rose-300/60 bg-rose-50/60 opacity-80' }}">
                                    <div class="text-[10px] font-bold uppercase tracking-wider text-obsidian/50">
                                        {{ $slot['date']->format('D') }}</div>
                                    <div class="mt-0.5 font-serif text-base font-bold text-obsidian">
                                        {{ $slot['date']->format('d M') }}</div>
                                    <div
                                        class="mt-2 inline-flex items-center gap-1 rounded-full px-2 py-0.5 font-mono text-[10px] font-bold {{ $hasStock ? 'bg-emerald-500/15 text-emerald-800' : 'bg-rose-500/15 text-rose-700' }}">
                                        <span>{{ $slot['available'] }}</span>
                                        <span>left</span>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>

            {{-- ============================================================= --}}
            {{-- RIGHT COLUMN (5 COLS): STICKY BOOKINGHAI LIVE QUOTE ENGINE    --}}
            {{-- ============================================================= --}}
            <div class="lg:col-span-5">
                <div class="sticky top-28">
                    <div
                        class="glass-card hcn-conic-frame hcn-ultra-card overflow-hidden rounded-3xl p-6 shadow-2xl sm:p-7">
                        <div class="relative z-10">
                            {{-- Top Brand & Live Stock Header --}}
                            <div class="mb-4 flex items-center justify-between">
                                <span class="bh-wordmark-badge">
                                    <img src="{{ $bhLogoFull }}" alt="BookingHai"
                                        style="height: 20px; width: auto; object-fit: contain;">
                                </span>
                                <span
                                    class="inline-flex items-center gap-1.5 rounded-full px-3 py-1 text-xs font-bold {{ $availableCount >= $quantity ? 'border border-emerald-500/30 bg-emerald-500/12 text-emerald-800' : 'border border-rose-400/30 bg-rose-100 text-rose-700' }}">
                                    <span
                                        class="h-2 w-2 rounded-full {{ $availableCount >= $quantity ? 'bg-emerald-500 animate-pulse' : 'bg-rose-600' }}"></span>
                                    {{ $availableCount }} {{ $availableCount === 1 ? 'unit' : 'units' }} open
                                </span>
                            </div>

                            {{-- Tariff Display --}}
                            <div class="flex items-baseline justify-between border-b border-sandstone/80 pb-5">
                                <div>
                                    <span
                                        class="block text-[10px] font-bold uppercase tracking-widest text-obsidian/50">BookingHai
                                        Direct Rate</span>
                                    <div class="mt-0.5 flex items-baseline gap-1.5">
                                        <span
                                            class="font-serif text-4xl font-bold tabular-nums text-obsidian">₹{{ number_format($roomType->base_rate, 0) }}</span>
                                        <span class="text-xs font-medium text-obsidian/65">/
                                            {{ $roomType->inventory_unit === 'bed' ? 'pod · night' : 'suite · night' }}</span>
                                    </div>
                                </div>
                                <div class="text-right">
                                    <span
                                        class="rounded-lg bg-linen px-2.5 py-1 font-mono text-[10px] font-bold text-obsidian/75">
                                        30m Lock Hold
                                    </span>
                                </div>
                            </div>

                            {{-- Interactive Date & Guest Selectors --}}
                            <div class="mt-5 grid grid-cols-2 gap-3.5">
                                <div>
                                    <label
                                        class="block text-[10px] font-bold uppercase tracking-wider text-obsidian/65">Check-In</label>
                                    <input type="date" wire:model.live="checkIn"
                                        min="{{ now()->toDateString() }}"
                                        class="bh-quote-input mt-1.5 w-full px-3 py-2.5 text-xs font-semibold text-obsidian">
                                </div>
                                <div>
                                    <label
                                        class="block text-[10px] font-bold uppercase tracking-wider text-obsidian/65">Check-Out</label>
                                    <input type="date" wire:model.live="checkOut"
                                        min="{{ now()->addDay()->toDateString() }}"
                                        class="bh-quote-input mt-1.5 w-full px-3 py-2.5 text-xs font-semibold text-obsidian">
                                </div>
                                <div>
                                    <label
                                        class="block text-[10px] font-bold uppercase tracking-wider text-obsidian/65">
                                        Quantity ({{ ucfirst($roomType->inventory_unit) }}s)
                                    </label>
                                    <input type="number" min="1" max="{{ max(1, $availableCount) }}"
                                        wire:model.live="quantity"
                                        class="bh-quote-input mt-1.5 w-full px-3 py-2 text-sm font-bold text-obsidian">
                                </div>
                                <div>
                                    <label
                                        class="block text-[10px] font-bold uppercase tracking-wider text-obsidian/65">Adults</label>
                                    <input type="number" min="1" max="20" wire:model.live="adults"
                                        class="bh-quote-input mt-1.5 w-full px-3 py-2 text-sm font-bold text-obsidian">
                                </div>
                            </div>

                            {{-- Live Itemized GST Ledger Summary --}}
                            <div
                                class="mt-6 space-y-2.5 rounded-2xl border border-sandstone/80 bg-linen/85 p-4 text-xs tabular-nums">
                                <div class="flex items-center justify-between text-obsidian/85">
                                    <span>Stay Subtotal ({{ $quote['nights'] }}
                                        {{ $quote['nights'] === 1 ? 'night' : 'nights' }} ×
                                        {{ $quantity }})</span>
                                    <span class="font-semibold">₹{{ number_format($quote['subtotal'], 2) }}</span>
                                </div>
                                <div class="flex items-center justify-between text-obsidian/70">
                                    <span>SAC 996311 GST ({{ $quote['tax_rate_percent'] }}%)</span>
                                    <span>₹{{ number_format($quote['tax_amount'], 2) }}</span>
                                </div>
                                <div
                                    class="flex items-center justify-between border-t border-sandstone pt-2.5 text-base font-bold text-obsidian">
                                    <span>Total BookingHai Quote</span>
                                    <span
                                        class="font-serif text-xl text-emerald-deep">₹{{ number_format($quote['total'], 2) }}</span>
                                </div>
                            </div>

                            @if ($roomType->cancellationPolicy)
                                <div
                                    class="mt-4 rounded-2xl border border-aurora-indigo/20 bg-aurora-indigo/[0.05] px-4 py-3 text-xs leading-relaxed text-obsidian/80">
                                    <strong class="text-aurora-indigo">Cancellation Policy
                                        ({{ $cleanTerm($roomType->cancellationPolicy->name) }}):</strong>
                                    {{ $cleanTerm($roomType->cancellationPolicy->description) }}
                                </div>
                            @endif

                            {{-- Primary Booking Funnel Button --}}
                            <a href="{{ route('book', ['property' => $property->slug, 'room_type' => $roomType->slug, 'check_in' => $checkIn, 'check_out' => $checkOut, 'adults' => $adults]) }}"
                                wire:navigate data-magnetic
                                class="btn-aurora bh-btn-shine mt-6 flex w-full items-center justify-center gap-2 rounded-full py-4 text-center text-xs font-bold uppercase tracking-[0.2em] text-white shadow-xl">
                                <span>Lock &amp; Reserve on BookingHai</span>
                                <span aria-hidden="true">&rarr;</span>
                            </a>

                            @if ($whatsappDirectUrl)
                                <a href="{{ $whatsappDirectUrl }}" target="_blank" rel="noopener"
                                    class="mt-2.5 flex w-full items-center justify-center gap-2 rounded-full border border-emerald-600/30 bg-emerald-500/10 py-2.5 text-xs font-bold uppercase tracking-wider text-emerald-900 transition hover:bg-emerald-500/20">
                                    <span>💬 Instant WhatsApp Hold Desk</span>
                                </a>
                            @endif

                            {{-- Visual In-Stay Concierge & Dining Preview Card --}}
                            <div class="group relative mt-6 overflow-hidden rounded-2xl border border-sandstone/80 bg-obsidian"
                                style="height: 132px;">
                                <img src="/images/hospitality/concierge-welcome.svg"
                                    alt="BookingHai Concierge Welcome & In-Stay Service"
                                    onerror="this.onerror=null;this.src='/images/hospitality/culinary-thali-art.svg';"
                                    class="hcn-kenburns hcn-img-zoom h-full w-full object-cover opacity-85">
                                <div
                                    class="absolute inset-0 bg-gradient-to-t from-midnight/95 via-midnight/40 to-transparent">
                                </div>
                                <span
                                    class="absolute top-3 right-3 flex h-7 w-7 items-center justify-center rounded-full bg-white p-1 shadow-md">
                                    <img src="{{ $bhLogoIcon }}" alt="BookingHai"
                                        class="h-full w-full object-contain">
                                </span>
                                <div class="absolute bottom-3 left-4 right-4 text-white">
                                    <span
                                        class="block text-[10px] font-bold uppercase tracking-wider text-brass-light">
                                        BookingHai In-Stay Privileges
                                    </span>
                                    <p class="mt-0.5 text-xs font-semibold text-alabaster/95">
                                        24×7 Reception · In-Room &amp; Pod KOT Kitchen · Instant GST Invoice
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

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
                        <p class="font-serif text-base font-bold leading-tight sm:text-lg" x-text="lightboxTitle"></p>
                        <p class="font-mono text-[11px] text-brass-light"
                            x-text="'HD Gallery · Photo ' + (lightboxIdx + 1) + ' of ' + lightboxPhotos.length"></p>
                    </div>
                </div>

                <div class="flex items-center gap-2.5">
                    <a :href="lightboxPhotos[lightboxIdx]" target="_blank" rel="noopener"
                        class="hidden rounded-full border border-white/20 bg-white/10 px-3.5 py-1.5 text-[11px] font-bold uppercase tracking-wider text-alabaster transition hover:bg-white hover:text-obsidian sm:inline-flex">
                        Open Original &nearr;
                    </a>
                    <button type="button" @click="closeLightbox()" aria-label="Close HD Gallery"
                        class="flex h-9 w-9 items-center justify-center rounded-full border border-white/25 bg-white/10 text-sm font-bold text-white transition hover:bg-rose-600 hover:border-rose-500">
                        ✕
                    </button>
                </div>
            </div>

            <div class="bh-hd-viewport">
                <template x-if="lightboxPhotos.length > 1">
                    <button type="button" @click="prevLightbox()" style="left: 1rem;" class="bh-hd-nav-btn"
                        aria-label="Previous image">
                        &larr;
                    </button>
                </template>

                <img :src="lightboxPhotos[lightboxIdx]" :alt="lightboxTitle"
                    onerror="this.onerror=null;this.src='/images/hospitality/mukundapur-suite.svg';"
                    class="bh-hd-full-img">

                <template x-if="lightboxPhotos.length > 1">
                    <button type="button" @click="nextLightbox()" style="right: 1rem;" class="bh-hd-nav-btn"
                        aria-label="Next image">
                        &rarr;
                    </button>
                </template>
            </div>

            <template x-if="lightboxPhotos.length > 1">
                <div
                    class="hcn-inner-scroll flex items-center justify-center gap-2.5 overflow-x-auto border-t border-white/10 bg-[#080f1f] px-5 py-3">
                    <template x-for="(pUrl, pIdx) in lightboxPhotos" :key="pIdx">
                        <button type="button" @click="lightboxIdx = pIdx"
                            :class="lightboxIdx === pIdx ? 'ring-2 ring-[#ff9900] opacity-100 scale-105' :
                                'opacity-55 hover:opacity-100'"
                            style="width: 68px; height: 46px;"
                            class="shrink-0 overflow-hidden rounded-xl border border-white/20 transition">
                            <img :src="pUrl" alt="" class="h-full w-full object-cover">
                        </button>
                    </template>
                </div>
            </template>
        </div>
    </div>
</div>
