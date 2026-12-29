<?php
    $cleanTerm = fn(?string $text, string $fallback = '') => str_ireplace(
        ['HCN Guest House Pvt. Ltd.', 'HCN Hospitality', 'HCN', 'Sanctuaries', 'sanctuaries', 'Sanctuary', 'sanctuary'],
        ['BookingHai Hospitality', 'BookingHai', 'BookingHai', 'Properties', 'properties', 'Property', 'property'],
        (string) ($text !== null && $text !== '' ? $text : $fallback),
    );

    $bhLogoIcon = file_exists(public_path('images/logo_without_name_light.png'))
        ? asset('images/logo_without_name_light.png')
        : asset('images/logo_without_name_light.PNG');

    $bhLogoFull = file_exists(public_path('images/logo_with_name_light.PNG'))
        ? asset('images/logo_with_name_light.PNG')
        : asset('images/logo_with_name_light.png');

    $accentMap = [
        'emerald' => [
            'badge' => 'border-aurora-emerald/30 bg-aurora-emerald/15 text-aurora-emerald',
            'glow' => 'from-aurora-emerald/25 via-aurora-teal/10 to-transparent',
            'border' => 'hover:border-aurora-emerald/55',
            'dot' => 'bg-aurora-emerald',
        ],
        'indigo' => [
            'badge' => 'border-aurora-indigo/30 bg-aurora-indigo/15 text-aurora-indigo',
            'glow' => 'from-aurora-indigo/25 via-aurora-violet/10 to-transparent',
            'border' => 'hover:border-aurora-indigo/55',
            'dot' => 'bg-aurora-indigo',
        ],
        'brass' => [
            'badge' => 'border-brass/40 bg-brass/15 text-amber-burnt',
            'glow' => 'from-brass/30 via-aurora-amber/10 to-transparent',
            'border' => 'hover:border-brass/65',
            'dot' => 'bg-brass',
        ],
        'rose' => [
            'badge' => 'border-aurora-rose/30 bg-aurora-rose/15 text-aurora-rose',
            'glow' => 'from-aurora-rose/25 via-transparent to-transparent',
            'border' => 'hover:border-aurora-rose/55',
            'dot' => 'bg-aurora-rose',
        ],
        'teal' => [
            'badge' => 'border-aurora-teal/30 bg-aurora-teal/15 text-aurora-teal',
            'glow' => 'from-aurora-teal/25 via-aurora-emerald/10 to-transparent',
            'border' => 'hover:border-aurora-teal/55',
            'dot' => 'bg-aurora-teal',
        ],
        'violet' => [
            'badge' => 'border-aurora-violet/30 bg-aurora-violet/15 text-aurora-violet',
            'glow' => 'from-aurora-violet/25 via-aurora-indigo/10 to-transparent',
            'border' => 'hover:border-aurora-violet/55',
            'dot' => 'bg-aurora-violet',
        ],
    ];

    $showcaseCount = $featuredCategories->count();
    $activeShowcase =
        $showcaseCount > 0 ? $featuredCategories->values()->get($activeShowcaseIndex % $showcaseCount) : null;

    $showcaseGallery = [];
    if ($activeShowcase) {
        $rtImgs = is_array($activeShowcase->images_json ?? null)
            ? array_values(array_filter($activeShowcase->images_json))
            : [];
        $showcaseGallery = array_merge($showcaseGallery, $rtImgs);

        if ($activeShowcase->relationLoaded('rooms')) {
            foreach ($activeShowcase->rooms as $unitRoom) {
                $uImgs = is_array($unitRoom->images_json ?? null)
                    ? array_values(array_filter($unitRoom->images_json))
                    : [];
                foreach ($uImgs as $uImg) {
                    if (!in_array($uImg, $showcaseGallery, true)) {
                        $showcaseGallery[] = $uImg;
                    }
                }
            }
        }

        if (
            !empty($activeShowcase->property?->hero_image) &&
            !in_array($activeShowcase->property->hero_image, $showcaseGallery, true)
        ) {
            $showcaseGallery[] = $activeShowcase->property->hero_image;
        }
    }
    if (empty($showcaseGallery)) {
        $showcaseGallery = $sectionVisuals['hero_thumbs'] ?? ['/images/hospitality/hero-sanctuary.svg'];
    }
    $activeShowcasePhoto =
        $showcaseGallery[$activeShowcaseImageIndex % count($showcaseGallery)] ??
        '/images/hospitality/hero-sanctuary.svg';

    $propertyPhotoPool = $properties->flatMap(fn($p) => $p->allGalleryImages())->unique()->values()->all();
    if (empty($propertyPhotoPool)) {
        $propertyPhotoPool = $sectionVisuals['hero_thumbs'] ?? ['/images/hospitality/hero-sanctuary.svg'];
    }

    $searchablePropertyItems = $allActiveProperties
        ->map(
            fn($ap) => [
                'slug' => $ap->slug,
                'name' => $ap->name,
                'area' => $ap->area,
                'type' => method_exists($ap->type, 'label') ? $ap->type->label() : 'Property',
                'image' => $ap->hero_image ?: '/images/hospitality/hero-sanctuary.svg',
            ],
        )
        ->values()
        ->all();
?>

<div class="bh-mobile-nav-spacer relative overflow-x-clip" x-data="{ mobileSearchOpen: false }"
    @mousemove.window="
        const target = $event.target.closest('.hcn-ultra-card');
        if (target) {
            const rect = target.getBoundingClientRect();
            target.style.setProperty('--mx', ($event.clientX - rect.left) + 'px');
            target.style.setProperty('--my', ($event.clientY - rect.top) + 'px');
        }
     ">
    <?php echo $__env->make('partials.bookinghai-loader', [
        'enableInitialPreloader' => true,
        'preloaderSubtitle' => 'BookingHai · Verifying Live Kolkata Suites & Pods',
    ], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

    
    <style>
        @keyframes hcnKenBurnsSlow {
            0% {
                transform: scale(1) translate3d(0, 0, 0);
            }

            50% {
                transform: scale(1.07) translate3d(-1.2%, -1%, 0);
            }

            100% {
                transform: scale(1) translate3d(0, 0, 0);
            }
        }

        @keyframes hcnLuxurySheen {
            0% {
                transform: translateX(-140%) skewX(-18deg);
            }

            100% {
                transform: translateX(240%) skewX(-18deg);
            }
        }

        @keyframes hcnVerticalLevitate {

            0%,
            100% {
                transform: translateY(0px);
            }

            50% {
                transform: translateY(-7px);
            }
        }

        @keyframes bhGradientShift {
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

        @keyframes bhBtnBeam {
            0% {
                transform: translateX(-160%) skewX(-22deg);
            }

            45%,
            100% {
                transform: translateX(260%) skewX(-22deg);
            }
        }

        @keyframes bhBadgeFloat {

            0%,
            100% {
                transform: translateY(0) rotate(0deg);
            }

            50% {
                transform: translateY(-5px) rotate(1.5deg);
            }
        }

        .hcn-kenburns {
            animation: hcnKenBurnsSlow 22s ease-in-out infinite;
            will-change: transform;
        }

        .hcn-levitate {
            animation: hcnVerticalLevitate 5.8s ease-in-out infinite;
        }

        .hcn-levitate-delayed {
            animation: hcnVerticalLevitate 7.2s ease-in-out 1.6s infinite;
        }

        .bh-float-badge {
            animation: bhBadgeFloat 5s ease-in-out infinite;
        }

        /* Animated Luxury Gradient Text */
        .bh-text-shimmer {
            background: linear-gradient(110deg, #ff9900 0%, #e2c777 28%, #10b981 58%, #38bdf8 82%, #ff9900 100%);
            background-size: 240% auto;
            -webkit-background-clip: text;
            background-clip: text;
            -webkit-text-fill-color: transparent;
            animation: bhGradientShift 6.5s linear infinite;
        }

        /* Ultra-Premium Interactive Cursor-Glow & Lift Card */
        .hcn-ultra-card {
            position: relative;
            transition:
                transform 0.5s cubic-bezier(0.22, 1, 0.36, 1),
                box-shadow 0.5s cubic-bezier(0.22, 1, 0.36, 1),
                border-color 0.35s ease;
        }

        .hcn-ultra-card:hover {
            transform: translateY(-6px);
            box-shadow:
                0 28px 58px -14px rgba(10, 18, 36, 0.24),
                0 0 32px -8px rgba(0, 82, 204, 0.18),
                0 0 20px -10px rgba(255, 153, 0, 0.22);
        }

        /* Interactive Mouse-Tracking Radial Spotlight */
        .hcn-ultra-card::before {
            content: "";
            position: absolute;
            inset: 0;
            border-radius: inherit;
            background: radial-gradient(360px circle at var(--mx, 50%) var(--my, 0%),
                    rgba(255, 153, 0, 0.11),
                    rgba(0, 82, 204, 0.06) 45%,
                    transparent 75%);
            opacity: 0;
            transition: opacity 0.35s ease;
            pointer-events: none;
            z-index: 1;
        }

        .hcn-ultra-card:hover::before {
            opacity: 1;
        }

        /* Diagonal Specular Glass Sweep */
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
            animation: hcnLuxurySheen 1.1s cubic-bezier(0.22, 1, 0.36, 1);
        }

        .hcn-img-zoom {
            transition: transform 0.8s cubic-bezier(0.16, 1, 0.3, 1);
        }

        .group:hover .hcn-img-zoom {
            transform: scale(1.08);
        }

        /* Animated Flowing Gradient Frame */
        .hcn-conic-frame {
            position: relative;
        }

        .hcn-conic-frame::before {
            content: "";
            position: absolute;
            inset: -1px;
            border-radius: inherit;
            padding: 1.25px;
            background: linear-gradient(125deg, #ff9900, #0052cc, #10b981, #e2c777, #ff9900);
            background-size: 260% 260%;
            animation: bhGradientShift 7s ease infinite;
            -webkit-mask: linear-gradient(#fff 0 0) content-box, linear-gradient(#fff 0 0);
            -webkit-mask-composite: xor;
            mask-composite: exclude;
            pointer-events: none;
        }

        /* Specular Beam on Primary CTA Buttons */
        .bh-btn-shine {
            position: relative;
            overflow: hidden;
            transition: transform 0.3s cubic-bezier(0.22, 1, 0.36, 1), box-shadow 0.3s ease;
        }

        .bh-btn-shine:hover {
            transform: translateY(-2px) scale(1.02);
            box-shadow: 0 14px 30px -6px rgba(255, 153, 0, 0.38);
        }

        .bh-btn-shine::after {
            content: "";
            position: absolute;
            inset: 0;
            width: 45%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.45), transparent);
            transform: translateX(-160%) skewX(-22deg);
            animation: bhBtnBeam 3.8s cubic-bezier(0.22, 1, 0.36, 1) infinite;
            pointer-events: none;
        }

        /* Crisp BookingHai Mini Brand Pills */
        .bh-brand-chip {
            display: inline-flex;
            align-items: center;
            gap: 0.45rem;
            padding: 0.25rem 0.7rem 0.25rem 0.3rem;
            border-radius: 9999px;
            background: rgba(255, 255, 255, 0.94);
            border: 1px solid rgba(15, 23, 42, 0.09);
            box-shadow: 0 4px 14px rgba(10, 18, 36, 0.08);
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
            padding: 0.28rem 0.8rem 0.28rem 0.32rem;
            border-radius: 9999px;
            background: rgba(255, 255, 255, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.22);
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
            padding: 0.3rem 0.65rem;
            box-shadow: 0 6px 18px rgba(10, 18, 36, 0.16);
            border: 1px solid rgba(15, 23, 42, 0.08);
        }

        /* Search Input & Solid Opaque Dark Dropdown */
        .hcn-dark-field {
            background-color: #0b1326 !important;
            color: #ffffff !important;
            border: 1px solid rgba(255, 255, 255, 0.22) !important;
            border-radius: 0.75rem;
            font-size: 0.75rem;
            line-height: 1.25rem;
            color-scheme: dark;
            transition: border-color 0.25s ease, box-shadow 0.25s ease;
        }

        .hcn-dark-field:focus {
            border-color: #ff9900 !important;
            outline: none !important;
            box-shadow: 0 0 0 3px rgba(255, 153, 0, 0.2) !important;
        }

        .hcn-search-input {
            padding-top: 0.65rem !important;
            padding-bottom: 0.65rem !important;
            padding-left: 2.55rem !important;
            padding-right: 2.35rem !important;
            width: 100%;
        }

        .hcn-search-input::placeholder {
            color: rgba(241, 245, 249, 0.68) !important;
        }

        .hcn-search-icon-left {
            position: absolute;
            top: 50%;
            left: 0.85rem;
            transform: translateY(-50%);
            pointer-events: none;
            color: #ff9900;
        }

        .hcn-search-action-right {
            position: absolute;
            top: 50%;
            right: 0.55rem;
            transform: translateY(-50%);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 1.65rem;
            height: 1.65rem;
            border-radius: 9999px;
            color: #e2c777;
            transition: background-color 0.2s ease;
        }

        .hcn-search-action-right:hover {
            background-color: rgba(255, 255, 255, 0.12);
        }

        .hcn-search-dropdown {
            position: absolute;
            left: 0;
            right: 0;
            top: calc(100% + 0.5rem);
            z-index: 160 !important;
            background-color: #091122 !important;
            border: 1px solid rgba(255, 153, 0, 0.42) !important;
            border-radius: 1rem;
            padding: 0.55rem;
            box-shadow: 0 28px 64px rgba(0, 0, 0, 0.92), 0 0 0 1px rgba(255, 255, 255, 0.08) !important;
            max-height: 18rem;
            overflow-y: auto;
        }

        .hcn-search-item {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            width: 100%;
            padding: 0.55rem 0.65rem;
            border-radius: 0.75rem;
            text-align: left;
            background-color: transparent;
            transition: background-color 0.18s ease, transform 0.18s ease;
        }

        .hcn-search-item:hover {
            background-color: rgba(255, 255, 255, 0.1) !important;
            transform: translateX(2px);
        }

        .hcn-search-thumb {
            width: 2.35rem;
            height: 2.35rem;
            border-radius: 0.55rem;
            object-fit: cover;
            flex-shrink: 0;
            border: 1px solid rgba(255, 255, 255, 0.18);
        }

        .hcn-clean-select {
            appearance: none !important;
            -webkit-appearance: none !important;
            -moz-appearance: none !important;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 24 24' stroke='%23e2c777' stroke-width='2'%3E%3Cpath stroke-linecap='round' stroke-linejoin='round' d='M19 9l-7 7-7-7'/%3E%3C/svg%3E") !important;
            background-repeat: no-repeat !important;
            background-position: right 0.75rem center !important;
            background-size: 0.95rem 0.95rem !important;
            padding-right: 2.25rem !important;
        }

        /* Experience Horizontal Split Card */
        .hcn-exp-card {
            display: grid;
            grid-template-columns: 1fr;
        }

        .hcn-exp-media {
            position: relative;
            height: 13rem;
            overflow: hidden;
            background: #0b1220;
        }

        @media (min-width: 640px) {
            .hcn-exp-card {
                grid-template-columns: 220px minmax(0, 1fr);
            }

            .hcn-exp-media {
                height: 100%;
                min-height: 15.5rem;
            }

            #hero_id {
                max-height: 1100px !important;
                min-height: 930px !important;
            }
        }


        @media (max-width: 640px) {
            .hcn-exp-card {
                grid-template-columns: 220px minmax(0, 1fr);
            }

            .hcn-exp-media {
                height: 100%;
                min-height: 15.5rem;
            }

            #hero_id {
                max-height: 600px !important;
                min-height: 400px !important;
            }
        }

        .hcn-section-spacing {
            padding-top: 4rem;
            padding-bottom: 4rem;
        }

        .hcn-section-head {
            margin-bottom: 2.35rem !important;
        }

        .hcn-cta-bottom-section {
            padding-top: 1.5rem !important;
            padding-bottom: 5.25rem !important;
        }

        /* Mobile-Only Fixed Bottom Navigation Bar (App-Style) */
        .bh-mobile-bottom-nav {
            position: fixed;
            bottom: 0;
            left: 0;
            right: 0;
            z-index: 65;
            background: rgba(255, 255, 255, 0.98);
            backdrop-filter: blur(14px);
            -webkit-backdrop-filter: blur(14px);
            border-top: 1px solid rgba(15, 23, 42, 0.08);
            box-shadow: 0 -6px 24px rgba(10, 18, 36, 0.09);
            padding-bottom: env(safe-area-inset-bottom, 0px);
        }

        @media (min-width: 768px) {

            .bh-mobile-bottom-nav,
            .bh-mobile-search-sheet,
            .bh-mobile-hero-search {
                display: none !important;
            }
        }

        .bh-mobile-hero-search-btn {
            display: flex;
            align-items: center;
            gap: 0.65rem;
            width: 94%;
            padding: 0.65rem 0.75rem 0.65rem 0.9rem;
            border-radius: 9999px;
            background: rgba(9, 17, 34, 0.82);
            border: 1px solid rgba(255, 153, 0, 0.45);
            box-shadow: 0 12px 30px rgba(0, 0, 0, 0.45);
            backdrop-filter: blur(14px);
            -webkit-backdrop-filter: blur(14px);
            text-align: left;
            color: #f8fafc;
            transition: border-color 0.2s ease, transform 0.2s ease;
        }

        .bh-mobile-hero-search-btn:active {
            transform: scale(0.985);
        }

        .bh-mobile-search-sheet {
            position: fixed;
            inset: 0;
            z-index: 85;
            display: flex;
            align-items: flex-end;
            justify-content: center;
            padding: 12px 12px 76px;
            background: rgba(5, 10, 22, 0.74);
            backdrop-filter: blur(8px);
            -webkit-backdrop-filter: blur(8px);
            /* bottom: 5rem; */
        }

        .bh-mobile-search-panel {
            position: relative;
            top: -7rem;
            width: 100%;
            max-width: 28rem;
            max-height: 84vh;
            overflow-y: auto;
            border-radius: 1.5rem;
            background: linear-gradient(160deg, #0d172e 0%, #070d1c 100%);
            border: 1px solid rgba(255, 153, 0, 0.38);
            box-shadow: 0 24px 60px rgba(0, 0, 0, 0.85), 0 0 0 1px rgba(255, 255, 255, 0.08);
            padding: 1.25rem;
            color: #f8fafc;

        }

        @media (max-width: 767px) {
            .bh-mobile-nav-spacer {
                padding-bottom: 4.5rem;
            }
        }

        .bh-mobile-nav-grid {
            display: grid;
            grid-template-columns: repeat(5, minmax(0, 1fr));
            align-items: end;
            height: 62px;
            max-width: 540px;
            margin: 0 auto;
            padding: 0 4px 6px;
        }

        .bh-mobile-nav-item {
            position: relative;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: flex-end;
            gap: 3px;
            height: 100%;
            padding-top: 8px;
            color: #64748b;
            font-size: 11px;
            font-weight: 600;
            line-height: 1;
            text-decoration: none;
            background: transparent;
            border: none;
            transition: color 0.2s ease, transform 0.2s ease;
        }

        .bh-mobile-nav-item.is-active {
            color: #d97706;
            font-weight: 700;
        }

        .bh-mobile-nav-item.is-active::before {
            content: "";
            position: absolute;
            top: 0;
            width: 30px;
            height: 3px;
            border-radius: 9999px;
            background: linear-gradient(90deg, #ff9900, #d97706);
        }

        .bh-mobile-nav-center {
            position: relative;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: flex-end;
            gap: 4px;
            height: 100%;
            text-decoration: none;
            color: #d97706;
            font-size: 10.5px;
            font-weight: 800;
            letter-spacing: 0.04em;
            line-height: 1;
        }

        .bh-mobile-nav-orb {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 54px;
            height: 54px;
            margin-top: -26px;
            border-radius: 9999px;
            background: linear-gradient(135deg, #ff9900 0%, #f59e0b 100%);
            border: 4px solid #ffffff;
            box-shadow: 0 8px 20px rgba(245, 158, 11, 0.38), 0 2px 6px rgba(15, 23, 42, 0.14);
            padding: 6px;
            transition: transform 0.25s cubic-bezier(0.22, 1, 0.36, 1);
        }

        .bh-mobile-nav-center:active .bh-mobile-nav-orb {
            transform: scale(0.94);
        }

        .bh-mobile-nav-orb-inner {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 100%;
            height: 100%;
            border-radius: 9999px;
            background: #ffffff;
            padding: 5px;
        }

        /* Mobile-Only Auto-Slidable KPI Row */
        @media (max-width: 639px) {
            .bh-kpi-track {
                display: flex !important;
                flex-wrap: nowrap;
                overflow-x: auto;
                scroll-snap-type: x mandatory;
                scroll-behavior: smooth;
                -webkit-overflow-scrolling: touch;
                scrollbar-width: none;
                -ms-overflow-style: none;
                padding-bottom: 4px;
            }

            .bh-kpi-track::-webkit-scrollbar {
                display: none;
            }

            .bh-kpi-card {
                flex: 0 0 80%;
                scroll-snap-align: start;
            }
        }
    </style>

    
    
    
    <section x-data="{
        activeHeroThumb: 0,
        heroTimer: null,
        heroSlides: [
            { url: '/images/kolkata/victoria-memorial.jpg', title: 'Victoria Memorial · Maidan', tag: 'Heritage Heart of Kolkata' },
            { url: '/images/kolkata/howrah-bridge.jpg', title: 'Howrah Bridge · Hooghly', tag: 'Iconic City Gateway' },
            { url: '/images/kolkata/princep-ghat.png', title: 'Princep Ghat · Riverfront', tag: 'Blue-Hour Promenade' },
            { url: '/images/kolkata/biswa-bangla-ecopark.png', title: 'Biswa Bangla & Eco Park', tag: 'New Town · Salt Lake' }
        ],
        init() {
            this.heroTimer = setInterval(() => {
                if (window.innerWidth < 768 && this.heroSlides.length > 0) {
                    this.activeHeroThumb = (this.activeHeroThumb + 1) % this.heroSlides.length;
                }
            }, 2000);
        },
        destroy() {
            if (this.heroTimer) clearInterval(this.heroTimer);
        }
    }"
        class="aurora-hero-mesh relative z-30 flex min-h-0 items-center justify-center  text-alabaster md:min-h-screen md:py-28 lg:pt-24"
        style="" id="hero_id">
        


        
        <div class="pointer-events-none absolute inset-0 overflow-hidden">
            <div class="absolute inset-0 opacity-100 mix-blend-normal md:opacity-[0.22] md:mix-blend-luminosity">
                <img :src="heroSlides[activeHeroThumb].url" alt=""
                    class="hcn-kenburns h-full w-full object-cover">
                <div
                    class="absolute inset-0 bg-gradient-to-t from-midnight/95 via-midnight/45 to-midnight/30 md:from-midnight md:via-midnight/80 md:to-midnight">
                </div>
            </div>
            <div class="aurora-orb absolute -top-24 -left-24 h-80 w-80 rounded-full bg-aurora-emerald/35 blur-3xl">
            </div>
            <div class="aurora-orb-slow absolute top-10 right-0 h-96 w-96 rounded-full bg-aurora-indigo/35 blur-3xl">
            </div>
            <div class="aurora-orb absolute -bottom-24 left-1/3 h-80 w-80 rounded-full bg-brass/25 blur-3xl"></div>
        </div>

        <div class="relative mx-auto flex w-full max-w-7xl flex-col items-center justify-center px-4 sm:px-6 lg:px-8"
            style="top: 4.5rem">
            <div class="grid w-full items-center justify-items-center gap-8 text-center lg:grid-cols-12 lg:gap-12">
                <div class="w-full space-y-6 lg:col-span-7">
                    
                    <div
                        class="inline-flex flex-wrap items-center gap-1.5 rounded-full border border-white/25 bg-white/15 py-0.5 pr-2.5 pl-0.5 shadow-xl backdrop-blur-xl sm:gap-2.5 sm:py-1.5 sm:pr-4 sm:pl-1.5">
                        <span
                            class="flex h-5 w-5 items-center justify-center rounded-full bg-white p-0.5 shadow-md sm:h-7 sm:w-7 sm:p-1">
                            <img src="<?php echo e($bhLogoIcon); ?>" alt="BookingHai" class="h-full w-full object-contain">
                        </span>
                        <span
                            class="text-[9px] font-bold uppercase tracking-[0.12em] text-brass-light sm:text-[11px] sm:tracking-[0.22em]">
                            <?php echo e($cleanTerm($cmsHero['eyebrow'] ?? null, 'BookingHai · Official Kolkata Property Collection')); ?>

                        </span>
                        <span class="h-1.5 w-1.5 animate-pulse rounded-full bg-aurora-emerald sm:h-2 sm:w-2"></span>
                    </div>

                    
                    <div class="md:hidden">
                        <p class="font-serif text-lg font-bold leading-snug text-white">
                            Kolkata Heritage Stays, <span class="bh-text-shimmer">Luxury Suites &amp; Pods</span>
                        </p>
                        <p class="mt-0.5 text-[11px] leading-snug text-alabaster/85">
                            Mukundapur &middot; Salt Lake Sector V &middot; Ballygunge
                        </p>
                    </div>

                    
                    <div class="bh-mobile-hero-search mt-3">
                        <button type="button" @click="mobileSearchOpen = true" class="bh-mobile-hero-search-btn">
                            <svg class="h-4 w-4 shrink-0 text-brass-light" style="color: #ff9900;" fill="none"
                                viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M21 21l-4.35-4.35m1.85-5.15a7 7 0 11-14 0 7 7 0 0114 0z" />
                            </svg>
                            <span class="min-w-0 flex-1 truncate text-xs text-alabaster/80">
                                <?php echo e(trim($searchKeyword) !== '' ? $searchKeyword : 'Search Kolkata properties, suites & pods...'); ?>

                            </span>
                            <span
                                class="btn-aurora shrink-0 rounded-full px-3 py-1 text-[10px] font-bold uppercase tracking-wider text-white">
                                Search
                            </span>
                        </button>
                    </div>

                    <h1
                        class="hidden font-serif text-2xl font-bold leading-[1.12] tracking-tight text-white md:block sm:text-5xl lg:text-6xl">
                        <?php echo e($cleanTerm($cmsHero['headline_prefix'] ?? null, 'Quiet luxury suites, heritage stays &')); ?>

                        <span
                            class="bh-text-shimmer"><?php echo e($cleanTerm($cmsHero['headline_gradient'] ?? null, 'architectural hostel pods')); ?></span>
                        <?php echo e($cleanTerm($cmsHero['headline_suffix'] ?? null, 'across Kolkata.')); ?>

                    </h1>

                    <p
                        class="hidden max-w-2xl text-sm leading-relaxed text-alabaster/85 md:block sm:text-base lg:text-lg">
                        <?php echo e($cleanTerm($cmsHero['subtitle'] ?? null, 'Book direct on BookingHai across precision-managed properties near Mukundapur hospital corridors, Salt Lake Sector V tech parks, and colonial Ballygunge boulevards.')); ?>

                    </p>

                    <div class="hidden flex-wrap items-center gap-2.5 md:flex sm:gap-3.5">
                        <button type="button" wire:click="copyPromoCode" data-magnetic
                            class="glass-card-dark hcn-conic-frame inline-flex items-center gap-2.5 rounded-full px-4 py-2 text-[11px] transition hover:scale-[1.02] sm:gap-3 sm:px-5 sm:py-2.5 sm:text-xs">
                            <span
                                class="rounded-full bg-aurora-emerald/20 px-2 py-0.5 font-mono font-bold text-aurora-emerald sm:px-2.5">
                                <?php echo e($cmsHero['promo_code'] ?? 'WELCOME10'); ?>

                            </span>
                            <span class="text-alabaster/95">
                                <?php echo e($promoCopied ? '✓ Code Ready! Apply at BookingHai Checkout' : $cleanTerm($cmsHero['promo_label'] ?? null, 'for 10% instant savings on BookingHai direct stays')); ?>

                            </span>
                        </button>

                        <a href="<?php echo e(route('properties.index')); ?>" wire:navigate data-magnetic
                            class="btn-aurora-gold bh-btn-shine inline-flex items-center gap-2 rounded-full px-5 py-2.5 text-[11px] font-bold uppercase tracking-widest sm:px-7 sm:py-3 sm:text-xs">
                            <span>Explore Properties</span>
                            <span aria-hidden="true">&rarr;</span>
                        </a>
                    </div>

                    
                    <div class="hidden flex-wrap items-center gap-3 pt-0.5 md:flex sm:gap-4 sm:pt-1">
                        <div class="flex items-center -space-x-2.5">
                            <span
                                class="relative z-10 flex h-8 w-8 items-center justify-center rounded-full border-2 border-midnight bg-white p-1 shadow-md sm:h-10 sm:w-10 sm:p-1.5">
                                <img src="<?php echo e($bhLogoIcon); ?>" alt="BookingHai Verified"
                                    class="h-full w-full object-contain">
                            </span>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = array_slice($propertyPhotoPool, 0, 3); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $pThumb): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                                <img src="<?php echo e($pThumb); ?>" alt="BookingHai Property"
                                    onerror="this.onerror=null;this.src='/images/hospitality/hero-sanctuary.svg';"
                                    class="h-8 w-8 rounded-full border-2 border-midnight object-cover shadow-md sm:h-10 sm:w-10">
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                        </div>
                        <div class="text-[11px] text-alabaster/85 sm:text-xs">
                            <span class="font-bold text-white">BookingHai Direct Guarantee</span> &middot; Zero OTA
                            Markup &amp; Instant SAC 996311 GST Folios
                        </div>
                    </div>

                    <div class="hidden flex-wrap gap-1.5 md:flex sm:gap-2.5">
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $cmsHero['trust_badges'] ?? []; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $tb): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                            <span
                                class="inline-flex items-center gap-1 rounded-full border border-white/15 bg-white/[0.06] px-2.5 py-0.5 text-[10px] font-medium text-alabaster/90 backdrop-blur-md sm:gap-1.5 sm:px-3.5 sm:py-1 sm:text-[11px]">
                                <span class="text-aurora-emerald">&#10003;</span> <?php echo e($cleanTerm($tb)); ?>

                            </span>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                    </div>
                </div>

                
                <div class="hidden md:block lg:col-span-5">
                    <div class="relative">

                        <div
                            class="bh-float-badge pointer-events-none absolute -top-4 right-4 z-20 hidden items-center gap-2 rounded-2xl bg-white px-3.5 py-2 shadow-2xl ring-1 ring-black/5 sm:flex">
                            <img src="<?php echo e($bhLogoFull); ?>" alt="BookingHai"
                                style="height: 22px; width: auto; object-fit: contain;">
                            <span
                                class="rounded-full bg-emerald-500/15 px-2 py-0.5 text-[9px] font-extrabold uppercase tracking-wider text-emerald-700">Verified</span>
                        </div>

                        <div class="glass-card-dark hcn-conic-frame hcn-ultra-card relative overflow-hidden rounded-3xl p-4 shadow-2xl"
                            data-tilt>
                            <div class="relative h-72 overflow-hidden rounded-2xl sm:h-80">
                                <img :src="heroSlides[activeHeroThumb].url" src="/images/kolkata/victoria-memorial.jpg"
                                    alt="Kolkata Iconic Landmarks & BookingHai Stays"
                                    onerror="this.onerror=null;this.src='/images/hospitality/hero-sanctuary.svg';"
                                    class="hcn-kenburns h-full w-full object-cover">
                                <div
                                    class="absolute inset-0 bg-gradient-to-t from-midnight/95 via-midnight/25 to-transparent">
                                </div>

                                <div
                                    class="hcn-levitate absolute top-3.5 left-3.5 inline-flex items-center gap-2 rounded-full border border-emerald-400/35 bg-midnight/85 py-1 pr-3 pl-1.5 text-[10px] font-bold uppercase tracking-wider text-emerald-300 backdrop-blur-md">
                                    <span class="flex h-4 w-4 items-center justify-center rounded-full bg-white p-0.5">
                                        <img src="<?php echo e($bhLogoIcon); ?>" alt=""
                                            class="h-full w-full object-contain">
                                    </span>
                                    <span x-text="heroSlides[activeHeroThumb].tag">Heritage Heart of Kolkata</span>
                                </div>

                                <div class="absolute bottom-4 left-4 right-4 flex items-end justify-between gap-3">
                                    <div>
                                        <span
                                            class="rounded-full bg-aurora-indigo/45 px-2.5 py-0.5 text-[10px] font-bold uppercase tracking-wider text-alabaster backdrop-blur-md">
                                            Kolkata City &amp; Nearby Stays
                                        </span>
                                        <p class="mt-1 font-serif text-lg font-semibold text-white sm:text-xl"
                                            x-text="heroSlides[activeHeroThumb].title">
                                            Victoria Memorial &middot; Maidan</p>
                                    </div>
                                    <span
                                        class="hcn-pulse-glow rounded-2xl border border-brass-light/40 bg-midnight/90 px-3.5 py-2 text-right font-mono text-xs backdrop-blur-md">
                                        <span class="block text-[10px] text-alabaster/65">FROM</span>
                                        <strong class="text-sm text-brass-light">&#8377;899</strong>
                                    </span>
                                </div>
                            </div>

                            <div class="mt-3 grid grid-cols-4 gap-2">
                                <template x-for="(slide, sIdx) in heroSlides" :key="sIdx">
                                    <button type="button" @click="activeHeroThumb = sIdx"
                                        :class="activeHeroThumb === sIdx ? 'ring-2 ring-brass-light opacity-100 scale-[1.03]' :
                                            'opacity-65 hover:opacity-95'"
                                        class="group relative h-12 overflow-hidden rounded-xl border border-white/15 transition duration-300">
                                        <img :src="slide.url" :alt="slide.title"
                                            class="h-full w-full object-cover">
                                    </button>
                                </template>
                            </div>

                            <div class="mt-3 grid grid-cols-3 gap-2 text-center text-[11px]">
                                <div
                                    class="rounded-xl border border-white/10 bg-white/[0.06] p-2.5 transition hover:bg-white/10">
                                    <p class="font-mono font-bold text-aurora-emerald">300 Mbps</p>
                                    <p class="text-alabaster/70">Dual-ISP Fiber</p>
                                </div>
                                <div
                                    class="rounded-xl border border-white/10 bg-white/[0.06] p-2.5 transition hover:bg-white/10">
                                    <p class="font-mono font-bold text-brass-light">SAC 996311</p>
                                    <p class="text-alabaster/70">Auto GST Slabs</p>
                                </div>
                                <div
                                    class="rounded-xl border border-white/10 bg-white/[0.06] p-2.5 transition hover:bg-white/10">
                                    <p class="font-mono font-bold text-aurora-indigo">30m Hold</p>
                                    <p class="text-alabaster/70">Zero Double-Book</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>


            </div>

            
            
            


            <div class="hidden w-full md:block">
                <form wire:submit="searchAvailability"
                    class="glass-card-dark hcn-conic-frame relative z-40 mt-10 grid w-full gap-3 rounded-3xl p-4 shadow-2xl sm:grid-cols-2 lg:grid-cols-6 lg:items-end lg:p-5">

                    <div class="relative lg:col-span-2" x-data="{
                        open: false,
                        items: <?php echo \Illuminate\Support\Js::from($searchablePropertyItems)->toHtml() ?>,
                        get filteredItems() {
                            const q = ($wire.searchKeyword || '').toLowerCase().trim();
                            if (!q) return this.items;
                            const matches = this.items.filter(i =>
                                i.name.toLowerCase().includes(q) ||
                                i.area.toLowerCase().includes(q) ||
                                i.type.toLowerCase().includes(q)
                            );
                            return matches.length > 0 ? matches : this.items;
                        },
                        get hasExactMatch() {
                            const q = ($wire.searchKeyword || '').toLowerCase().trim();
                            if (!q) return true;
                            return this.items.some(i =>
                                i.name.toLowerCase().includes(q) ||
                                i.area.toLowerCase().includes(q) ||
                                i.type.toLowerCase().includes(q)
                            );
                        }
                    }" @click.outside="open = false">
                        <label
                            class="flex items-center gap-1.5 text-[10px] font-bold uppercase tracking-widest text-brass-light">
                            <img src="<?php echo e($bhLogoIcon); ?>" alt=""
                                style="width: 13px; height: 13px; object-fit: contain;"
                                class="rounded-xs bg-white p-[1px]">
                            <span>BookingHai Property / Search</span>
                        </label>
                        <div class="relative mt-1.5">
                            <span class="hcn-search-icon-left">
                                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M21 21l-4.35-4.35m1.85-5.15a7 7 0 11-14 0 7 7 0 0114 0z" />
                                </svg>
                            </span>

                            <input type="text" wire:model.live.debounce.250ms="searchKeyword" @focus="open = true"
                                @input="open = true; if ($wire.searchProperty !== '') { $wire.set('searchProperty', ''); }"
                                placeholder="All Kolkata Properties (or search...)"
                                class="hcn-dark-field hcn-search-input">

                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($searchKeyword !== '' || $searchProperty !== ''): ?>
                                <button type="button" wire:click="clearPropertySearch" @click="open = false"
                                    title="Clear search" class="hcn-search-action-right">
                                    ✕
                                </button>
                            <?php else: ?>
                                <button type="button" @click="open = !open" aria-label="Toggle property dropdown"
                                    class="hcn-search-action-right">
                                    <svg class="h-4 w-4 transition-transform" :class="open ? 'rotate-180' : ''"
                                        fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M19 9l-7 7-7-7" />
                                    </svg>
                                </button>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                            
                            <div x-show="open" x-transition x-cloak style="display: none;"
                                class="hcn-search-dropdown hcn-inner-scroll">

                                <button type="button" wire:click="selectPropertyOption('', '')"
                                    @click="open = false" class="hcn-search-item justify-between"
                                    style="<?php echo e($searchProperty === '' ? 'background-color: rgba(16, 185, 129, 0.16);' : ''); ?>">
                                    <span class="flex items-center gap-2 text-xs font-bold text-white">
                                        <span class="bh-mini-icon-disc">
                                            <img src="<?php echo e($bhLogoIcon); ?>" alt=""
                                                class="h-full w-full object-contain">
                                        </span>
                                        <span>All BookingHai Properties</span>
                                    </span>
                                    <span
                                        class="rounded-full border border-emerald-400/35 bg-emerald-500/15 px-2.5 py-0.5 text-[10px] font-bold text-emerald-300">
                                        <?php echo e(count($searchablePropertyItems)); ?> Live
                                    </span>
                                </button>

                                <template x-if="!hasExactMatch">
                                    <div
                                        class="my-1.5 rounded-xl border border-white/15 bg-white/5 px-3 py-1.5 text-[11px] text-brass-light">
                                        No exact title match — showing all existing BookingHai properties:
                                    </div>
                                </template>

                                <div class="mt-1 space-y-1">
                                    <template x-for="item in filteredItems" :key="item.slug">
                                        <button type="button"
                                            @click="$wire.selectPropertyOption(item.slug, item.name + ' (' + item.area + ')'); open = false"
                                            class="hcn-search-item">
                                            <img :src="item.image" alt=""
                                                onerror="this.onerror=null;this.src='/images/hospitality/hero-sanctuary.svg';"
                                                class="hcn-search-thumb">
                                            <div class="min-w-0 flex-1">
                                                <div class="truncate text-xs font-semibold text-white"
                                                    x-text="item.name">
                                                </div>
                                                <div class="truncate text-[11px] text-alabaster/75"
                                                    x-text="item.area + ' · ' + item.type"></div>
                                            </div>
                                            <span class="text-[10px] font-bold text-aurora-emerald">Select
                                                &rarr;</span>
                                        </button>
                                    </template>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div>
                        <label class="block text-[10px] font-bold uppercase tracking-widest text-brass-light">Stay
                            Type</label>
                        <select wire:model.live="stayMode"
                            class="hcn-dark-field hcn-clean-select mt-1.5 w-full px-3 py-2.5">
                            <option value="all">Suites &amp; Pods</option>
                            <option value="room">Private Suites</option>
                            <option value="bed">Hostel Capsule Pods</option>
                        </select>
                    </div>

                    <div>
                        <label
                            class="block text-[10px] font-bold uppercase tracking-widest text-brass-light">Check-In</label>
                        <input type="date" wire:model="checkIn" class="hcn-dark-field mt-1.5 w-full px-3 py-2">
                    </div>

                    <div>
                        <label
                            class="block text-[10px] font-bold uppercase tracking-widest text-brass-light">Check-Out</label>
                        <input type="date" wire:model="checkOut" class="hcn-dark-field mt-1.5 w-full px-3 py-2">
                    </div>

                    <div>
                        <button type="submit" data-magnetic
                            class="btn-aurora bh-btn-shine w-full rounded-xl px-5 py-3 text-xs font-bold uppercase tracking-widest text-white shadow-lg">
                            Check Live Rooms &rarr;
                        </button>
                    </div>
                </form>
            </div>

            
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(trim($searchKeyword) !== '' || $searchProperty !== ''): ?>
                <div class="relative z-20 mt-4 hidden w-full rounded-2xl border border-white/20 p-4 shadow-xl md:block"
                    style="background-color: #091122;">
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <div class="flex items-center gap-2 text-xs text-white">
                            <span class="bh-mini-icon-disc">
                                <img src="<?php echo e($bhLogoIcon); ?>" alt="" class="h-full w-full object-contain">
                            </span>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($showingFallbackExisting): ?>
                                <span>No exact match for <strong
                                        class="text-brass-light">"<?php echo e($searchKeyword); ?>"</strong> — showing all
                                    <strong><?php echo e($properties->count()); ?> BookingHai Kolkata properties</strong>
                                    below.</span>
                            <?php else: ?>
                                <span>BookingHai Live Filter: <strong
                                        class="text-aurora-emerald"><?php echo e($properties->count()); ?> matching
                                        <?php echo e($properties->count() === 1 ? 'property' : 'properties'); ?></strong>
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($relatedRoomMatches->isNotEmpty()): ?>
                                        &amp; <strong><?php echo e($relatedRoomMatches->count()); ?> related room
                                            categories</strong>
                                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                </span>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </div>
                        <div class="flex items-center gap-3">
                            <a href="#kolkata-properties"
                                class="text-[11px] font-bold uppercase tracking-wider text-brass-light hover:underline">View
                                Properties &darr;</a>
                            <button type="button" wire:click="clearPropertySearch"
                                class="rounded-full border border-white/20 px-3 py-0.5 text-[10px] text-white hover:bg-white/10">Reset</button>
                        </div>
                    </div>

                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($relatedRoomMatches->isNotEmpty()): ?>
                        <div class="mt-3 grid gap-2.5 sm:grid-cols-2 lg:grid-cols-4">
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $relatedRoomMatches; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $rMatch): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                                <a href="<?php echo e(route('rooms.show', [$rMatch->property->slug, $rMatch->slug])); ?>"
                                    wire:navigate
                                    class="flex items-center gap-2.5 rounded-xl border border-white/15 bg-white/5 p-2 transition hover:border-brass-light/45 hover:bg-white/10">
                                    <img src="<?php echo e($rMatch->images_json[0] ?? ($rMatch->property->hero_image ?? '/images/hospitality/hero-sanctuary.svg')); ?>"
                                        alt="<?php echo e($rMatch->name); ?>" class="h-10 w-10 shrink-0 rounded-lg object-cover">
                                    <div class="min-w-0 flex-1">
                                        <p class="truncate text-xs font-semibold text-white"><?php echo e($rMatch->name); ?></p>
                                        <p class="truncate text-[10px] text-alabaster/70">
                                            <?php echo e($rMatch->property->area); ?> ·
                                            &#8377;<?php echo e(number_format((float) $rMatch->base_rate)); ?>/night
                                        </p>
                                    </div>
                                </a>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                        </div>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </div>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>


        </div>


    </section>

    
    
    
    <div class="marquee-wrapper overflow-hidden border-y border-white/10 bg-midnight py-3.5 text-xs text-alabaster">
        <div class="marquee-track">
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php for($loopCopy = 0; $loopCopy < 2; $loopCopy++): ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                <div class="flex shrink-0 items-center gap-8 px-4">
                    <span
                        class="inline-flex items-center gap-2 rounded-full border border-white/15 bg-white/10 py-0.5 pr-3 pl-1 font-bold tracking-wider text-brass-light uppercase">
                        <span class="bh-mini-icon-disc" style="width: 18px; height: 18px;">
                            <img src="<?php echo e($bhLogoIcon); ?>" alt="BookingHai" class="h-full w-full object-contain">
                        </span>
                        <span>BookingHai Direct</span>
                    </span>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $cmsMarquee; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $mIdx => $mItem): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                        <span class="inline-flex items-center gap-2.5 font-medium tracking-wide text-alabaster/90">
                            <img src="<?php echo e($propertyPhotoPool[$mIdx % count($propertyPhotoPool)]); ?>" alt=""
                                onerror="this.onerror=null;this.src='/images/hospitality/hero-sanctuary.svg';"
                                class="h-5 w-5 rounded-full border border-brass-light/50 object-cover">
                            <span><?php echo e($cleanTerm($mItem)); ?></span>
                        </span>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                </div>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endfor; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
        </div>
    </div>

    

    

    <div class="relative mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div x-data="{
            paused: false,
            timer: null,
            init() {
                this.timer = setInterval(() => {
                    if (this.paused || window.innerWidth >= 640) return;
                    const el = this.$refs.kpiTrack;
                    if (!el) return;
                    const step = (el.firstElementChild?.offsetWidth || 260) + 16;
                    if (el.scrollLeft + el.clientWidth >= el.scrollWidth - 8) {
                        el.scrollTo({ left: 0, behavior: 'smooth' });
                    } else {
                        el.scrollBy({ left: step, behavior: 'smooth' });
                    }
                }, 3000);
            },
            destroy() {
                if (this.timer) clearInterval(this.timer);
            }
        }" x-ref="kpiTrack" @touchstart.passive="paused = true"
            @touchend.passive="setTimeout(() => paused = false, 4000)"
            class="bh-kpi-track relative z-10 mt-8 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $cmsStats; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $stIdx => $st): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                <?php
                    $palette = $accentMap[$st['accent'] ?? 'emerald'] ?? $accentMap['emerald'];
                    $statImg = $st['image'] ?? $sectionVisuals['stats'][$stIdx % count($sectionVisuals['stats'])];
                ?>
                <div class="bh-kpi-card glass-card-dark hcn-ultra-card group relative overflow-hidden rounded-2xl p-4">
                    <img src="<?php echo e($statImg); ?>" alt=""
                        onerror="this.onerror=null;this.src='/images/hospitality/hero-sanctuary.svg';"
                        class="hcn-img-zoom pointer-events-none absolute inset-0 h-full w-full object-cover"
                        style="opacity: 0.14;">
                    <div class="pointer-events-none absolute inset-0 bg-gradient-to-br <?php echo e($palette['glow']); ?>">
                    </div>

                    <div class="relative flex items-center justify-between gap-2">
                        <div class="flex items-center gap-3">
                            <img src="<?php echo e($statImg); ?>" alt=""
                                class="h-10 w-10 shrink-0 rounded-xl border border-white/20 object-cover shadow-md">
                            <span class="font-serif text-3xl font-bold text-white"
                                data-counter="<?php echo e($st['value'] ?? 0); ?>" data-decimals="<?php echo e($st['decimals'] ?? 0); ?>"
                                data-suffix="<?php echo e($st['suffix'] ?? ''); ?>">
                                <?php echo e($st['value'] ?? 0); ?><?php echo e($st['suffix'] ?? ''); ?>

                            </span>
                        </div>
                        <span
                            class="rounded-full border px-2.5 py-0.5 text-[10px] font-bold uppercase <?php echo e($palette['badge']); ?>">Live</span>
                    </div>
                    <p class="relative mt-2 text-xs font-semibold text-alabaster">
                        <?php echo e($cleanTerm($st['label'] ?? '')); ?></p>
                    <p class="relative text-[11px] text-alabaster/70"><?php echo e($cleanTerm($st['note'] ?? '')); ?></p>
                </div>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
        </div>
    </div>


    
    
    
    <section id="kolkata-properties" class="hcn-section-spacing">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="hcn-section-head flex flex-wrap items-end justify-between gap-6">
                <div>
                    <div class="bh-brand-chip mb-2">
                        <span class="bh-mini-icon-disc">
                            <img src="<?php echo e($bhLogoIcon); ?>" alt="BookingHai" class="h-full w-full object-contain">
                        </span>
                        <span>BookingHai Architectural Collection</span>
                    </div>
                    <h2 class="mt-1 font-serif text-3xl font-bold text-obsidian sm:text-5xl">
                        Curated Properties in <span class="gradient-text-vivid">Kolkata</span>
                    </h2>
                    <p class="mt-2 max-w-2xl text-sm text-charcoal/75">
                        Reserve directly with BookingHai across quiet family medical suites, high-speed Salt Lake Sector
                        V hostel pods, and South Kolkata colonial residences.
                    </p>
                </div>

                <div class="flex flex-wrap gap-2">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = [
        'all' => 'All Properties',
        'guest_house' => 'Guest Houses',
        'hostel' => 'Urban Hostels',
        'hotel' => 'Boutique Hotels',
    ]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $fKey => $fLabel): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                        <button type="button" wire:click="$set('collectionFilter', '<?php echo e($fKey); ?>')"
                            class="rounded-full px-4 py-2 text-xs font-semibold transition duration-300 <?php echo e($collectionFilter === $fKey ? 'btn-aurora text-white shadow-md scale-105' : 'border border-sandstone bg-white/90 text-charcoal hover:border-aurora-indigo'); ?>">
                            <?php echo e($fLabel); ?>

                        </button>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                </div>
            </div>

            <div class="grid gap-7 md:grid-cols-2 lg:grid-cols-3">

                
                 
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $properties; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $prop): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                    <?php
                        $propLogo = $prop->displayLogoUrl() ?: $bhLogoIcon;
                        $propGallery = $prop->allGalleryImages();
                    ?>
                    <article x-data="{ activeImg: 0, photos: <?php echo \Illuminate\Support\Js::from(array_slice($propGallery, 0, 5))->toHtml() ?> }" data-tilt
                        class="glass-card spotlight-card hcn-ultra-card group flex flex-col overflow-hidden rounded-3xl">
                        <div class="relative h-60 overflow-hidden bg-obsidian">
                            <img :src="photos[activeImg]"
                                src="<?php echo e($propGallery[0] ?? '/images/hospitality/hero-sanctuary.svg'); ?>"
                                alt="<?php echo e($cleanTerm($prop->name)); ?>"
                                onerror="this.onerror=null;this.src='/images/hospitality/hero-sanctuary.svg';"
                                class="hcn-img-zoom h-full w-full object-cover">
                            <div
                                class="absolute inset-0 bg-gradient-to-t from-midnight/90 via-transparent to-transparent">
                            </div>

                            <div class="absolute top-4 left-4 flex flex-wrap gap-2">
                                <span
                                    class="rounded-full bg-midnight/80 px-3 py-1 text-[10px] font-bold uppercase tracking-wider text-brass-light backdrop-blur-md">
                                    <?php echo e($prop->type->label()); ?>

                                </span>
                                <span
                                    class="rounded-full bg-aurora-emerald/90 px-3 py-1 text-[10px] font-bold text-white shadow-xs">
                                    <?php echo e($prop->live_available_units); ?> Open Now
                                </span>
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(count($propGallery) > 1): ?>
                                    <span
                                        class="rounded-full bg-midnight/80 px-2.5 py-1 font-mono text-[10px] font-semibold text-alabaster backdrop-blur-md">
                                        📷 <?php echo e(count($propGallery)); ?>

                                    </span>
                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            </div>

                            <img src="<?php echo e($propLogo); ?>" alt="BookingHai Verified Property"
                                onerror="this.onerror=null;this.src='<?php echo e($bhLogoIcon); ?>';"
                                class="absolute top-4 right-4 h-10 w-10 rounded-xl border border-white/40 bg-white p-1.5 object-contain shadow-lg transition duration-300 group-hover:scale-110">

                            <div class="absolute bottom-4 left-4 right-4 text-white">
                                <p class="text-[11px] font-semibold uppercase tracking-widest text-brass-light">
                                    <?php echo e($prop->area); ?>, <?php echo e($prop->city); ?>

                                </p>
                                <h3 class="font-serif text-2xl font-bold"><?php echo e($prop->name); ?></h3>
                            </div>
                        </div>

                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(count($propGallery) > 1): ?>
                            <div class="flex items-center gap-2 border-b border-sandstone/60 bg-linen/80 px-4 py-2">
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = array_slice($propGallery, 0, 5); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $gIdx => $gThumb): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                                    <button type="button" @mouseenter="activeImg = <?php echo e($gIdx); ?>"
                                        @click="activeImg = <?php echo e($gIdx); ?>"
                                        :class="activeImg === <?php echo e($gIdx); ?> ?
                                            'ring-2 ring-aurora-indigo opacity-100 scale-105' :
                                            'opacity-65 hover:opacity-100'"
                                        style="width: 44px; height: 30px;"
                                        class="overflow-hidden rounded-lg transition">
                                        <img src="<?php echo e($gThumb); ?>" alt=""
                                            class="h-full w-full object-cover">
                                    </button>
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                <span
                                    class="ml-auto text-[10px] font-semibold uppercase tracking-wider text-charcoal/55">BookingHai
                                    Verified</span>
                            </div>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                        


                        <div class="relative z-10 flex flex-1 flex-col justify-between p-6">
                            <div>
                                <p class="text-sm leading-relaxed text-charcoal/80">
                                    <?php echo e($cleanTerm($prop->short_summary)); ?></p>
                                <div class="mt-4 flex flex-wrap gap-1.5">
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $prop->amenities->take(4); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $am): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                                       
                                        <span
                                            class="rounded-full border border-sandstone bg-white/90 px-2.5 py-0.5 text-[11px] font-medium text-obsidian">
                                            <?php echo e($am->name); ?>

                                        </span>
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                </div>
                            </div>

                            <div class="mt-6 flex items-center justify-between border-t border-sandstone/70 pt-4">
                                <div>
                                    <span
                                        class="block text-[10px] uppercase tracking-wider text-charcoal/60">BookingHai
                                        Direct From</span>
                                    <span
                                        class="font-serif text-2xl font-bold text-obsidian">&#8377;<?php echo e(number_format((float) $prop->starting_rate)); ?></span>
                                </div>
                                <div class="flex gap-2">
                                    <a href="<?php echo e(route('properties.show', $prop->slug)); ?>" wire:navigate
                                        class="rounded-xl border border-sandstone bg-white px-3.5 py-2 text-xs font-semibold text-obsidian transition hover:border-aurora-indigo hover:text-aurora-indigo">
                                        Explore
                                    </a>
                                    <a href="<?php echo e(route('book', ['property' => $prop->slug])); ?>" wire:navigate
                                        class="btn-aurora bh-btn-shine rounded-xl px-4 py-2 text-xs font-semibold text-white">
                                        Reserve
                                    </a>
                                </div>
                            </div>
                        </div>
                    </article>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
            </div>
        </div>
    </section>

    
    
    <section id="kolkata-destinations" class="hcn-section-spacing" x-data="{ destTab: 'all' }">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="hcn-section-head flex flex-wrap items-end justify-between gap-4">
                <div>
                    <div class="bh-brand-chip mb-2">
                        <span class="bh-mini-icon-disc">
                            <img src="<?php echo e($bhLogoIcon); ?>" alt="BookingHai" class="h-full w-full object-contain">
                        </span>
                        <span>Explore Kolkata &amp; Nearby Escapes</span>
                    </div>
                    <h2 class="mt-1 font-serif text-3xl font-bold text-obsidian sm:text-4xl">
                        Iconic <span class="gradient-text-vivid">Kolkata Landmarks</span> &amp; Nearby Places
                    </h2>
                    <p class="mt-1.5 max-w-2xl text-sm text-charcoal/75">
                        Stay minutes from Kolkata&rsquo;s heritage boulevards, Hooghly riverfronts, and New Town hubs,
                        or
                        use our suites as your base for classic Bengal day trips.
                    </p>
                </div>

                
                <div
                    class="inline-flex flex-wrap items-center gap-1.5 rounded-full border border-sandstone bg-white/90 p-1.5 shadow-xs">
                    <button type="button" @click="destTab = 'all'"
                        :class="destTab === 'all' ? 'bg-obsidian text-white shadow-sm' :
                            'text-charcoal/75 hover:text-obsidian'"
                        class="rounded-full px-4 py-1.5 text-xs font-bold transition">
                        All Places (9)
                    </button>
                    <button type="button" @click="destTab = 'city'"
                        :class="destTab === 'city' ? 'bg-obsidian text-white shadow-sm' :
                            'text-charcoal/75 hover:text-obsidian'"
                        class="rounded-full px-4 py-1.5 text-xs font-bold transition">
                        Kolkata City
                    </button>
                    <button type="button" @click="destTab = 'nearby'"
                        :class="destTab === 'nearby' ? 'bg-obsidian text-white shadow-sm' :
                            'text-charcoal/75 hover:text-obsidian'"
                        class="rounded-full px-4 py-1.5 text-xs font-bold transition">
                        Nearby Getaways
                    </button>
                </div>
            </div>

            <?php
                $kolkataDestinations = [
                    [
                        'img' => '/images/kolkata/victoria-memorial.jpg',
                        'category' => 'city',
                        'featured' => true,
                        'badge' => 'Maidan · Central Kolkata',
                        'distance' => '15 min from Ballygunge',
                        'title' => 'Victoria Memorial Hall',
                        'sub' =>
                            'White Makrana marble dome, lush Maidan lawns & evening sound-and-light heritage walks.',
                    ],
                    [
                        'img' => '/images/kolkata/howrah-bridge.jpg',
                        'category' => 'city',
                        'featured' => true,
                        'badge' => 'Hooghly River · Gateway',
                        'distance' => '25 min via AJC Bose Rd',
                        'title' => 'Howrah Bridge (Rabindra Setu)',
                        'sub' =>
                            'Kolkata’s iconic illuminated cantilever span over the Hooghly beside Mullik Ghat flower market.',
                    ],
                    [
                        'img' => '/images/kolkata/princep-ghat.png',
                        'category' => 'city',
                        'featured' => false,
                        'badge' => 'Strand Road · Riverfront',
                        'distance' => '20 min from Ballygunge',
                        'title' => 'Princep Ghat & Vidyasagar Setu',
                        'sub' =>
                            'Palladian colonnade, sunset boat rides & riverside promenade beneath the cable-stayed bridge.',
                    ],
                    [
                        'img' => '/images/kolkata/biswa-bangla-ecopark.png',
                        'category' => 'city',
                        'featured' => false,
                        'badge' => 'New Town · Near Salt Lake',
                        'distance' => '10 min from Sector V',
                        'title' => 'Biswa Bangla Gate & Eco Park',
                        'sub' => 'Modern Kolkata’s illuminated sky-ring landmark & 480-acre lakeside urban park.',
                    ],
                    [
                        'img' => '/images/kolkata/dakshineswar-temple.jpg',
                        'category' => 'city',
                        'featured' => false,
                        'badge' => 'North Kolkata · Hooghly Bank',
                        'distance' => 'Metro & Ferry Linked',
                        'title' => 'Dakshineswar Kali Temple',
                        'sub' =>
                            '19th-century Navaratna riverside temple complex overlooking the serene northern ghats.',
                    ],
                    [
                        'img' => '/images/kolkata/st-pauls-cathedral.jpg',
                        'category' => 'city',
                        'featured' => false,
                        'badge' => 'Cathedral Road · Maidan',
                        'distance' => '12 min from Ballygunge',
                        'title' => "St. Paul's Cathedral",
                        'sub' =>
                            'Indo-Gothic white spire, stained glass & tranquil heritage avenue next to Birla Planetarium.',
                    ],
                    [
                        'img' => '/images/kolkata/belur-math.jpg',
                        'category' => 'nearby',
                        'featured' => false,
                        'badge' => 'Howrah · Across Hooghly',
                        'distance' => '18 km · River Ferry',
                        'title' => 'Belur Math',
                        'sub' =>
                            'Peaceful riverside headquarters of Ramakrishna Mission blending temple, church & mosque motifs.',
                    ],
                    [
                        'img' => '/images/kolkata/shantiniketan.jpg',
                        'category' => 'nearby',
                        'featured' => false,
                        'badge' => 'Bolpur · Heritage Escape',
                        'distance' => '2.5 hrs · Weekend Trip',
                        'title' => 'Shantiniketan (Tagore’s Abode)',
                        'sub' =>
                            'UNESCO-listed university town of open-air classrooms, red-soil trails & Baul folk music.',
                    ],
                    [
                        'img' => '/images/kolkata/sundarbans.jpg',
                        'category' => 'nearby',
                        'featured' => false,
                        'badge' => 'South 24 Parganas · Delta',
                        'distance' => '3 hrs · Nature Escape',
                        'title' => 'Sundarbans Mangrove Delta',
                        'sub' =>
                            'World’s largest tidal mangrove forest, misty river creeks & Bengal wildlife boat safaris.',
                    ],
                ];
            ?>

            <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $kolkataDestinations; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $dIdx => $dest): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                    <div x-show="destTab === 'all' || destTab === '<?php echo e($dest['category']); ?>'"
                        x-transition:enter="transition ease-out duration-300"
                        x-transition:enter-start="opacity-0 scale-95" x-transition:enter-end="opacity-100 scale-100"
                        class="<?php echo e($dest['featured'] ? 'sm:col-span-2 lg:col-span-1' : ''); ?>">
                        <a href="#kolkata-properties"
                            class="glass-card hcn-ultra-card group block overflow-hidden rounded-3xl">
                            <div class="relative h-64 overflow-hidden bg-obsidian">
                                <img src="<?php echo e($dest['img']); ?>" alt="<?php echo e($dest['title']); ?>" loading="lazy"
                                    class="hcn-img-zoom h-full w-full object-cover">
                                <div
                                    class="absolute inset-0 bg-gradient-to-t from-midnight/95 via-midnight/30 to-transparent">
                                </div>
                                <span
                                    class="absolute top-3.5 left-3.5 rounded-full border border-white/25 bg-midnight/75 px-3 py-1 text-[10px] font-bold uppercase tracking-wider text-brass-light backdrop-blur-md">
                                    <?php echo e($dest['badge']); ?>

                                </span>
                                <span
                                    class="absolute top-3.5 right-3.5 rounded-full border border-emerald-400/35 bg-midnight/80 px-2.5 py-1 text-[10px] font-semibold text-emerald-300 backdrop-blur-md">
                                    <?php echo e($dest['distance']); ?>

                                </span>
                                <div
                                    class="absolute inset-x-4 bottom-4 text-white transition duration-300 group-hover:-translate-y-1">
                                    <h3 class="font-serif text-xl font-bold leading-snug"><?php echo e($dest['title']); ?></h3>
                                    <p class="mt-1 text-xs leading-relaxed text-alabaster/85"><?php echo e($dest['sub']); ?></p>
                                </div>
                            </div>
                        </a>
                    </div>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
            </div>
        </div>
    </section>


    
    
    
    

    
    
    
    

    
    
    
    <section class="hcn-section-spacing relative overflow-hidden">
        <div class="pointer-events-none absolute inset-0">
            <img src="https://images.unsplash.com/photo-1496372412473-e8548ffd82bc?auto=format&fit=crop&w=1920&q=80"
                srcset="https://images.unsplash.com/photo-1496372412473-e8548ffd82bc?auto=format&fit=crop&w=640&q=75 640w,
                        https://images.unsplash.com/photo-1496372412473-e8548ffd82bc?auto=format&fit=crop&w=1280&q=80 1280w,
                        https://images.unsplash.com/photo-1496372412473-e8548ffd82bc?auto=format&fit=crop&w=1920&q=80 1920w"
                sizes="100vw" alt="Kolkata City Skyline" loading="lazy"
                onerror="this.onerror=null;this.src='/images/kolkata/victoria-memorial.jpg';"
                class="h-full w-full object-cover" style="object-position: center; opacity: 0.58;">
            <div class="absolute inset-0"
                style="background: linear-gradient(180deg, rgba(250, 247, 242, 0.85) 0%, rgba(250, 247, 242, 0.35) 50%, rgba(250, 247, 242, 0.85) 100%);">
            </div>
        </div>
        <div class="relative z-10 mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="hcn-section-head text-center">
                <div class="bh-brand-chip mx-auto mb-2.5">
                    <span class="bh-mini-icon-disc">
                        <img src="<?php echo e($bhLogoIcon); ?>" alt="BookingHai" class="h-full w-full object-contain">
                    </span>
                    <span>Why Discerning Guests Choose BookingHai</span>
                </div>
                <h2 class="mt-1 font-serif text-3xl font-bold text-obsidian sm:text-5xl">
                    Six Signature Pillars of <span class="gradient-text-vivid">Property Living</span>
                </h2>
            </div>

            <?php
                $pillarPhotoMap = [
                    '/images/pillars/pillar-1-suite.jpg',
                    '/images/pillars/pillar-2-capsule.jpg',
                    '/images/pillars/pillar-3-dining.jpg',
                    '/images/pillars/pillar-4-hygiene.jpg',
                    '/images/pillars/pillar-5-corporate.jpg',
                    '/images/pillars/pillar-6-security.jpg',
                ];
            ?>

            <div class="grid gap-6 md:grid-cols-2 lg:grid-cols-3">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $cmsPillars; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $pIdx => $pillar): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                    <?php
                        $palette = $accentMap[$pillar['accent'] ?? 'emerald'] ?? $accentMap['emerald'];
                        $pillarImg =
                            $pillar['image'] ??
                            ($pillarPhotoMap[$pIdx % count($pillarPhotoMap)] ??
                                ($sectionVisuals['pillars'][$pIdx % count($sectionVisuals['pillars'])] ??
                                    '/images/hospitality/hero-sanctuary.svg'));
                    ?>
                    <div
                        class="glass-card spotlight-card hcn-ultra-card group <?php echo e($palette['border']); ?> flex flex-col overflow-hidden rounded-3xl">
                        <div class="relative h-48 overflow-hidden bg-obsidian">
                            <img src="<?php echo e($pillarImg); ?>" alt="<?php echo e($cleanTerm($pillar['title'] ?? 'Pillar')); ?>"
                                loading="lazy"
                                onerror="this.onerror=null;this.src='/images/hospitality/hero-sanctuary.svg';"
                                class="hcn-img-zoom h-full w-full object-cover">
                            <div
                                class="absolute inset-0 bg-gradient-to-t from-midnight/85 via-midnight/25 to-transparent">
                            </div>
                            <div class="absolute inset-x-4 top-3.5 flex items-center justify-between">
                                <span
                                    class="rounded-xl bg-midnight/80 px-2.5 py-1 font-mono text-xs font-bold text-white backdrop-blur-md">
                                    <?php echo e($pillar['number'] ?? sprintf('%02d', $pIdx + 1)); ?>

                                </span>
                                <span
                                    class="rounded-full border bg-white/95 px-3 py-1 text-[10px] font-bold uppercase tracking-wider <?php echo e($palette['badge']); ?>">
                                    <?php echo e($cleanTerm($pillar['tag'] ?? '')); ?>

                                </span>
                            </div>
                        </div>

                        <div class="relative z-10 flex-1 p-6">
                            <h3
                                class="font-serif text-xl font-bold text-obsidian transition group-hover:text-aurora-indigo">
                                <?php echo e($cleanTerm($pillar['title'] ?? '')); ?>

                            </h3>
                            <p class="mt-2 text-xs leading-relaxed text-charcoal/80">
                                <?php echo e($cleanTerm($pillar['description'] ?? '')); ?>

                            </p>
                        </div>
                    </div>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
            </div>
        </div>
    </section>

    
    
    
    

    
    
    
    <section class="hcn-section-spacing relative overflow-hidden">
        <div class="pointer-events-none absolute inset-0">
            
            
        </div>
        <div class="relative z-10 mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="glass-card rounded-3xl p-8 sm:p-10">
                <div class="flex flex-wrap items-end justify-between gap-4">
                    <div class="max-w-2xl">
                        <p class="text-[11px] font-bold uppercase tracking-[0.22em] text-aurora-indigo">
                            <?php echo e($cleanTerm($cmsCraft['eyebrow'] ?? null, 'BookingHai Operational Craftsmanship')); ?>

                        </p>
                        <h2 class="mt-1 font-serif text-3xl font-bold text-obsidian sm:text-4xl">
                            <?php echo e($cleanTerm($cmsCraft['heading'] ?? null, 'How Every BookingHai Stay Unfolds Without Friction')); ?>

                        </h2>
                        <p class="mt-2 text-sm text-charcoal/75"><?php echo e($cleanTerm($cmsCraft['subtitle'] ?? '')); ?></p>
                    </div>
                    <div class="bh-wordmark-badge">
                        <img src="<?php echo e($bhLogoFull); ?>" alt="BookingHai"
                            style="height: 24px; width: auto; object-fit: contain;">
                    </div>
                </div>

                <div class="mt-8 grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $cmsCraft['steps'] ?? []; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $stIdx => $stItem): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                        <?php
                            $stepImg =
                                $stItem['image'] ??
                                $sectionVisuals['craft_steps'][$stIdx % count($sectionVisuals['craft_steps'])];
                        ?>
                        <div
                            class="hcn-ultra-card group overflow-hidden rounded-2xl border border-sandstone bg-white/90">
                            <div class="relative h-32 overflow-hidden bg-obsidian">
                                <img src="<?php echo e($stepImg); ?>" alt="<?php echo e($cleanTerm($stItem['title'] ?? 'Step')); ?>"
                                    onerror="this.onerror=null;this.src='/images/hospitality/concierge-welcome.svg';"
                                    class="hcn-img-zoom h-full w-full object-cover">
                                <div
                                    class="absolute inset-0 bg-gradient-to-t from-midnight/80 via-midnight/20 to-transparent">
                                </div>
                                <span
                                    class="absolute bottom-3 left-3 inline-flex h-9 w-9 items-center justify-center rounded-xl bg-gradient-to-br from-aurora-emerald to-aurora-indigo font-mono text-xs font-bold text-white shadow-md">
                                    <?php echo e($stItem['step'] ?? sprintf('%02d', $stIdx + 1)); ?>

                                </span>
                            </div>
                            <div class="relative z-10 p-5">
                                <h3 class="font-serif text-lg font-bold text-obsidian">
                                    <?php echo e($cleanTerm($stItem['title'] ?? '')); ?></h3>
                                <p class="mt-1.5 text-xs leading-relaxed text-charcoal/75">
                                    <?php echo e($cleanTerm($stItem['detail'] ?? '')); ?></p>
                            </div>
                        </div>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                </div>
            </div>
        </div>
    </section>

    
    
    
    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($reviews->isNotEmpty()): ?>
        <section class="hcn-section-spacing">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <div class="hcn-section-head flex flex-wrap items-end justify-between gap-4">
                    <div>
                        <div class="bh-brand-chip mb-2">
                            <span class="bh-mini-icon-disc">
                                <img src="<?php echo e($bhLogoIcon); ?>" alt="BookingHai"
                                    class="h-full w-full object-contain">
                            </span>
                            <span>BookingHai Verified Resident Reviews</span>
                        </div>
                        <h2 class="mt-1 font-serif text-3xl font-bold text-obsidian sm:text-4xl">Voices Across Our
                            Properties</h2>
                    </div>
                    <span class="font-mono text-xs text-charcoal/70"><?php echo e($reviews->count()); ?> Published Guest
                        Stories</span>
                </div>

                <div class="grid gap-6 md:grid-cols-3">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $reviews; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $rvIdx => $rv): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                        <?php
                            $rvPropImg =
                                $rv->property?->hero_image ??
                                ($rv->property?->gallery_json[0] ??
                                    (null ?? $propertyPhotoPool[$rvIdx % count($propertyPhotoPool)]));
                        ?>
                        <div
                            class="glass-card hcn-ultra-card group flex flex-col justify-between overflow-hidden rounded-3xl">
                            <div class="relative h-28 overflow-hidden bg-obsidian">
                                <img src="<?php echo e($rvPropImg); ?>"
                                    alt="<?php echo e($cleanTerm($rv->property?->name ?? 'BookingHai Property')); ?>"
                                    onerror="this.onerror=null;this.src='/images/hospitality/hero-sanctuary.svg';"
                                    class="hcn-img-zoom h-full w-full object-cover opacity-85">
                                <div
                                    class="absolute inset-0 bg-gradient-to-t from-midnight/90 via-midnight/35 to-transparent">
                                </div>
                                <div class="absolute inset-x-5 bottom-3 flex items-center justify-between text-xs">
                                    <span
                                        class="font-mono font-bold text-brass-light"><?php echo e(str_repeat('★', (int) $rv->rating)); ?></span>
                                    <span
                                        class="rounded-full bg-aurora-emerald/25 px-2.5 py-0.5 text-[10px] font-semibold text-emerald-200 backdrop-blur-md">
                                        <?php echo e($rv->property?->area ?? 'Kolkata'); ?>

                                    </span>
                                </div>
                            </div>

                            <div class="relative z-10 flex flex-1 flex-col justify-between p-6">
                                <div>
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($rv->title): ?>
                                        <h3 class="font-serif text-lg font-bold text-obsidian">
                                            <?php echo e($cleanTerm($rv->title)); ?></h3>
                                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                    <p class="mt-2 text-xs leading-relaxed text-charcoal/80">
                                        &ldquo;<?php echo e($cleanTerm($rv->comment)); ?>&rdquo;</p>
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($rv->management_reply): ?>
                                        <div
                                            class="mt-3 rounded-xl border border-aurora-indigo/20 bg-aurora-indigo/5 p-2.5 text-[11px] text-charcoal/80">
                                            <strong class="text-aurora-indigo">BookingHai Host Desk:</strong>
                                            <?php echo e($cleanTerm($rv->management_reply)); ?>

                                        </div>
                                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                </div>

                                <div
                                    class="mt-4 flex items-center justify-between border-t border-sandstone/70 pt-3.5 text-xs">
                                    <div class="flex items-center gap-3">
                                        <div
                                            class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-obsidian font-serif text-sm font-bold text-brass-light">
                                            <?php echo e(mb_strtoupper(mb_substr($rv->reviewer_name ?: 'G', 0, 1))); ?>

                                        </div>
                                        <div>
                                            <p class="font-semibold text-obsidian"><?php echo e($rv->reviewer_name); ?></p>
                                            <p class="text-[11px] text-charcoal/60">
                                                <?php echo e($rv->reviewer_origin ?: 'Direct Guest'); ?> &middot;
                                                <?php echo e($rv->stay_category ?: 'Verified Stay'); ?>

                                            </p>
                                        </div>
                                    </div>
                                    <img src="<?php echo e($bhLogoIcon); ?>" alt="BookingHai" title="Verified on BookingHai"
                                        style="width: 20px; height: 20px; object-fit: contain;" class="opacity-85">
                                </div>
                            </div>
                        </div>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                </div>
            </div>
        </section>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

    
    
    
    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!empty($gmbShowcase['enabled']) && count($gmbShowcase['reviews'] ?? []) > 0): ?>
        <?php
            $gmbSummary = $gmbShowcase['summary'] ?? [];
            $gmbReviews = $gmbShowcase['reviews'] ?? [];
        ?>
        <section id="google-reviews" class="relative overflow-hidden border-t border-obsidian/5 bg-linen-100 py-20">
            <div
                class="aurora-orb pointer-events-none absolute -right-24 top-10 h-72 w-72 rounded-full bg-emerald-400/10">
            </div>
            <div class="relative mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <div class="hcn-section-head flex flex-col justify-between gap-6 md:flex-row md:items-end">
                    <div>
                        <div
                            class="inline-flex items-center gap-2 rounded-full border border-emerald-500/25 bg-emerald-500/10 px-3.5 py-1 text-[11px] font-bold uppercase tracking-[0.2em] text-emerald-800">
                            <span class="gmb-live-pulse h-2 w-2 rounded-full bg-emerald-500"></span>
                            Google My Business ·
                            <?php echo e(($gmbSummary['live_mode'] ?? '') === 'live_google_api' ? 'Live Places Sync' : 'Verified Google Feed'); ?>

                        </div>
                        <h2 class="mt-4 font-serif text-3xl text-obsidian sm:text-4xl lg:text-5xl">
                            Live Google Ratings <span class="gradient-text-vivid">&amp; Verified Reviews</span>
                        </h2>
                        <p class="mt-2 max-w-2xl text-sm text-obsidian/65">
                            Synchronized directly with BookingHai Google Business Profiles across Kolkata properties.
                        </p>
                    </div>
                    <div class="flex flex-wrap items-center gap-4">
                        <div class="glass-card flex items-center gap-4 rounded-2xl px-5 py-3 shadow-sm">
                            <div>
                                <div class="text-[10px] font-bold uppercase tracking-widest text-obsidian/50">Google
                                    Rating</div>
                                <div class="mt-0.5 flex items-baseline gap-1.5">
                                    <span
                                        class="font-serif text-3xl font-bold text-obsidian"><?php echo e(number_format((float) ($gmbSummary['average_rating'] ?? 4.9), 1)); ?></span>
                                    <span class="text-sm text-amber-500">★★★★★</span>
                                </div>
                            </div>
                            <div class="h-8 w-px bg-obsidian/10"></div>
                            <div>
                                <div class="text-[10px] font-bold uppercase tracking-widest text-obsidian/50">Verified
                                    Feed</div>
                                <div class="mt-0.5 text-sm font-semibold text-obsidian">
                                    <?php echo e($gmbSummary['total_reviews'] ?? count($gmbReviews)); ?> Reviews</div>
                            </div>
                        </div>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!empty($gmbSummary['google_write_review_url'])): ?>
                            <a href="<?php echo e($gmbSummary['google_write_review_url']); ?>" target="_blank" rel="noopener"
                                class="rounded-full border border-obsidian/15 bg-white px-5 py-3 text-xs font-semibold uppercase tracking-wider text-obsidian transition hover:border-aurora-indigo/40 hover:text-aurora-indigo">
                                Review on Google &nearr;
                            </a>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </div>
                </div>

                <div class="grid gap-6 md:grid-cols-2 lg:grid-cols-3">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $gmbReviews; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $grev): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                        <article class="glass-card hcn-ultra-card flex flex-col justify-between rounded-3xl p-6">
                            <div class="relative z-10">
                                <div class="flex items-start justify-between gap-3">
                                    <div class="flex items-center gap-3">
                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!empty($grev['profile_photo_url'])): ?>
                                            <img src="<?php echo e($grev['profile_photo_url']); ?>"
                                                alt="<?php echo e($grev['author_name']); ?>"
                                                class="h-10 w-10 shrink-0 rounded-full border border-sandstone object-cover">
                                        <?php else: ?>
                                            <div
                                                class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-obsidian font-serif text-sm font-bold text-brass-light">
                                                <?php echo e(mb_strtoupper(mb_substr($grev['author_name'] ?? 'G', 0, 1))); ?>

                                            </div>
                                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                        <div>
                                            <div class="font-semibold text-obsidian"><?php echo e($grev['author_name']); ?></div>
                                            <div class="text-[11px] font-medium text-obsidian/55">
                                                <?php echo e($cleanTerm($grev['business_location_name'] ?? '')); ?></div>
                                        </div>
                                    </div>
                                    <span
                                        class="shrink-0 rounded-full bg-amber-500/15 px-2.5 py-1 text-xs font-bold text-amber-700">
                                        <?php echo e($grev['rating']); ?>.0 ★
                                    </span>
                                </div>
                                <p class="mt-4 text-sm leading-relaxed text-obsidian/80">
                                    “<?php echo e($cleanTerm($grev['comment'] ?? '')); ?>”</p>
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!empty($grev['owner_reply'])): ?>
                                    <div
                                        class="mt-4 rounded-2xl border border-emerald-500/15 bg-emerald-500/[0.06] p-3 text-xs text-obsidian/75">
                                        <span class="font-bold text-emerald-800">BookingHai Host Reply:</span>
                                        <?php echo e($cleanTerm($grev['owner_reply'])); ?>

                                    </div>
                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            </div>
                            <div
                                class="relative z-10 mt-5 flex items-center justify-between border-t border-obsidian/10 pt-3 text-[11px] text-obsidian/55">
                                <span><?php echo e($grev['relative_time_description'] ?? 'Recently on Google'); ?></span>
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!empty($grev['google_maps_uri'])): ?>
                                    <a href="<?php echo e($grev['google_maps_uri']); ?>" target="_blank" rel="noopener"
                                        class="font-semibold text-aurora-indigo hover:underline">
                                        Maps &nearr;
                                    </a>
                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            </div>
                        </article>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                </div>
            </div>
        </section>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

    
    
    
    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!empty($diningModuleActive)): ?>
        <section id="dining-activities"
            class="relative overflow-hidden bg-gradient-to-b from-midnight via-[#0E1729] to-midnight py-20 text-alabaster">
            <div
                class="aurora-orb-slow pointer-events-none absolute -left-20 top-12 h-80 w-80 rounded-full bg-brass-500/15">
            </div>
            <div
                class="aurora-orb pointer-events-none absolute -right-24 bottom-8 h-96 w-96 rounded-full bg-emerald-500/15">
            </div>

            <div class="relative mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <div class="hcn-section-head flex flex-col justify-between gap-6 lg:flex-row lg:items-end">
                    <div>
                        <div class="bh-brand-chip-dark mb-3">
                            <span class="bh-mini-icon-disc">
                                <img src="<?php echo e($bhLogoIcon); ?>" alt="BookingHai"
                                    class="h-full w-full object-contain">
                            </span>
                            <span class="text-brass-300">BookingHai Culinary &amp; Poolside Club</span>
                        </div>
                        <h2 class="mt-2 font-serif text-3xl text-white sm:text-5xl">
                            Dine in Style. <span class="bh-text-shimmer">Order Anywhere on Property.</span>
                        </h2>
                        <p class="mt-3 max-w-2xl text-sm text-alabaster/75 sm:text-base">
                            Reserve a candlelit restaurant table, order artisan Bengali &amp; continental cuisine
                            straight to your Room, Hostel Pod, or Swimming Pool lounger with BookingHai Folio billing,
                            or book signature Swimming Pool &amp; Wellness passes.
                        </p>
                    </div>
                    <div class="flex flex-wrap gap-3">
                        <a href="<?php echo e(route('experiences', ['tab' => 'food'])); ?>" wire:navigate
                            class="btn-aurora bh-btn-shine rounded-full px-6 py-3 text-xs font-bold uppercase tracking-wider text-white">
                            Order Food &amp; Poolside &rarr;
                        </a>
                        <a href="<?php echo e(route('experiences', ['tab' => 'tables'])); ?>" wire:navigate
                            class="rounded-full border border-white/25 bg-white/5 px-6 py-3 text-xs font-bold uppercase tracking-wider text-white transition hover:bg-white/15">
                            Reserve Dining Table
                        </a>
                        <a href="<?php echo e(route('experiences', ['tab' => 'activities'])); ?>" wire:navigate
                            class="rounded-full border border-brass-400/40 bg-brass-500/15 px-6 py-3 text-xs font-bold uppercase tracking-wider text-brass-200 transition hover:bg-brass-500/25">
                            Book Swimming Pool
                        </a>
                    </div>
                </div>

                <div class="grid gap-8 lg:grid-cols-12">
                    <div class="lg:col-span-7">
                        <div class="mb-4 flex items-center justify-between">
                            <h3 class="font-serif text-2xl text-white">Signature Kitchen &amp; Hostel Plates</h3>
                            <a href="<?php echo e(route('experiences', ['tab' => 'food'])); ?>" wire:navigate
                                class="text-xs font-semibold uppercase tracking-wider text-brass-300 hover:underline">Full
                                Menu &rarr;</a>
                        </div>
                        <div class="grid gap-4 sm:grid-cols-2">
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $featuredMenuItems; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $dIdx => $dish): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                                <?php
                                    $dishImg =
                                        $dish['image_url'] ??
                                        ($dish['image'] ??
                                            $sectionVisuals['dining_dishes'][
                                                $dIdx % count($sectionVisuals['dining_dishes'])
                                            ]);
                                ?>
                                <div
                                    class="hcn-ultra-card group overflow-hidden rounded-3xl border border-white/10 bg-white/[0.05] backdrop-blur-md">
                                    <div class="relative h-36 overflow-hidden bg-obsidian">
                                        <img src="<?php echo e($dishImg); ?>" alt="<?php echo e($dish['name']); ?>"
                                            onerror="this.onerror=null;this.src='/images/hospitality/culinary-thali-art.svg';"
                                            class="hcn-img-zoom h-full w-full object-cover">
                                        <div
                                            class="absolute inset-0 bg-gradient-to-t from-midnight via-midnight/25 to-transparent">
                                        </div>
                                        <span
                                            class="absolute top-3 left-3 rounded-full bg-midnight/85 px-2.5 py-0.5 text-[10px] font-bold uppercase tracking-wider text-brass-300 backdrop-blur-md">
                                            <?php echo e($dish['category_name'] ?? 'Signature'); ?> ·
                                            <?php echo e(strtoupper($dish['dietary_type'] ?? 'veg')); ?>

                                        </span>
                                        <span
                                            class="absolute bottom-3 right-3 rounded-xl bg-midnight/85 px-2.5 py-1 font-serif text-base font-bold text-white backdrop-blur-md">
                                            &#8377;<?php echo e(number_format((float) ($dish['price'] ?? 0))); ?>

                                        </span>
                                    </div>
                                    <div class="relative z-10 p-5">
                                        <h4 class="font-serif text-lg text-white"><?php echo e($dish['name']); ?></h4>
                                        <p class="mt-1 line-clamp-2 text-xs text-alabaster/70">
                                            <?php echo e($dish['description']); ?></p>
                                        <div
                                            class="mt-4 flex flex-wrap gap-1.5 text-[10px] font-medium text-emerald-300">
                                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!empty($dish['is_poolside_available']) || !empty($dish['poolside_delivery'])): ?>
                                                <span
                                                    class="rounded-full border border-emerald-400/30 bg-emerald-500/10 px-2 py-0.5">Poolside
                                                    Delivery</span>
                                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!empty($dish['is_hostel_special']) || !empty($dish['hostel_friendly'])): ?>
                                                <span
                                                    class="rounded-full border border-indigo-400/30 bg-indigo-500/10 px-2 py-0.5 text-indigo-200">Hostel
                                                    Pod Ready</span>
                                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                            <span
                                                class="rounded-full border border-white/15 px-2 py-0.5 text-alabaster/65">~<?php echo e($dish['prep_minutes'] ?? 20); ?>

                                                mins</span>
                                        </div>
                                    </div>
                                </div>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                        </div>
                    </div>

                    <div class="lg:col-span-5">
                        <div class="mb-4 flex items-center justify-between">
                            <h3 class="font-serif text-2xl text-white">Swimming Pool &amp; Activities</h3>
                            <a href="<?php echo e(route('experiences', ['tab' => 'activities'])); ?>" wire:navigate
                                class="text-xs font-semibold uppercase tracking-wider text-brass-300 hover:underline">Book
                                Pass &rarr;</a>
                        </div>
                        <div class="space-y-4">
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $featuredActivities; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $aIdx => $act): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                                <?php
                                    $actImg =
                                        $act['image_url'] ??
                                        ($act['image'] ??
                                            $sectionVisuals['activities'][
                                                $aIdx % count($sectionVisuals['activities'])
                                            ]);
                                ?>
                                <div
                                    class="hcn-ultra-card group flex gap-4 overflow-hidden rounded-3xl border border-brass-400/20 bg-gradient-to-br from-white/[0.08] to-white/[0.02] p-4 backdrop-blur-md">
                                    <img src="<?php echo e($actImg); ?>" alt="<?php echo e($act['name']); ?>"
                                        onerror="this.onerror=null;this.src='/images/hospitality/rooftop-infinity-pool.svg';"
                                        class="hcn-img-zoom h-24 w-24 shrink-0 rounded-2xl object-cover">
                                    <div class="relative z-10 flex flex-1 flex-col justify-between">
                                        <div class="flex items-start justify-between gap-2">
                                            <div>
                                                <div
                                                    class="text-[10px] font-bold uppercase tracking-widest text-brass-300">
                                                    <?php echo e(strtoupper(str_replace('_', ' ', $act['activity_type'] ?? ($act['category'] ?? 'activity')))); ?>

                                                    · <?php echo e($cleanTerm($act['property_code'] ?? '', 'BookingHai')); ?>

                                                </div>
                                                <h4 class="mt-0.5 font-serif text-lg text-white"><?php echo e($act['name']); ?>

                                                </h4>
                                            </div>
                                            <div class="text-right">
                                                <div class="font-serif text-xl font-bold text-brass-200">
                                                    &#8377;<?php echo e(number_format((float) ($act['price_per_person'] ?? 0))); ?>

                                                </div>
                                                <div class="text-[10px] text-alabaster/60">
                                                    <?php echo e($act['duration_minutes'] ?? 90); ?> mins</div>
                                            </div>
                                        </div>
                                        <p class="mt-1 line-clamp-2 text-xs text-alabaster/70">
                                            <?php echo e($act['description']); ?></p>
                                        <div
                                            class="mt-2 flex items-center justify-between text-[11px] text-alabaster/65">
                                            <span><?php echo e($act['operating_hours'] ?? ($act['schedule_hint'] ?? 'Daily Slots Available')); ?></span>
                                            <a href="<?php echo e(route('experiences', ['tab' => 'activities'])); ?>"
                                                wire:navigate
                                                class="font-semibold text-brass-300 hover:underline">Reserve &rarr;</a>
                                        </div>
                                    </div>
                                </div>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

    
    
    
    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($coupons->isNotEmpty()): ?>
        <section class="hcn-section-spacing">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <div class="hcn-section-head flex flex-wrap items-center justify-between gap-3">
                    <div>
                        <div class="bh-brand-chip mb-2">
                            <span class="bh-mini-icon-disc">
                                <img src="<?php echo e($bhLogoIcon); ?>" alt="BookingHai"
                                    class="h-full w-full object-contain">
                            </span>
                            <span>BookingHai Direct Privilege Ledger</span>
                        </div>
                        <h2 class="font-serif text-3xl font-bold text-obsidian">Active Direct Booking Vouchers</h2>
                    </div>
                    <a href="<?php echo e(route('offers')); ?>" wire:navigate
                        class="text-xs font-bold text-aurora-indigo hover:underline">View All BookingHai Offers &amp;
                        Corporate Tariffs &rarr;</a>
                </div>

                <div class="grid gap-5 md:grid-cols-3">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $coupons; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cIdx => $cp): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                        <?php
                            $cpImg =
                                $cp->property?->hero_image ??
                                ($cp->property?->gallery_json[0] ??
                                    (null ?? $sectionVisuals['coupons'][$cIdx % count($sectionVisuals['coupons'])]));
                        ?>
                        <div
                            class="glass-card hcn-ultra-card group flex flex-col justify-between overflow-hidden rounded-3xl border-brass/35">
                            <div class="relative h-28 overflow-hidden bg-obsidian">
                                <img src="<?php echo e($cpImg); ?>" alt="<?php echo e($cleanTerm($cp->name)); ?>"
                                    onerror="this.onerror=null;this.src='/images/hospitality/hero-sanctuary.svg';"
                                    class="hcn-img-zoom h-full w-full object-cover opacity-80">
                                <div
                                    class="absolute inset-0 bg-gradient-to-t from-midnight/90 via-midnight/35 to-transparent">
                                </div>
                                <span
                                    class="absolute top-3 right-3 flex h-7 w-7 items-center justify-center rounded-full bg-white p-1 shadow-md">
                                    <img src="<?php echo e($bhLogoIcon); ?>" alt="BookingHai"
                                        class="h-full w-full object-contain">
                                </span>
                                <div class="absolute inset-x-4 bottom-3 flex items-center justify-between gap-2">
                                    <span
                                        class="rounded-lg bg-gradient-to-r from-emerald-deep to-aurora-indigo px-3 py-1 font-mono text-xs font-bold tracking-wider text-white">
                                        <?php echo e($cp->code); ?>

                                    </span>
                                    <span
                                        class="rounded-full bg-midnight/75 px-3 py-0.5 font-mono text-xs font-bold text-brass-light backdrop-blur-md">
                                        <?php echo e($cp->discount_type === 'percent' ? number_format((float) $cp->discount_value, 0) . '% OFF' : '₹' . number_format((float) $cp->discount_value) . ' OFF'); ?>

                                    </span>
                                </div>
                            </div>

                            <div class="relative z-10 flex flex-1 flex-col justify-between p-5">
                                <div>
                                    <h3 class="font-serif text-lg font-bold text-obsidian">
                                        <?php echo e($cleanTerm($cp->name)); ?></h3>
                                    <p class="mt-1 text-xs text-charcoal/75">
                                        <?php echo e($cp->property ? $cleanTerm($cp->property->name) : 'Valid across all BookingHai Kolkata properties'); ?>

                                    </p>
                                </div>
                                <a href="<?php echo e(route('book', ['coupon' => $cp->code])); ?>" wire:navigate
                                    class="mt-4 inline-flex items-center gap-1 text-xs font-bold text-aurora-emerald transition group-hover:translate-x-1 hover:underline">
                                    <span>Apply <?php echo e($cp->code); ?> on BookingHai</span>
                                    <span>&rarr;</span>
                                </a>
                            </div>
                        </div>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                </div>
            </div>
        </section>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

    
    
    
    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!empty($seoBlogActive) && !empty($featuredBlogPosts)): ?>
        <section id="editorial-journal" class="hcn-section-spacing">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <div class="hcn-section-head flex flex-wrap items-end justify-between gap-4">
                    <div>
                        <p class="text-[11px] font-bold uppercase tracking-[0.24em] text-aurora-indigo">BookingHai
                            Journal &amp; City Stories</p>
                        <h2 class="mt-1 font-serif text-3xl font-bold text-obsidian sm:text-4xl">
                            From Our <span class="gradient-text-vivid">Kolkata Journal</span>
                        </h2>
                        <p class="mt-1 text-sm text-charcoal/75">Neighbourhood guides, culinary stories, medical travel
                            tips, and community conversations.</p>
                    </div>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(\Illuminate\Support\Facades\Route::has('blog.index')): ?>
                        <a href="<?php echo e(route('blog.index')); ?>" wire:navigate
                            class="rounded-full border border-obsidian/20 bg-white px-5 py-2.5 text-xs font-bold uppercase tracking-wider text-obsidian shadow-xs transition hover:border-aurora-indigo hover:text-aurora-indigo">
                            Read All Stories &rarr;
                        </a>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </div>

                <div class="grid gap-6 md:grid-cols-3">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $featuredBlogPosts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $post): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                        <article class="glass-card hcn-ultra-card group flex flex-col overflow-hidden rounded-3xl">
                            <div class="relative aspect-[16/10] overflow-hidden bg-obsidian">
                                <img src="<?php echo e($post['thumbnail_image'] ?? $post['featured_image'] ?: '/images/hospitality/hero-sanctuary.svg'); ?>"
                                    alt="<?php echo e($cleanTerm($post['title'])); ?>"
                                    onerror="this.onerror=null;this.src='/images/hospitality/hero-sanctuary.svg';"
                                    class="hcn-img-zoom h-full w-full object-cover">
                                <span
                                    class="absolute top-3.5 left-3.5 rounded-full bg-midnight/80 px-3 py-1 text-[10px] font-bold uppercase tracking-wider text-brass-light backdrop-blur-md">
                                    <?php echo e($post['category_name'] ?? 'Journal'); ?>

                                </span>
                            </div>
                            <div class="relative z-10 flex flex-1 flex-col justify-between p-6">
                                <div>
                                    <div class="flex items-center justify-between text-[11px] text-charcoal/60">
                                        <span><?php echo e($post['published_date'] ?? ''); ?> &middot;
                                            <?php echo e($post['reading_minutes'] ?? 4); ?> min read</span>
                                        <span class="font-mono">💬 <?php echo e($post['comments_count'] ?? 0); ?> &middot; ♥
                                            <?php echo e($post['likes_count'] ?? 0); ?></span>
                                    </div>
                                    <h3
                                        class="mt-2 font-serif text-xl font-bold text-obsidian transition group-hover:text-aurora-indigo">
                                        <?php echo e($cleanTerm($post['title'])); ?>

                                    </h3>
                                    <p class="mt-2 line-clamp-3 text-xs leading-relaxed text-charcoal/75">
                                        <?php echo e($cleanTerm($post['excerpt'])); ?></p>
                                </div>
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(\Illuminate\Support\Facades\Route::has('blog.show')): ?>
                                    <a href="<?php echo e(route('blog.show', $post['slug'])); ?>" wire:navigate
                                        class="mt-5 inline-flex items-center gap-1.5 text-xs font-bold text-aurora-indigo hover:underline">
                                        Read Story &amp; Comments &rarr;
                                    </a>
                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            </div>
                        </article>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                </div>
            </div>
        </section>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

    
    
    
    <section class="hcn-section-spacing relative overflow-hidden">
        <div class="pointer-events-none absolute inset-0">
            <img src="https://images.unsplash.com/photo-1571679654681-ba01b9e1e117?auto=format&fit=crop&w=1920&q=80"
                srcset="https://images.unsplash.com/photo-1571679654681-ba01b9e1e117?auto=format&fit=crop&w=640&q=75 640w,
             https://images.unsplash.com/photo-1571679654681-ba01b9e1e117?auto=format&fit=crop&w=1280&q=80 1280w,
             https://images.unsplash.com/photo-1571679654681-ba01b9e1e117?auto=format&fit=crop&w=1920&q=80 1920w"
                sizes="100vw" alt="Kolkata Sunset Skyline and Riverfront" loading="lazy"
                onerror="this.onerror=null;this.src='/images/kolkata/kolkata-skyline.jpg';"
                class="h-full w-full object-cover" style="object-position: center; opacity: 0.58;">
            
        </div>
        <div class="relative z-10 mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="grid items-start gap-8 lg:grid-cols-12">
                <div class="lg:col-span-5">
                    <div class="glass-card hcn-ultra-card overflow-hidden rounded-3xl">
                        <div class="relative h-80 overflow-hidden bg-obsidian">
                            <img src="/images/hospitality/concierge-welcome.svg"
                                alt="BookingHai 24x7 Concierge & GST Billing Assistance"
                                onerror="this.onerror=null;this.src='/images/hospitality/kolkata-heritage-lounge.svg';"
                                class="hcn-kenburns h-full w-full object-cover">
                            <div
                                class="absolute inset-0 bg-gradient-to-t from-midnight via-midnight/35 to-transparent">
                            </div>
                            <span class="bh-wordmark-badge absolute top-4 left-4">
                                <img src="<?php echo e($bhLogoFull); ?>" alt="BookingHai"
                                    style="height: 20px; width: auto; object-fit: contain;">
                            </span>
                            <div class="absolute inset-x-6 bottom-6 text-white">
                                <span
                                    class="rounded-full border border-white/20 bg-midnight/75 px-3 py-1 text-[10px] font-bold uppercase tracking-widest text-brass-light backdrop-blur-md">
                                    BookingHai Clarity Before Arrival
                                </span>
                                <h2 class="mt-3 font-serif text-3xl font-bold">Essential Stays &amp; Billing Questions
                                </h2>
                                <p class="mt-1.5 text-xs leading-relaxed text-alabaster/80">
                                    Transparent SAC 996311 GST slabs, 30-minute lock protection, early check-in
                                    policies, and hospital family desk support.
                                </p>
                            </div>
                        </div>
                        <div class="relative z-10 flex items-center justify-between bg-white/90 px-6 py-4">
                            <span class="text-xs font-semibold text-obsidian">Need custom corporate or medical
                                stays?</span>
                            <a href="<?php echo e(route('faq')); ?>" wire:navigate
                                class="rounded-full border border-sandstone bg-linen px-4 py-2 text-xs font-bold text-aurora-indigo transition hover:border-aurora-indigo">
                                Full FAQ Centre &rarr;
                            </a>
                        </div>
                    </div>
                </div>

                <div class="space-y-3 lg:col-span-7">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $cmsFaqs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $fIdx => $faq): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                        <div class="glass-card hcn-ultra-card overflow-hidden rounded-2xl">
                            <button type="button" wire:click="toggleFaq(<?php echo e($fIdx); ?>)"
                                class="relative z-10 flex w-full items-center justify-between gap-4 px-6 py-4 text-left">
                                <div>
                                    <span
                                        class="text-[10px] font-bold uppercase tracking-wider text-aurora-emerald"><?php echo e($cleanTerm($faq['category'] ?? 'General')); ?></span>
                                    <p class="font-serif text-lg font-bold text-obsidian">
                                        <?php echo e($cleanTerm($faq['q'] ?? '')); ?></p>
                                </div>
                                <span
                                    class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full border border-sandstone bg-white font-mono text-base font-bold text-aurora-indigo transition duration-300 <?php echo e($openFaqIndex === $fIdx ? 'rotate-180 bg-aurora-indigo/10' : ''); ?>">
                                    <?php echo e($openFaqIndex === $fIdx ? '−' : '+'); ?>

                                </span>
                            </button>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($openFaqIndex === $fIdx): ?>
                                <div
                                    class="relative z-10 border-t border-sandstone/70 bg-white/80 px-6 py-4 text-xs leading-relaxed text-charcoal/85">
                                    <?php echo e($cleanTerm($faq['a'] ?? '')); ?>

                                </div>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </div>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                </div>
            </div>
        </div>
    </section>

    
    
    
    <section class="hcn-cta-bottom-section">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div
                class="aurora-hero-mesh hcn-conic-frame hcn-ultra-card relative overflow-hidden rounded-3xl p-8 text-alabaster shadow-2xl sm:p-12">
                <img src="/images/kolkata/howrah-bridge.jpg" alt=""
                    class="hcn-kenburns pointer-events-none absolute inset-0 h-full w-full object-cover"
                    style="opacity: 0.22;">
                <div
                    class="pointer-events-none absolute inset-0 bg-gradient-to-r from-midnight via-midnight/90 to-midnight/75">
                </div>
                <div
                    class="aurora-orb pointer-events-none absolute -right-16 -top-16 h-64 w-64 rounded-full bg-aurora-emerald/35">
                </div>

                <div class="relative z-10 grid items-center gap-8 lg:grid-cols-12">
                    <div class="lg:col-span-7">
                        <div class="mb-3 inline-flex items-center gap-3">
                            <span class="bh-wordmark-badge">
                                <img src="<?php echo e($bhLogoFull); ?>" alt="BookingHai"
                                    style="height: 22px; width: auto; object-fit: contain;">
                            </span>
                            <span class="text-[11px] font-bold uppercase tracking-[0.22em] text-brass-light">
                                Direct Hold &amp; 24×7 Desk
                            </span>
                        </div>
                        <h2 class="mt-1 font-serif text-3xl font-bold text-white sm:text-4xl">
                            Ready to Lock Your Kolkata Suite or Capsule Pod on <span
                                class="bh-text-shimmer">BookingHai</span>?
                        </h2>
                        <p class="mt-2 max-w-xl text-sm text-alabaster/80">
                            Enjoy instant database-locked reservations, SAC 996311 GST corporate invoices, and bespoke
                            hospital &amp; team stay coordination across all BookingHai Kolkata properties.
                        </p>
                        <div class="mt-6 flex flex-wrap gap-3">
                            <a href="<?php echo e(route('book')); ?>" wire:navigate data-magnetic
                                class="btn-aurora-gold bh-btn-shine rounded-full px-7 py-3.5 text-xs font-bold uppercase tracking-widest">
                                Book Live on BookingHai &rarr;
                            </a>
                            <a href="<?php echo e(route('contact')); ?>" wire:navigate data-magnetic
                                class="glass-card-dark rounded-full px-7 py-3.5 text-xs font-bold uppercase tracking-widest text-white transition hover:border-white/40 hover:bg-white/10">
                                Corporate &amp; Family Desk
                            </a>
                        </div>
                    </div>

                    <div class="grid grid-cols-3 gap-3 lg:col-span-5">
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = array_slice(array_merge($propertyPhotoPool, $sectionVisuals['hero_thumbs']), 0, 3); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cIdx => $colImg): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                            <div
                                class="<?php echo e($cIdx === 1 ? 'hcn-levitate-delayed' : 'hcn-levitate'); ?> overflow-hidden rounded-2xl border border-white/25 shadow-xl">
                                <img src="<?php echo e($colImg); ?>" alt="BookingHai Kolkata Property"
                                    onerror="this.onerror=null;this.src='/images/hospitality/hero-sanctuary.svg';"
                                    class="hcn-img-zoom h-32 w-full object-cover sm:h-36">
                            </div>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </section>

    
    
    
    <div x-show="mobileSearchOpen" x-transition.opacity x-cloak style="display: none;" class="bh-mobile-search-sheet"
        @click.self="mobileSearchOpen = false">
        <div class="bh-mobile-search-panel" @click.stop>
            <div class="mb-4 flex items-center justify-between">
                <div class="flex items-center gap-2">
                    <span class="bh-mini-icon-disc">
                        <img src="<?php echo e($bhLogoIcon); ?>" alt="BookingHai" class="h-full w-full object-contain">
                    </span>
                    <span class="text-xs font-bold uppercase tracking-widest text-brass-light">Search Live Rooms</span>
                </div>
                <button type="button" @click="mobileSearchOpen = false"
                    class="flex h-8 w-8 items-center justify-center rounded-full border border-white/20 text-xs text-white">
                    ✕
                </button>
            </div>

            <form wire:submit="searchAvailability" class="space-y-3">
                <div class="relative" x-data="{
                    open: false,
                    items: <?php echo \Illuminate\Support\Js::from($searchablePropertyItems)->toHtml() ?>,
                    get filteredItems() {
                        const q = ($wire.searchKeyword || '').toLowerCase().trim();
                        if (!q) return this.items;
                        const matches = this.items.filter(i =>
                            i.name.toLowerCase().includes(q) ||
                            i.area.toLowerCase().includes(q) ||
                            i.type.toLowerCase().includes(q)
                        );
                        return matches.length > 0 ? matches : this.items;
                    },
                    get hasExactMatch() {
                        const q = ($wire.searchKeyword || '').toLowerCase().trim();
                        if (!q) return true;
                        return this.items.some(i =>
                            i.name.toLowerCase().includes(q) ||
                            i.area.toLowerCase().includes(q) ||
                            i.type.toLowerCase().includes(q)
                        );
                    }
                }" @click.outside="open = false">
                    <label
                        class="flex items-center gap-1.5 text-[10px] font-bold uppercase tracking-widest text-brass-light">
                        <img src="<?php echo e($bhLogoIcon); ?>" alt=""
                            style="width: 13px; height: 13px; object-fit: contain;"
                            class="rounded-xs bg-white p-[1px]">
                        <span>BookingHai Property / Search</span>
                    </label>

                    <div class="relative mt-1.5">
                        <span class="hcn-search-icon-left">
                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M21 21l-4.35-4.35m1.85-5.15a7 7 0 11-14 0 7 7 0 0114 0z" />
                            </svg>
                        </span>

                        <input type="text" wire:model.live.debounce.250ms="searchKeyword" @focus="open = true"
                            @input="open = true; if ($wire.searchProperty !== '') { $wire.set('searchProperty', ''); }"
                            placeholder="All Kolkata Properties (or search...)"
                            class="hcn-dark-field hcn-search-input">

                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($searchKeyword !== '' || $searchProperty !== ''): ?>
                            <button type="button" wire:click="clearPropertySearch" @click="open = false"
                                title="Clear search" class="hcn-search-action-right">
                                ✕
                            </button>
                        <?php else: ?>
                            <button type="button" @click="open = !open" aria-label="Toggle property dropdown"
                                class="hcn-search-action-right">
                                <svg class="h-4 w-4 transition-transform" :class="open ? 'rotate-180' : ''"
                                    fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M19 9l-7 7-7-7" />
                                </svg>
                            </button>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                        
                        <div x-show="open" x-transition x-cloak style="display: none; max-height: 14rem;"
                            class="hcn-search-dropdown hcn-inner-scroll">
                            <button type="button" wire:click="selectPropertyOption('', '')" @click="open = false"
                                class="hcn-search-item justify-between"
                                style="<?php echo e($searchProperty === '' ? 'background-color: rgba(16, 185, 129, 0.16);' : ''); ?>">
                                <span class="flex items-center gap-2 text-xs font-bold text-white">
                                    <span class="bh-mini-icon-disc">
                                        <img src="<?php echo e($bhLogoIcon); ?>" alt=""
                                            class="h-full w-full object-contain">
                                    </span>
                                    <span>All BookingHai Properties</span>
                                </span>
                                <span
                                    class="rounded-full border border-emerald-400/35 bg-emerald-500/15 px-2.5 py-0.5 text-[10px] font-bold text-emerald-300">
                                    <?php echo e(count($searchablePropertyItems)); ?> Live
                                </span>
                            </button>

                            <template x-if="!hasExactMatch">
                                <div
                                    class="my-1.5 rounded-xl border border-white/15 bg-white/5 px-3 py-1.5 text-[11px] text-brass-light">
                                    No exact title match — showing all existing BookingHai properties:
                                </div>
                            </template>

                            <div class="mt-1 space-y-1">
                                <template x-for="item in filteredItems" :key="item.slug">
                                    <button type="button"
                                        @click="$wire.selectPropertyOption(item.slug, item.name + ' (' + item.area + ')'); open = false"
                                        class="hcn-search-item">
                                        <img :src="item.image" alt=""
                                            onerror="this.onerror=null;this.src='/images/hospitality/hero-sanctuary.svg';"
                                            class="hcn-search-thumb">
                                        <div class="min-w-0 flex-1">
                                            <div class="truncate text-xs font-semibold text-white" x-text="item.name">
                                            </div>
                                            
                                        </div>
                                        <span class="text-[10px] font-bold text-aurora-emerald">Select &rarr;</span>
                                    </button>
                                </template>
                            </div>
                        </div>
                    </div>
                </div>

                <div>
                    <label class="block text-[10px] font-bold uppercase tracking-widest text-brass-light">Stay
                        Type</label>
                    <select wire:model.live="stayMode"
                        class="hcn-dark-field hcn-clean-select mt-1 w-full px-3 py-2.5">
                        <option value="all">Suites &amp; Pods</option>
                        <option value="room">Private Suites</option>
                        <option value="bed">Hostel Capsule Pods</option>
                    </select>
                </div>

                <div class="grid grid-cols-2 gap-2.5">
                    <div>
                        <label
                            class="block text-[10px] font-bold uppercase tracking-widest text-brass-light">Check-In</label>
                        <input type="date" wire:model="checkIn" class="hcn-dark-field mt-1 w-full px-3 py-2">
                    </div>
                    <div>
                        <label
                            class="block text-[10px] font-bold uppercase tracking-widest text-brass-light">Check-Out</label>
                        <input type="date" wire:model="checkOut" class="hcn-dark-field mt-1 w-full px-3 py-2">
                    </div>
                </div>

                <button type="submit" @click="mobileSearchOpen = false"
                    class="btn-aurora bh-btn-shine mt-2 w-full rounded-xl px-5 py-3 text-xs font-bold uppercase tracking-widest text-white shadow-lg">
                    Check Live Rooms &rarr;
                </button>
            </form>
        </div>
    </div>

    
    
    
    <nav class="bh-mobile-bottom-nav hidden" aria-label="Mobile Quick Navigation">
        <div class="bh-mobile-nav-grid">
            
            <a href="<?php echo e(route('home')); ?>" wire:navigate class="bh-mobile-nav-item is-active">
                <svg width="21" height="21" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                    stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M3 10.5L12 3l9 7.5" />
                    <path d="M5 9.5V20a1 1 0 0 0 1 1h4v-6h4v6h4a1 1 0 0 0 1-1V9.5" />
                </svg>
                <span>Home</span>
            </a>

            
            <button type="button" @click="mobileSearchOpen = true" class="bh-mobile-nav-item">
                <svg width="21" height="21" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                    stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <circle cx="11" cy="11" r="7" />
                    <path d="M21 21l-4.35-4.35" />
                </svg>
                <span>Search</span>
            </button>

            
            <a href="<?php echo e(route('book')); ?>" wire:navigate class="bh-mobile-nav-center"
                aria-label="BookingHai Direct Book">
                <span class="bh-mobile-nav-orb">
                    <span class="bh-mobile-nav-orb-inner">
                        <img src="<?php echo e($bhLogoIcon); ?>" alt="BookingHai" class="h-full w-full object-contain">
                    </span>
                </span>
                <span>BOOK NOW</span>
            </a>

            
            <a href="<?php echo e(route('properties.index')); ?>" wire:navigate class="bh-mobile-nav-item">
                <svg width="21" height="21" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                    stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M4 21V7a2 2 0 0 1 2-2h7a2 2 0 0 1 2 2v14" />
                    <path d="M15 11h3a2 2 0 0 1 2 2v8" />
                    <path d="M2 21h20" />
                    <path d="M8 9h2M8 13h2M8 17h2" />
                </svg>
                <span>Property</span>
            </a>

            
            <a href="<?php echo e(route('contact')); ?>" wire:navigate class="bh-mobile-nav-item">
                <svg width="21" height="21" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                    stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M21 15a2 2 0 0 1-2 2H8l-4 4V5a2 2 0 0 1 2-2h13a2 2 0 0 1 2 2z" />
                </svg>
                <span>Contact</span>
            </a>
        </div>
    </nav>
</div>
<?php /**PATH C:\abhi_workspace\hcn_new1\hcn\resources\views/livewire/public-site/home-page.blade.php ENDPATH**/ ?>