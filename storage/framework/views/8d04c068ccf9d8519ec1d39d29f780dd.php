<?php
    $cmsService = app(\App\Services\CmsContentService::class);
    $seoService = app(\App\Services\SeoService::class);
    $themeService = app(\App\Services\ThemeManagerService::class);
    $globalBar = $cmsService->getSection('global_bar');
    $seo = $seoService->resolveMeta($title ?? null, $metaDescription ?? null);
    $isHeroPage = request()->routeIs('home');
    $navProperties = \App\Models\Property::query()
        ->active()
        ->orderByDesc('is_featured')
        ->get(['id', 'name', 'slug', 'area', 'type', 'inventory_mode']);
    $org = \App\Models\Organization::query()->first();
    $publicTheme = $themeService->getTheme($org?->id);
    $brandTheme = $publicTheme['brand'];

    // Auto-resolve exact filename casing (.PNG vs .png) on both Windows & Linux
    $primaryLogoWithName = file_exists(public_path('images/logo_with_name_light.PNG'))
        ? asset('images/logo_with_name_light.PNG')
        : asset('images/logo_with_name_light.png');

    $primaryLogoIcon = file_exists(public_path('images/logo_without_name_light.png'))
        ? asset('images/logo_without_name_light.png')
        : asset('images/logo_without_name_light.PNG');

    $globalFavicon = $primaryLogoIcon;

    $modManager = app(\App\Services\ModuleManagerService::class);
    $diningModuleActive = $modManager->isActive(
        \App\Services\ModuleManagerService::MODULE_DINING_ACTIVITIES,
        $org?->id,
    );
    $seoBlogModuleActive = $modManager->isActive(\App\Services\ModuleManagerService::MODULE_SEO_BLOG, $org?->id);

    $cleanBrandText = fn(?string $txt = null, string $default = '') => str_ireplace(
        [
            'HCN Hospitality',
            'HCN Guest House Pvt. Ltd.',
            'HCN Group',
            'Sanctuaries',
            'sanctuaries',
            'Sanctuary',
            'sanctuary',
        ],
        ['BookingHai', 'BookingHai Hospitality', 'BookingHai', 'Properties', 'properties', 'Property', 'property'],
        (string) ($txt ?: $default),
    );

    // Server-side active route resolver (covers index + nested detail routes)
    $currentNavKey = match (true) {
        request()->routeIs('home') => 'home',
        request()->routeIs('properties.*') || request()->is('properties*') => 'properties',
        request()->routeIs('offers*') || request()->is('offers*', 'packages*') => 'offers',
        request()->routeIs('experiences*') || request()->is('experiences*', 'dining*') => 'experiences',
        request()->routeIs('blog.*') || request()->is('journal*', 'blog*') => 'blog',
        request()->routeIs('about*') || request()->is('about*') => 'about',
        request()->routeIs('faq*') || request()->is('faq*') => 'faq',
        request()->routeIs('contact*') || request()->is('contact*') => 'contact',
        request()->routeIs('book*') || request()->is('book*') => 'book',
        request()->routeIs('guest.portal*') || request()->is('guest/portal*') => 'guest.portal',
        request()->routeIs('guest.login*') || request()->is('guest/login*') => 'guest.login',
        request()->routeIs('register*') || request()->is('register*') => 'register',
        default => '',
    };

    $googleFontsHref = $themeService->googleFontsUrl($org?->id);
?>
<!DOCTYPE html>
<html lang="<?php echo e(str_replace('_', '-', app()->getLocale())); ?>" class="scroll-smooth">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="icon" type="image/png" href="<?php echo e($globalFavicon); ?>">
    <link rel="apple-touch-icon" href="<?php echo e($globalFavicon); ?>">
    <link rel="preload" as="image" href="<?php echo e($primaryLogoWithName); ?>" fetchpriority="high">

    <title><?php echo e($cleanBrandText($seo['title'] ?? null, 'BookingHai | Luxury Properties, Suites & Boutique Hostels in Kolkata')); ?></title>
    <meta name="description" content="<?php echo e($cleanBrandText($seo['description'] ?? null)); ?>">
    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!empty($seo['keywords'])): ?>
        <meta name="keywords" content="<?php echo e($seo['keywords']); ?>">
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
    <meta name="robots" content="<?php echo e($seo['robots'] ?? 'index, follow'); ?>">
    <link rel="canonical" href="<?php echo e($seo['canonical'] ?? url()->current()); ?>">

    
    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!empty($seo['google_verification'])): ?>
        <meta name="google-site-verification" content="<?php echo e($seo['google_verification']); ?>">
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!empty($seo['bing_verification'])): ?>
        <meta name="msvalidate.01" content="<?php echo e($seo['bing_verification']); ?>">
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

    
    <meta property="og:site_name" content="BookingHai">
    <meta property="og:title" content="<?php echo e($cleanBrandText($seo['og_title'] ?? null)); ?>">
    <meta property="og:description" content="<?php echo e($cleanBrandText($seo['og_description'] ?? null)); ?>">
    <meta property="og:type" content="<?php echo e($seo['og_type'] ?? 'website'); ?>">
    <meta property="og:url" content="<?php echo e($seo['canonical'] ?? url()->current()); ?>">
    <meta property="og:image" content="<?php echo e(!empty($seo['og_image']) ? $seo['og_image'] : $primaryLogoWithName); ?>">
    <meta name="twitter:card" content="<?php echo e($seo['twitter_card'] ?? 'summary_large_image'); ?>">
    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!empty($seo['twitter_site'])): ?>
        <meta name="twitter:site" content="<?php echo e($seo['twitter_site']); ?>">
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
    <meta name="twitter:title" content="<?php echo e($cleanBrandText($seo['og_title'] ?? null)); ?>">
    <meta name="twitter:description" content="<?php echo e($cleanBrandText($seo['og_description'] ?? null)); ?>">
    <meta name="twitter:image" content="<?php echo e(!empty($seo['og_image']) ? $seo['og_image'] : $primaryLogoWithName); ?>">

    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = ($seo['json_ld_blocks'] ?? []); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $ldBlock): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
        <script type="application/ld+json"><?php echo json_encode($ldBlock, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT); ?></script>
    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>

    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!empty($seo['google_analytics_id'])): ?>
        <script async src="https://www.googletagmanager.com/gtag/js?id=<?php echo e(e($seo['google_analytics_id'])); ?>"></script>
        <script>
            window.dataLayer = window.dataLayer || [];

            function gtag() {
                dataLayer.push(arguments);
            }
            gtag('js', new Date());
            gtag('config', '<?php echo e(e($seo['google_analytics_id'])); ?>');
        </script>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

    
    <script type="speculationrules">
        {
            "prefetch": [{
                "where": {
                    "and": [
                        { "href_matches": "/*" },
                        { "not": { "href_matches": "/logout*" } },
                        { "not": { "href_matches": "/admin*" } },
                        { "not": { "selector_matches": "[target=_blank]" } }
                    ]
                },
                "eagerness": "moderate"
            }]
        }
    </script>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="preload" as="style" href="<?php echo e($googleFontsHref); ?>">
    <link href="<?php echo e($googleFontsHref); ?>" rel="stylesheet">

    <?php echo \Livewire\Mechanisms\FrontendAssets\FrontendAssets::styles(); ?>

    <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/js/app.js']); ?>
    <style id="hcn-dynamic-public-theme">
        <?php echo $themeService->renderPublicCssVariables($org?->id); ?>

    </style>

    
    <style id="hcn-app-ui-overrides">
        /* 1. Zero-Space Overlay App Scrollbar */
        html,
        body {
            scrollbar-width: none !important;
            -ms-overflow-style: none !important;
        }

        html::-webkit-scrollbar,
        body::-webkit-scrollbar {
            width: 0 !important;
            height: 0 !important;
            display: none !important;
            background: transparent !important;
        }

        .hcn-inner-scroll {
            scrollbar-width: thin;
            scrollbar-color: rgba(16, 185, 129, 0.65) transparent;
        }

        .hcn-inner-scroll::-webkit-scrollbar {
            width: 4px;
            height: 4px;
            background: transparent !important;
        }

        .hcn-inner-scroll::-webkit-scrollbar-track {
            background: transparent !important;
        }

        .hcn-inner-scroll::-webkit-scrollbar-thumb {
            background: rgba(16, 185, 129, 0.65);
            border-radius: 9999px;
        }

        #hcn-overlay-thumb {
            position: fixed;
            top: 0;
            right: 4px;
            width: 5px;
            height: 64px;
            border-radius: 9999px;
            background: linear-gradient(180deg, #ff9900 0%, #0052cc 55%, #10b981 100%);
            box-shadow: 0 2px 10px rgba(10, 18, 36, 0.35);
            z-index: 9999;
            opacity: 0;
            cursor: grab;
            transition: opacity 0.28s ease, width 0.2s ease;
            will-change: transform, opacity;
        }

        #hcn-overlay-thumb.is-visible,
        #hcn-overlay-thumb:hover,
        #hcn-overlay-thumb.is-dragging {
            opacity: 0.92;
        }

        #hcn-overlay-thumb:hover,
        #hcn-overlay-thumb.is-dragging {
            width: 7px;
        }

        /* 2. Header Animations & Low-Transparency Solid Sticky Surfaces */
        @keyframes bhHeaderEntrance {
            0% {
                opacity: 0;
                transform: translate3d(0, -14px, 0);
            }

            100% {
                opacity: 1;
                transform: translate3d(0, 0, 0);
            }
        }

        @keyframes bhBorderFlow {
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

        @keyframes bhLogoSheen {
            0% {
                transform: translateX(-140%) skewX(-20deg);
            }

            100% {
                transform: translateX(240%) skewX(-20deg);
            }
        }

        @keyframes bhCtaBeam {
            0% {
                transform: translateX(-170%) skewX(-22deg);
            }

            42%,
            100% {
                transform: translateX(260%) skewX(-22deg);
            }
        }

        @keyframes bhActiveDotPulse {
            0%,
            100% {
                transform: scale(1);
                box-shadow: 0 0 0 0 rgba(255, 153, 0, 0.55);
            }

            50% {
                transform: scale(1.18);
                box-shadow: 0 0 0 4px rgba(255, 153, 0, 0);
            }
        }

        .bh-header-shell {
            animation: bhHeaderEntrance 0.42s cubic-bezier(0.22, 1, 0.36, 1) both;
            will-change: transform;
        }

        /* Top Dark Hero Header — Low Transparency (94% Solid) */
        .bh-nav-top-dark {
            position: relative;
            background: rgba(8, 14, 28, 0.94) !important;
            backdrop-filter: blur(22px) saturate(175%) !important;
            -webkit-backdrop-filter: blur(22px) saturate(175%) !important;
            border-bottom: 1px solid rgba(255, 255, 255, 0.12) !important;
            box-shadow: 0 12px 34px -10px rgba(0, 0, 0, 0.55) !important;
            color: #f8fafc !important;
            transition: background-color 0.28s ease, box-shadow 0.28s ease;
        }

        /* Sticky Scrolled Header — Crisp 97% Solid Surface (Zero Bleed-Through) */
        .bh-nav-sticky-solid {
            position: relative;
            background: rgba(255, 255, 255, 0.97) !important;
            backdrop-filter: blur(24px) saturate(190%) !important;
            -webkit-backdrop-filter: blur(24px) saturate(190%) !important;
            border-bottom: 1px solid rgba(15, 23, 42, 0.09) !important;
            box-shadow: 0 16px 38px -12px rgba(10, 18, 36, 0.15) !important;
            color: #0b1220 !important;
            transition: background-color 0.28s ease, box-shadow 0.28s ease;
        }

        /* Animated Aurora Laser Line Under Sticky Header */
        .bh-nav-top-dark::after,
        .bh-nav-sticky-solid::after {
            content: "";
            position: absolute;
            left: 0;
            right: 0;
            bottom: -1px;
            height: 2px;
            background: linear-gradient(90deg, #ff9900, #0052cc, #10b981, #ff9900);
            background-size: 260% 100%;
            animation: bhBorderFlow 7s ease infinite;
            opacity: 0.88;
            pointer-events: none;
        }

        /* Announcement Bar — Solid Rich Dark Surface */
        .bh-announcement-solid {
            background: linear-gradient(90deg, #070d1b 0%, #0d1b36 50%, #070d1b 100%) !important;
            border-bottom: 1px solid rgba(255, 255, 255, 0.12);
        }

        /* 3. Explicit Header Logo Display + Active Home Ring */
        .bh-logo-pill-dark,
        .bh-logo-pill-light {
            position: relative;
            overflow: hidden;
            display: inline-flex !important;
            align-items: center !important;
            justify-content: center !important;
            border-radius: 0.85rem;
            transition: transform 0.28s cubic-bezier(0.22, 1, 0.36, 1), box-shadow 0.28s ease;
        }

        .bh-logo-pill-dark {
            background: #ffffff !important;
            padding: 0.38rem 0.85rem !important;
            box-shadow: 0 8px 24px rgba(0, 0, 0, 0.36), 0 0 0 1px rgba(255, 255, 255, 0.5);
        }

        .bh-logo-pill-light {
            background: #ffffff !important;
            padding: 0.32rem 0.72rem !important;
            box-shadow: 0 4px 14px rgba(10, 18, 36, 0.08), 0 0 0 1px rgba(15, 23, 42, 0.08);
        }

        .bh-logo-pill-light.is-home-active {
            box-shadow: 0 6px 18px rgba(0, 82, 204, 0.16), 0 0 0 1.5px rgba(255, 153, 0, 0.55);
        }

        .bh-logo-pill-dark:hover,
        .bh-logo-pill-light:hover {
            transform: translateY(-1px) scale(1.025);
        }

        .bh-logo-pill-dark::after,
        .bh-logo-pill-light::after {
            content: "";
            position: absolute;
            inset: 0;
            width: 50%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.78), transparent);
            transform: translateX(-160%) skewX(-20deg);
            pointer-events: none;
        }

        .bh-logo-pill-dark:hover::after,
        .bh-logo-pill-light:hover::after {
            animation: bhLogoSheen 0.85s cubic-bezier(0.22, 1, 0.36, 1);
        }

        .bh-logo-desktop {
            display: none !important;
            height: 36px !important;
            width: auto !important;
            max-width: 210px !important;
            object-fit: contain !important;
        }

        .bh-logo-mobile {
            display: block !important;
            height: 32px !important;
            width: 32px !important;
            object-fit: contain !important;
        }

        @media (min-width: 540px) {
            .bh-logo-desktop {
                display: block !important;
            }

            .bh-logo-mobile {
                display: none !important;
            }
        }

        /* 4. Ultra-Premium Desktop Navigation Links & Active Capsule Indicator */
        .bh-desktop-nav {
            display: none;
            align-items: center;
            gap: 0.25rem;
        }

        @media (min-width: 1024px) {
            .bh-desktop-nav {
                display: flex !important;
            }
        }

        @media (min-width: 1280px) {
            .bh-desktop-nav {
                gap: 0.45rem;
            }
        }

        .bh-nav-link {
            position: relative;
            display: inline-flex;
            align-items: center;
            gap: 0.38rem;
            padding: 0.46rem 0.78rem;
            border-radius: 9999px;
            font-size: 0.84rem;
            font-weight: 600;
            white-space: nowrap;
            transition:
                color 0.22s ease,
                background-color 0.22s ease,
                box-shadow 0.24s ease,
                transform 0.22s cubic-bezier(0.22, 1, 0.36, 1);
        }

        @media (min-width: 1280px) {
            .bh-nav-link {
                padding: 0.48rem 0.92rem;
                font-size: 0.875rem;
            }
        }

        .bh-nav-link::after {
            content: "";
            position: absolute;
            left: 0.78rem;
            right: 0.78rem;
            bottom: 0.18rem;
            height: 2.2px;
            border-radius: 9999px;
            background: linear-gradient(90deg, #ff9900 0%, #0052cc 55%, #10b981 100%);
            transform: scaleX(0);
            transform-origin: center;
            transition: transform 0.26s cubic-bezier(0.22, 1, 0.36, 1);
        }

        .bh-nav-link:hover {
            transform: translateY(-1px);
        }

        .bh-nav-sticky-solid .bh-nav-link:hover {
            background: rgba(15, 23, 42, 0.045);
            color: #0052cc;
        }

        .bh-nav-top-dark .bh-nav-link:hover {
            background: rgba(255, 255, 255, 0.085);
            color: #ffffff;
        }

        .bh-nav-link:hover::after {
            transform: scaleX(0.65);
        }

        /* Active Link State on Light Solid Header */
        .bh-nav-sticky-solid .bh-nav-link.is-active {
            background: linear-gradient(135deg, rgba(0, 82, 204, 0.095) 0%, rgba(255, 153, 0, 0.11) 100%) !important;
            color: #0041a8 !important;
            font-weight: 800 !important;
            box-shadow:
                inset 0 0 0 1px rgba(0, 82, 204, 0.22),
                0 6px 16px -6px rgba(0, 82, 204, 0.24);
        }

        /* Active Link State on Dark Hero Header */
        .bh-nav-top-dark .bh-nav-link.is-active {
            background: linear-gradient(135deg, rgba(255, 153, 0, 0.20) 0%, rgba(16, 185, 129, 0.18) 100%) !important;
            color: #ffffff !important;
            font-weight: 800 !important;
            box-shadow:
                inset 0 0 0 1px rgba(232, 202, 130, 0.45),
                0 8px 20px -6px rgba(0, 0, 0, 0.5);
        }

        .bh-nav-link.is-active::after {
            transform: scaleX(1) !important;
        }

        /* Live Glowing Jewel Dot Inside Active Nav Item */
        .bh-nav-dot {
            width: 0;
            height: 6px;
            border-radius: 9999px;
            background: linear-gradient(135deg, #ff9900, #10b981);
            opacity: 0;
            transform: scale(0);
            transition: width 0.22s ease, opacity 0.22s ease, transform 0.22s ease;
            flex-shrink: 0;
        }

        .bh-nav-link.is-active .bh-nav-dot {
            width: 6px;
            opacity: 1;
            transform: scale(1);
            animation: bhActiveDotPulse 2.4s ease-in-out infinite;
        }

        /* Reserve Stay CTA Specular Beam & Active Ring */
        .bh-reserve-cta {
            position: relative;
            overflow: hidden;
            transition: transform 0.26s cubic-bezier(0.22, 1, 0.36, 1), box-shadow 0.26s ease;
        }

        .bh-reserve-cta::after {
            content: "";
            position: absolute;
            inset: 0;
            width: 44%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.42), transparent);
            transform: translateX(-170%) skewX(-22deg);
            animation: bhCtaBeam 4.2s cubic-bezier(0.22, 1, 0.36, 1) infinite;
            pointer-events: none;
        }

        .bh-reserve-cta.is-active {
            box-shadow: 0 0 0 2.5px #ff9900, 0 12px 28px -6px rgba(0, 82, 204, 0.45) !important;
        }

        .bh-portal-pill.is-active {
            border-color: #0052cc !important;
            background: rgba(0, 82, 204, 0.10) !important;
            font-weight: 800 !important;
        }

        /* 5. Mobile Drawer Active Item Styling */
        .bh-mob-link {
            display: flex;
            align-items: center;
            justify-content: space-between;
            border-radius: 0.9rem;
            padding: 0.68rem 0.95rem;
            font-size: 0.94rem;
            font-weight: 600;
            color: #0b1220;
            border: 1px solid transparent;
            transition: background-color 0.2s ease, border-color 0.2s ease, transform 0.2s ease;
        }

        .bh-mob-link:hover {
            background: rgba(0, 82, 204, 0.06);
            transform: translateX(2px);
        }

        .bh-mob-link.is-active {
            background: linear-gradient(135deg, rgba(0, 82, 204, 0.10) 0%, rgba(255, 153, 0, 0.12) 100%) !important;
            border-color: rgba(0, 82, 204, 0.24) !important;
            color: #0041a8 !important;
            font-weight: 800 !important;
            box-shadow: 0 6px 16px -8px rgba(0, 82, 204, 0.25);
        }

        .bh-mob-active-badge {
            display: inline-flex;
            align-items: center;
            gap: 0.3rem;
            font-size: 9px;
            font-weight: 800;
            letter-spacing: 0.14em;
            text-transform: uppercase;
            padding: 0.18rem 0.55rem;
            border-radius: 9999px;
            background: #0b1220;
            color: #e8ca82;
        }

        /* Footer Active Link Accent */
        .bh-footer-link-active {
            color: #e8ca82 !important;
            font-weight: 700 !important;
        }

        /* Entry Curtain Smooth Fade-Out */
        #hcn-entry-curtain {
            transition: opacity 0.36s cubic-bezier(0.22, 1, 0.36, 1), visibility 0.36s ease;
        }

        #hcn-entry-curtain.is-dismissed {
            opacity: 0 !important;
            visibility: hidden !important;
            pointer-events: none !important;
        }

        select option {
            background-color: #0b1326 !important;
            color: #f8fafc !important;
        }

        [data-reveal],
        [data-reveal-left],
        [data-reveal-right],
        [data-reveal-scale],
        [data-reveal-stagger],
        [data-stagger-grid],
        [data-stagger-item],
        [data-hero-stagger] {
            opacity: 1 !important;
            visibility: visible !important;
            transform: none !important;
        }
    </style>

    <?php echo $__env->yieldPushContent('head'); ?>
    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!empty($seo['head_custom_scripts'])): ?>
        <?php echo $seo['head_custom_scripts']; ?>

    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
</head>

<body class="aurora-canvas text-obsidian antialiased selection:bg-aurora-indigo/25 selection:text-obsidian">
    <?php echo $__env->make('partials.toast-notifications', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!empty($seo['body_start_scripts'])): ?>
        <?php echo $seo['body_start_scripts']; ?>

    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

    
    <div id="hcn-overlay-thumb" aria-hidden="true"></div>

    
    <div class="pointer-events-none fixed inset-x-0 top-0 z-[95] h-[3px] bg-transparent">
        <div id="hcn-scroll-progress"
            class="h-full w-0 bg-gradient-to-r from-[#ff9900] via-[#0052cc] to-aurora-emerald transition-[width] duration-100">
        </div>
    </div>

    
    

    
    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!empty($brandTheme['enable_entry_curtain']) && !$isHeroPage): ?>
        <div id="hcn-entry-curtain" aria-hidden="true"
            class="aurora-hero-mesh is-dismissed pointer-events-none fixed inset-0 z-[90] flex flex-col items-center justify-center text-alabaster">
            <div class="flex flex-col items-center gap-4">
                <div class="rounded-3xl bg-white px-6 py-4 shadow-2xl ring-1 ring-white/40">
                    <img src="<?php echo e($primaryLogoWithName); ?>" alt="BookingHai" decoding="async"
                        style="height: 54px; width: auto; object-fit: contain;">
                </div>
                <span class="text-[10px] font-semibold uppercase tracking-[0.42em] text-alabaster/80">
                    <?php echo e($cleanBrandText($brandTheme['splash_tagline'] ?? null, 'Kolkata Property Collection')); ?>

                </span>
            </div>
        </div>
        <script>
            (function() {
                const curtain = document.getElementById('hcn-entry-curtain');
                if (!curtain) return;
                try {
                    if (!sessionStorage.getItem('bh_entry_curtain_seen')) {
                        sessionStorage.setItem('bh_entry_curtain_seen', '1');
                        curtain.classList.remove('is-dismissed');
                        setTimeout(() => curtain.classList.add('is-dismissed'), 340);
                    }
                } catch (_) {
                    curtain.classList.add('is-dismissed');
                }
            })();
        </script>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

    
    <header
        x-data="{
            scrolled: window.scrollY > 24,
            mobileMenu: false,
            collectionOpen: false,
            isHero: <?php echo e($isHeroPage ? 'true' : 'false'); ?>,
            activeKey: '<?php echo e($currentNavKey); ?>',
            syncRouteState() {
                const p = (window.location.pathname || '/').toLowerCase();
                this.isHero = (p === '/' || p === '');
                if (p === '/' || p === '') this.activeKey = 'home';
                else if (p.startsWith('/properties')) this.activeKey = 'properties';
                else if (p.startsWith('/offers') || p.startsWith('/packages')) this.activeKey = 'offers';
                else if (p.startsWith('/experiences') || p.startsWith('/dining')) this.activeKey = 'experiences';
                else if (p.startsWith('/journal') || p.startsWith('/blog')) this.activeKey = 'blog';
                else if (p.startsWith('/about')) this.activeKey = 'about';
                else if (p.startsWith('/faq')) this.activeKey = 'faq';
                else if (p.startsWith('/contact')) this.activeKey = 'contact';
                else if (p.startsWith('/book')) this.activeKey = 'book';
                else if (p.startsWith('/guest/portal')) this.activeKey = 'guest.portal';
                else if (p.startsWith('/guest/login')) this.activeKey = 'guest.login';
                else if (p.startsWith('/register')) this.activeKey = 'register';
                else this.activeKey = '';
                this.scrolled = window.scrollY > 24;
            }
        }"
        x-on:scroll.window.passive="scrolled = window.scrollY > 24"
        x-on:popstate.window="syncRouteState()"
        x-on:livewire:navigated.document="mobileMenu = false; collectionOpen = false; syncRouteState()"
        x-on:keydown.escape.window="collectionOpen = false; mobileMenu = false"
        class="bh-header-shell fixed inset-x-0 top-0 z-50 transition-all duration-300">

        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!empty($globalBar['announcement_enabled'])): ?>
            <div x-show="!scrolled" x-transition:enter="transition ease-out duration-200"
                x-transition:enter-start="opacity-0 -translate-y-2" x-transition:enter-end="opacity-100 translate-y-0"
                x-transition:leave="transition ease-in duration-150"
                x-transition:leave-start="opacity-100 translate-y-0" x-transition:leave-end="opacity-0 -translate-y-2"
                class="bh-announcement-solid hidden px-4 py-1.5 text-center text-[11px] font-medium text-alabaster md:block">
                <div class="mx-auto flex max-w-7xl flex-wrap items-center justify-center gap-2.5">
                    <span
                        class="rounded-full bg-white/15 px-2.5 py-0.5 text-[9px] font-bold uppercase tracking-[0.22em] text-brass-light">
                        <?php echo e($globalBar['announcement_badge'] ?? 'DIRECT PRIVILEGE'); ?>

                    </span>
                    <span class="text-alabaster/95"><?php echo e($cleanBrandText($globalBar['announcement_text'] ?? '')); ?></span>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!empty($globalBar['announcement_cta_label'])): ?>
                        <a href="<?php echo e($globalBar['announcement_cta_url'] ?? '/offers'); ?>" wire:navigate
                            x-on:click="activeKey = 'offers'"
                            class="font-semibold text-emerald-300 underline decoration-emerald-300/60 underline-offset-4 hover:text-brass-light">
                            <?php echo e($cleanBrandText($globalBar['announcement_cta_label'])); ?> →
                        </a>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </div>
            </div>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

        <div :class="(scrolled || !isHero) ? 'bh-nav-sticky-solid' : 'bh-nav-top-dark'"
            class="<?php echo e(!$isHeroPage ? 'bh-nav-sticky-solid' : 'bh-nav-top-dark'); ?>">
            <div :class="scrolled ? 'py-2.5' : 'py-3.5'"
                class="mx-auto flex max-w-7xl items-center justify-between gap-3 px-4 py-3.5 transition-all duration-300 sm:px-6 lg:px-8">

                
                <a href="<?php echo e(route('home')); ?>" wire:navigate x-on:click="activeKey = 'home'; mobileMenu = false"
                    :aria-current="activeKey === 'home' ? 'page' : null"
                    class="group flex shrink-0 items-center focus:outline-none">
                    <span
                        :class="[
                            (scrolled || !isHero) ? 'bh-logo-pill-light' : 'bh-logo-pill-dark',
                            activeKey === 'home' ? 'is-home-active' : ''
                        ]"
                        class="<?php echo e(!$isHeroPage ? 'bh-logo-pill-light' : 'bh-logo-pill-dark'); ?> <?php echo e($currentNavKey === 'home' ? 'is-home-active' : ''); ?>">
                        <img src="<?php echo e($primaryLogoWithName); ?>" alt="BookingHai" fetchpriority="high" decoding="async"
                            onerror="this.onerror=null;this.src='<?php echo e($primaryLogoIcon); ?>';" class="bh-logo-desktop">
                        <img src="<?php echo e($primaryLogoIcon); ?>" alt="BookingHai" fetchpriority="high" decoding="async"
                            class="bh-logo-mobile">
                    </span>
                </a>

                
                <nav aria-label="Primary Navigation" class="bh-desktop-nav">
                    <a href="<?php echo e(route('properties.index')); ?>" wire:navigate
                        x-on:click="activeKey = 'properties'"
                        :class="{ 'is-active': activeKey === 'properties' }"
                        :aria-current="activeKey === 'properties' ? 'page' : null"
                        class="bh-nav-link <?php echo e($currentNavKey === 'properties' ? 'is-active' : ''); ?>">
                        <span class="bh-nav-dot" aria-hidden="true"></span>
                        <span>Properties</span>
                    </a>

                    <a href="<?php echo e(route('offers')); ?>" wire:navigate
                        x-on:click="activeKey = 'offers'"
                        :class="{ 'is-active': activeKey === 'offers' }"
                        :aria-current="activeKey === 'offers' ? 'page' : null"
                        class="bh-nav-link <?php echo e($currentNavKey === 'offers' ? 'is-active' : ''); ?>">
                        <span class="bh-nav-dot" aria-hidden="true"></span>
                        <span>Packages</span>
                    </a>

                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($diningModuleActive): ?>
                        <a href="<?php echo e(route('experiences')); ?>" wire:navigate
                            x-on:click="activeKey = 'experiences'"
                            :class="{ 'is-active': activeKey === 'experiences' }"
                            :aria-current="activeKey === 'experiences' ? 'page' : null"
                            class="bh-nav-link <?php echo e($currentNavKey === 'experiences' ? 'is-active' : ''); ?>">
                            <span class="bh-nav-dot" aria-hidden="true"></span>
                            <span>Dining &amp; Activities</span>
                        </a>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                    

                    <a href="<?php echo e(route('about')); ?>" wire:navigate
                        x-on:click="activeKey = 'about'"
                        :class="{ 'is-active': activeKey === 'about' }"
                        :aria-current="activeKey === 'about' ? 'page' : null"
                        class="bh-nav-link <?php echo e($currentNavKey === 'about' ? 'is-active' : ''); ?>">
                        <span class="bh-nav-dot" aria-hidden="true"></span>
                        <span>About Us</span>
                    </a>

                    

                    <a href="<?php echo e(route('contact')); ?>" wire:navigate
                        x-on:click="activeKey = 'contact'"
                        :class="{ 'is-active': activeKey === 'contact' }"
                        :aria-current="activeKey === 'contact' ? 'page' : null"
                        class="bh-nav-link <?php echo e($currentNavKey === 'contact' ? 'is-active' : ''); ?>">
                        <span class="bh-nav-dot" aria-hidden="true"></span>
                        <span>Contact Us</span>
                    </a>
                </nav>

                
                <div class="hidden shrink-0 items-center gap-2.5 lg:flex">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(auth()->guard()->check()): ?>
                        <?php $navAvatarUrl = auth()->user()->resolvedAvatarUrl(); ?>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(auth()->user()->isGuestAccount()): ?>
                            <a href="<?php echo e(route('guest.portal')); ?>" wire:navigate
                                x-on:click="activeKey = 'guest.portal'"
                                :class="{ 'is-active': activeKey === 'guest.portal' }"
                                class="bh-portal-pill <?php echo e($currentNavKey === 'guest.portal' ? 'is-active' : ''); ?> inline-flex items-center gap-2 rounded-full border border-emerald-400/40 bg-emerald-500/15 py-1.5 pr-4 pl-2 text-xs font-semibold uppercase tracking-wider transition hover:bg-emerald-500/25">
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($navAvatarUrl): ?>
                                    <img src="<?php echo e($navAvatarUrl); ?>" alt="<?php echo e(auth()->user()->name); ?>" decoding="async"
                                        class="h-6 w-6 rounded-full object-cover ring-1 ring-white/30">
                                <?php else: ?>
                                    <span
                                        class="flex h-6 w-6 items-center justify-center rounded-full bg-emerald-deep text-[10px] font-bold text-white"><?php echo e(auth()->user()->initials()); ?></span>
                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                <span>My Stays &amp; Bills</span>
                            </a>
                        <?php else: ?>
                            <a href="<?php echo e(route(auth()->user()->defaultLandingRouteName())); ?>" wire:navigate
                                class="bh-portal-pill inline-flex items-center gap-2 rounded-full border border-current/25 py-1.5 pr-4 pl-2 text-xs font-semibold uppercase tracking-wider transition hover:scale-[1.02]">
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($navAvatarUrl): ?>
                                    <img src="<?php echo e($navAvatarUrl); ?>" alt="<?php echo e(auth()->user()->name); ?>" decoding="async"
                                        class="h-6 w-6 rounded-full object-cover ring-1 ring-white/30">
                                <?php else: ?>
                                    <span
                                        class="flex h-6 w-6 items-center justify-center rounded-full bg-obsidian text-[10px] font-bold text-brass-light"><?php echo e(auth()->user()->initials()); ?></span>
                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                <span>Workspace</span>
                            </a>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    <?php else: ?>
                        <a href="<?php echo e(route('guest.login')); ?>" wire:navigate
                            x-on:click="activeKey = 'guest.login'"
                            :class="{ 'is-active': activeKey === 'guest.login' }"
                            class="bh-portal-pill <?php echo e($currentNavKey === 'guest.login' ? 'is-active' : ''); ?> rounded-full border border-current/25 px-4 py-2 text-xs font-semibold uppercase tracking-wider transition hover:scale-[1.02]">
                            Guest Sign In
                        </a>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                    <a href="<?php echo e(route('book')); ?>" wire:navigate data-magnetic
                        x-on:click="activeKey = 'book'"
                        :class="{ 'is-active': activeKey === 'book' }"
                        :aria-current="activeKey === 'book' ? 'page' : null"
                        class="btn-aurora bh-reserve-cta <?php echo e($currentNavKey === 'book' ? 'is-active' : ''); ?> inline-flex items-center gap-2 rounded-full px-5 py-2.5 text-xs font-semibold uppercase tracking-widest text-white shadow-md hover:scale-[1.03]">
                        <span><?php echo e($globalBar['reserve_button_label'] ?? 'Reserve Stay'); ?></span>
                        <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M17 8l4 4m0 0l-4 4m4-4H3" />
                        </svg>
                    </a>
                </div>

                <button type="button" x-on:click="mobileMenu = !mobileMenu" :aria-expanded="mobileMenu.toString()"
                    aria-label="Toggle Menu"
                    class="inline-flex h-10 w-10 items-center justify-center rounded-full border border-current/25 transition hover:scale-105 lg:hidden">
                    <svg x-show="!mobileMenu" class="h-5 w-5" fill="none" viewBox="0 0 24 24"
                        stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                            d="M4 7h16M4 12h16M4 17h16" />
                    </svg>
                    <svg x-show="mobileMenu" x-cloak class="h-5 w-5" fill="none" viewBox="0 0 24 24"
                        stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                            d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>

        
        <div x-show="mobileMenu" x-on:click.outside="mobileMenu = false"
            x-transition:enter="transition ease-out duration-220"
            x-transition:enter-start="opacity-0 -translate-y-3 scale-95"
            x-transition:enter-end="opacity-100 translate-y-0 scale-100"
            x-transition:leave="transition ease-in duration-160"
            x-transition:leave-start="opacity-100 translate-y-0 scale-100"
            x-transition:leave-end="opacity-0 -translate-y-2 scale-95" x-cloak
            style="display: none; background: rgba(255, 255, 255, 0.985);"
            class="hcn-inner-scroll mx-3 mt-2 max-h-[82vh] overflow-y-auto rounded-3xl border border-sandstone p-5 text-obsidian shadow-2xl lg:hidden">
            <div class="mb-3 flex items-center justify-between border-b border-sandstone/60 pb-3">
                <a href="<?php echo e(route('home')); ?>" wire:navigate x-on:click="activeKey = 'home'; mobileMenu = false">
                    <img src="<?php echo e($primaryLogoWithName); ?>" alt="BookingHai" decoding="async"
                        style="height: 32px; width: auto; object-fit: contain;">
                </a>
                <span class="text-[10px] font-bold uppercase tracking-widest text-charcoal/60">Kolkata Stays</span>
            </div>

            <div class="flex flex-col space-y-1.5 text-base font-medium">
                <a href="<?php echo e(route('properties.index')); ?>" wire:navigate
                    x-on:click="activeKey = 'properties'; mobileMenu = false"
                    :class="{ 'is-active': activeKey === 'properties' }"
                    class="bh-mob-link <?php echo e($currentNavKey === 'properties' ? 'is-active' : ''); ?>">
                    <span>All Properties</span>
                    <span x-show="activeKey === 'properties'" x-cloak class="bh-mob-active-badge">● Active</span>
                </a>

                <a href="<?php echo e(route('offers')); ?>" wire:navigate
                    x-on:click="activeKey = 'offers'; mobileMenu = false"
                    :class="{ 'is-active': activeKey === 'offers' }"
                    class="bh-mob-link <?php echo e($currentNavKey === 'offers' ? 'is-active' : ''); ?>">
                    <span>Offers &amp; Packages</span>
                    <span x-show="activeKey === 'offers'" x-cloak class="bh-mob-active-badge">● Active</span>
                </a>

                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($diningModuleActive): ?>
                    <a href="<?php echo e(route('experiences')); ?>" wire:navigate
                        x-on:click="activeKey = 'experiences'; mobileMenu = false"
                        :class="{ 'is-active': activeKey === 'experiences' }"
                        class="bh-mob-link text-emerald-deep <?php echo e($currentNavKey === 'experiences' ? 'is-active' : ''); ?>">
                        <span>Dining, Table &amp; Swimming Pool</span>
                        <span x-show="activeKey === 'experiences'" x-cloak class="bh-mob-active-badge">● Active</span>
                    </a>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($seoBlogModuleActive && \Illuminate\Support\Facades\Route::has('blog.index')): ?>
                    <a href="<?php echo e(route('blog.index')); ?>" wire:navigate
                        x-on:click="activeKey = 'blog'; mobileMenu = false"
                        :class="{ 'is-active': activeKey === 'blog' }"
                        class="bh-mob-link text-brass <?php echo e($currentNavKey === 'blog' ? 'is-active' : ''); ?>">
                        <span>Journal &amp; Stories</span>
                        <span x-show="activeKey === 'blog'" x-cloak class="bh-mob-active-badge">● Active</span>
                    </a>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                <a href="<?php echo e(route('about')); ?>" wire:navigate
                    x-on:click="activeKey = 'about'; mobileMenu = false"
                    :class="{ 'is-active': activeKey === 'about' }"
                    class="bh-mob-link <?php echo e($currentNavKey === 'about' ? 'is-active' : ''); ?>">
                    <span>Our Heritage</span>
                    <span x-show="activeKey === 'about'" x-cloak class="bh-mob-active-badge">● Active</span>
                </a>

                

                <a href="<?php echo e(route('contact')); ?>" wire:navigate
                    x-on:click="activeKey = 'contact'; mobileMenu = false"
                    :class="{ 'is-active': activeKey === 'contact' }"
                    class="bh-mob-link <?php echo e($currentNavKey === 'contact' ? 'is-active' : ''); ?>">
                    <span>Contact &amp; Concierge</span>
                    <span x-show="activeKey === 'contact'" x-cloak class="bh-mob-active-badge">● Active</span>
                </a>

                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(auth()->guard()->check()): ?>
                    <?php $mobAvatarUrl = auth()->user()->resolvedAvatarUrl(); ?>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(auth()->user()->isGuestAccount()): ?>
                        <a href="<?php echo e(route('guest.portal')); ?>" wire:navigate
                            x-on:click="activeKey = 'guest.portal'; mobileMenu = false"
                            :class="{ 'is-active': activeKey === 'guest.portal' }"
                            class="bh-mob-link text-emerald-deep <?php echo e($currentNavKey === 'guest.portal' ? 'is-active' : ''); ?>">
                            <span class="flex items-center gap-2.5">
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($mobAvatarUrl): ?>
                                    <img src="<?php echo e($mobAvatarUrl); ?>" alt="<?php echo e(auth()->user()->name); ?>" decoding="async"
                                        class="h-7 w-7 rounded-full object-cover ring-1 ring-emerald-deep/30">
                                <?php else: ?>
                                    <span
                                        class="flex h-7 w-7 items-center justify-center rounded-full bg-emerald-deep text-xs font-bold text-white"><?php echo e(auth()->user()->initials()); ?></span>
                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                <span>My Stays, Bills &amp; Profile</span>
                            </span>
                            <span x-show="activeKey === 'guest.portal'" x-cloak class="bh-mob-active-badge">● Active</span>
                        </a>
                    <?php else: ?>
                        <a href="<?php echo e(route(auth()->user()->defaultLandingRouteName())); ?>" wire:navigate
                            x-on:click="mobileMenu = false" class="bh-mob-link">
                            <span class="flex items-center gap-2.5">
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($mobAvatarUrl): ?>
                                    <img src="<?php echo e($mobAvatarUrl); ?>" alt="<?php echo e(auth()->user()->name); ?>" decoding="async"
                                        class="h-7 w-7 rounded-full object-cover ring-1 ring-obsidian/20">
                                <?php else: ?>
                                    <span
                                        class="flex h-7 w-7 items-center justify-center rounded-full bg-obsidian text-xs font-bold text-brass-light"><?php echo e(auth()->user()->initials()); ?></span>
                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                <span>Open Workspace (<?php echo e(auth()->user()->name); ?>)</span>
                            </span>
                        </a>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                <?php else: ?>
                    <a href="<?php echo e(route('guest.login')); ?>" wire:navigate
                        x-on:click="activeKey = 'guest.login'; mobileMenu = false"
                        :class="{ 'is-active': activeKey === 'guest.login' }"
                        class="bh-mob-link text-emerald-deep <?php echo e($currentNavKey === 'guest.login' ? 'is-active' : ''); ?>">
                        <span>Guest Sign In / My Stays</span>
                        <span x-show="activeKey === 'guest.login'" x-cloak class="bh-mob-active-badge">● Active</span>
                    </a>
                    <a href="<?php echo e(route('register')); ?>" wire:navigate
                        x-on:click="activeKey = 'register'; mobileMenu = false"
                        :class="{ 'is-active': activeKey === 'register' }"
                        class="bh-mob-link <?php echo e($currentNavKey === 'register' ? 'is-active' : ''); ?>">
                        <span>Create Verified Guest Account</span>
                        <span x-show="activeKey === 'register'" x-cloak class="bh-mob-active-badge">● Active</span>
                    </a>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                <a href="<?php echo e(route('book')); ?>" wire:navigate
                    x-on:click="activeKey = 'book'; mobileMenu = false"
                    :class="{ 'is-active': activeKey === 'book' }"
                    class="btn-aurora bh-reserve-cta <?php echo e($currentNavKey === 'book' ? 'is-active' : ''); ?> mt-2 inline-flex justify-center rounded-full px-5 py-3 text-xs font-semibold uppercase tracking-widest text-white shadow-lg">
                    Book a Room or Hostel Bed
                </a>
            </div>
        </div>
    </header>

    <main id="main-content">
        <?php echo e($slot); ?>

    </main>

    
    <footer class="aurora-dark-section relative overflow-hidden border-t border-white/10 text-alabaster">
        <div class="aurora-orb absolute -left-24 top-0 h-72 w-72 rounded-full bg-aurora-emerald/20"></div>
        <div class="aurora-orb-slow absolute -right-24 bottom-0 h-80 w-80 rounded-full bg-aurora-indigo/25"></div>

        <div class="relative z-10 mx-auto max-w-7xl px-4 py-16 sm:px-6 lg:px-8">
            <div
                class="glass-card-dark mb-14 flex flex-col items-start justify-between gap-6 rounded-3xl p-7 sm:p-9 lg:flex-row lg:items-center">
                <div class="flex max-w-xl items-start gap-4">
                    <div class="shrink-0 rounded-2xl bg-white p-2.5 shadow-lg">
                        <img src="<?php echo e($primaryLogoIcon); ?>" alt="BookingHai" loading="lazy" decoding="async"
                            style="height: 42px; width: 42px; object-fit: contain;">
                    </div>
                    <div>
                        <span
                            class="rounded-full bg-white/10 px-3 py-1 text-[10px] font-bold uppercase tracking-[0.24em] text-brass-light">
                            <?php echo e($globalBar['concierge_hours'] ?? '24×7 Kolkata Desk · IST'); ?>

                        </span>
                        <h3 class="mt-3 font-serif text-2xl font-semibold text-alabaster sm:text-3xl">
                            <?php echo e($cleanBrandText($globalBar['newsletter_heading'] ?? null, 'Join the BookingHai Kolkata Insider Circle')); ?>

                        </h3>
                        <p class="mt-1.5 text-xs leading-relaxed text-alabaster/75">
                            <?php echo e($cleanBrandText($globalBar['newsletter_subtext'] ?? '')); ?>

                        </p>
                    </div>
                </div>
                <div class="flex flex-wrap gap-3">
                    <a href="<?php echo e(route('book')); ?>" wire:navigate data-magnetic
                        class="btn-aurora-gold bh-reserve-cta rounded-full px-6 py-3 text-xs font-bold uppercase tracking-widest">
                        Instant Quote &amp; Hold →
                    </a>
                    <a href="<?php echo e(route('contact')); ?>" wire:navigate
                        class="rounded-full border border-white/25 bg-white/10 px-6 py-3 text-xs font-semibold uppercase tracking-widest text-alabaster backdrop-blur-md transition hover:bg-white/20">
                        Message Concierge
                    </a>
                </div>
            </div>

            <div class="grid gap-12 lg:grid-cols-4">
                <div class="lg:col-span-1">
                    <div class="inline-flex items-center rounded-2xl bg-white px-4 py-2.5 shadow-lg">
                        <img src="<?php echo e($primaryLogoWithName); ?>" alt="BookingHai" loading="lazy" decoding="async"
                            style="height: 36px; width: auto; object-fit: contain;">
                    </div>
                    <p class="mt-4 text-sm leading-relaxed text-alabaster/75">
                        <?php echo e($cleanBrandText($globalBar['footer_tagline'] ?? null, 'Curated guest houses, boutique suites, and architectural hostel pods across Kolkata.')); ?>

                    </p>
                    <p class="mt-4 text-xs text-alabaster/55">
                        <?php echo e($org?->headquarters_address ?? 'Mukundapur, E.M. Bypass, Kolkata 700099'); ?>

                    </p>
                    <div class="mt-5 flex flex-wrap gap-2 text-[11px]">
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = ['Instagram' => $globalBar['social_instagram'] ?? null, 'LinkedIn' => $globalBar['social_linkedin'] ?? null, 'Facebook' => $globalBar['social_facebook'] ?? null]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $sLabel => $sUrl): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($sUrl): ?>
                                <a href="<?php echo e($sUrl); ?>" target="_blank" rel="noopener"
                                    class="rounded-full border border-white/15 bg-white/5 px-3 py-1 text-alabaster/75 transition hover:border-brass-light hover:text-brass-light"><?php echo e($sLabel); ?>

                                    ↗</a>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                    </div>
                </div>

                <div>
                    <h4 class="text-xs font-semibold uppercase tracking-[0.24em] text-brass-light">Our Properties</h4>
                    <ul class="mt-4 space-y-2.5 text-sm text-alabaster/75">
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $navProperties; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $prop): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                            <?php $isFooterPropActive = request()->is('properties/' . $prop->slug . '*'); ?>
                            <li>
                                <a href="<?php echo e(route('properties.show', $prop->slug)); ?>" wire:navigate
                                    class="transition hover:text-aurora-emerald <?php echo e($isFooterPropActive ? 'bh-footer-link-active' : ''); ?>">
                                    <?php echo e($cleanBrandText($prop->name)); ?> <span
                                        class="text-xs text-alabaster/50">(<?php echo e($prop->area); ?>)</span>
                                </a>
                            </li>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                    </ul>
                </div>

                <div>
                    <h4 class="text-xs font-semibold uppercase tracking-[0.24em] text-brass-light">Guest Experience
                    </h4>
                    <ul class="mt-4 space-y-2.5 text-sm text-alabaster/75">
                        <li><a href="<?php echo e(route('book')); ?>" wire:navigate
                                class="transition hover:text-brass-light <?php echo e($currentNavKey === 'book' ? 'bh-footer-link-active' : ''); ?>">Instant
                                Booking &amp; Availability</a></li>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($diningModuleActive): ?>
                            <li><a href="<?php echo e(route('experiences')); ?>" wire:navigate
                                    class="transition hover:text-aurora-emerald <?php echo e($currentNavKey === 'experiences' ? 'bh-footer-link-active' : ''); ?>">Restaurant,
                                    Poolside &amp; Activities</a></li>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($seoBlogModuleActive && \Illuminate\Support\Facades\Route::has('blog.index')): ?>
                            <li><a href="<?php echo e(route('blog.index')); ?>" wire:navigate
                                    class="transition hover:text-brass-light <?php echo e($currentNavKey === 'blog' ? 'bh-footer-link-active' : ''); ?>">Editorial
                                    Journal &amp; Stories</a></li>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        <li><a href="<?php echo e(route('offers')); ?>" wire:navigate
                                class="transition hover:text-brass-light <?php echo e($currentNavKey === 'offers' ? 'bh-footer-link-active' : ''); ?>">Seasonal
                                Offers &amp; Corporate Rates</a>
                        </li>
                        <li><a href="<?php echo e(route('about')); ?>" wire:navigate
                                class="transition hover:text-brass-light <?php echo e($currentNavKey === 'about' ? 'bh-footer-link-active' : ''); ?>">About
                                BookingHai</a></li>
                        <li><a href="<?php echo e(route('contact')); ?>" wire:navigate
                                class="transition hover:text-brass-light <?php echo e($currentNavKey === 'contact' ? 'bh-footer-link-active' : ''); ?>">Concierge
                                &amp; Group Enquiries</a></li>
                        <li><a href="<?php echo e(route('faq')); ?>" wire:navigate
                                class="transition hover:text-brass-light <?php echo e($currentNavKey === 'faq' ? 'bh-footer-link-active' : ''); ?>">Frequently
                                Asked Questions</a></li>
                    </ul>
                </div>

                <div>
                    <h4 class="text-xs font-semibold uppercase tracking-[0.24em] text-brass-light">Policies &amp;
                        Governance</h4>
                    <ul class="mt-4 space-y-2.5 text-sm text-alabaster/75">
                        <li><a href="<?php echo e(route('policies.show', 'cancellation')); ?>" wire:navigate
                                class="transition hover:text-brass-light <?php echo e(request()->is('policies/cancellation') ? 'bh-footer-link-active' : ''); ?>">Cancellation
                                &amp; Refund Policy</a></li>
                        <li><a href="<?php echo e(route('policies.show', 'privacy')); ?>" wire:navigate
                                class="transition hover:text-brass-light <?php echo e(request()->is('policies/privacy') ? 'bh-footer-link-active' : ''); ?>">Privacy
                                &amp; Guest Data Protection</a></li>
                        <li><a href="<?php echo e(route('policies.show', 'terms')); ?>" wire:navigate
                                class="transition hover:text-brass-light <?php echo e(request()->is('policies/terms') ? 'bh-footer-link-active' : ''); ?>">Terms
                                of Stay</a></li>
                        <li><a href="<?php echo e(route('policies.show', 'accessibility')); ?>" wire:navigate
                                class="transition hover:text-brass-light <?php echo e(request()->is('policies/accessibility') ? 'bh-footer-link-active' : ''); ?>">Accessibility
                                Statement</a></li>
                        <li><a href="<?php echo e(route('login')); ?>" wire:navigate
                                class="inline-flex items-center gap-1.5 rounded-full border border-brass-light/35 bg-white/5 px-3.5 py-1.5 text-xs font-semibold text-brass-light transition hover:bg-brass-light/15">Staff
                                Login →</a></li>
                    </ul>
                </div>
            </div>

            <div
                class="mt-14 flex flex-col items-center justify-between gap-5 border-t border-white/10 pt-8 text-xs text-alabaster/60 lg:flex-row">
                <p>© <?php echo e(date('Y')); ?> BookingHai Hospitality. All rights reserved.</p>

                <?php echo $__env->make('partials.ata-credit', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

                <div class="flex items-center gap-4">
                    <a href="<?php echo e(route('sitemap')); ?>" class="hover:text-alabaster">XML Sitemap</a>
                    <span>·</span>
                    <a href="<?php echo e(route('robots')); ?>" class="hover:text-alabaster">Robots.txt</a>
                    <span>·</span>
                    <a href="<?php echo e(route('properties.index')); ?>" wire:navigate class="hover:text-alabaster">Our
                        Properties</a>
                </div>
            </div>
        </div>
    </footer>

    <?php echo \Livewire\Mechanisms\FrontendAssets\FrontendAssets::scripts(); ?>

    <script>
        (function() {
            if (window.__bhOverlayScrollEngineBound) {
                if (typeof window.__bhRefreshScrollMetrics === 'function') {
                    window.__bhRefreshScrollMetrics();
                }
                return;
            }
            window.__bhOverlayScrollEngineBound = true;

            let hideTimer = null;
            let dragging = false;
            let startY = 0;
            let startScrollTop = 0;
            let rafQueued = false;
            let pendingReveal = false;
            let cachedDocH = 0;
            let cachedWinH = window.innerHeight;

            function measureDocument() {
                const doc = document.documentElement;
                cachedWinH = window.innerHeight;
                cachedDocH = Math.max(doc ? doc.scrollHeight : 0, document.body ? document.body.scrollHeight : 0);
            }

            function renderScrollTelemetry(reveal = false) {
                rafQueued = false;
                const thumb = document.getElementById('hcn-overlay-thumb');
                const bar = document.getElementById('hcn-scroll-progress');
                const scrollY = window.scrollY || 0;
                const maxScroll = Math.max(0, cachedDocH - cachedWinH);
                const ratio = maxScroll > 0 ? Math.min(1, Math.max(0, scrollY / maxScroll)) : 0;

                if (bar) {
                    bar.style.width = (ratio * 100).toFixed(2) + '%';
                }

                if (!thumb) return;
                if (cachedDocH <= cachedWinH + 4) {
                    thumb.style.display = 'none';
                    return;
                }

                thumb.style.display = 'block';
                const margin = 8;
                const trackH = cachedWinH - margin * 2;
                const thumbH = Math.max(44, Math.min(140, (cachedWinH / cachedDocH) * trackH));
                const translateY = margin + ratio * (trackH - thumbH);

                thumb.style.height = thumbH + 'px';
                thumb.style.transform = 'translate3d(0, ' + translateY + 'px, 0)';

                if (reveal) {
                    thumb.classList.add('is-visible');
                    clearTimeout(hideTimer);
                    if (!dragging) {
                        hideTimer = setTimeout(() => thumb.classList.remove('is-visible'), 1100);
                    }
                }
            }

            function scheduleSync(reveal = false) {
                if (reveal) pendingReveal = true;
                if (rafQueued) return;
                rafQueued = true;
                requestAnimationFrame(() => {
                    const shouldReveal = pendingReveal;
                    pendingReveal = false;
                    renderScrollTelemetry(shouldReveal);
                });
            }

            window.__bhRefreshScrollMetrics = function() {
                measureDocument();
                scheduleSync(false);
            };

            window.addEventListener('scroll', () => scheduleSync(true), {
                passive: true
            });
            window.addEventListener('resize', () => {
                measureDocument();
                scheduleSync(false);
            }, {
                passive: true
            });

            document.addEventListener('livewire:navigated', () => {
                setTimeout(() => {
                    measureDocument();
                    scheduleSync(false);
                }, 40);
            });

            if (typeof ResizeObserver !== 'undefined') {
                const ro = new ResizeObserver(() => {
                    measureDocument();
                    scheduleSync(false);
                });
                if (document.body) ro.observe(document.body);
            }

            document.addEventListener('mousedown', (e) => {
                const thumb = document.getElementById('hcn-overlay-thumb');
                if (!thumb || e.target !== thumb) return;
                e.preventDefault();
                measureDocument();
                dragging = true;
                startY = e.clientY;
                startScrollTop = window.scrollY;
                thumb.classList.add('is-dragging', 'is-visible');
            });

            window.addEventListener('mousemove', (e) => {
                const thumb = document.getElementById('hcn-overlay-thumb');
                if (!thumb) return;
                if (window.innerWidth - e.clientX <= 22) {
                    scheduleSync(true);
                }
                if (!dragging) return;
                const thumbH = thumb.offsetHeight || 64;
                const scrollableTrack = Math.max(1, cachedWinH - 16 - thumbH);
                const deltaRatio = (e.clientY - startY) / scrollableTrack;
                window.scrollTo({
                    top: startScrollTop + deltaRatio * Math.max(0, cachedDocH - cachedWinH),
                    behavior: 'instant'
                });
            }, {
                passive: true
            });

            document.addEventListener('mouseup', () => {
                if (!dragging) return;
                dragging = false;
                const thumb = document.getElementById('hcn-overlay-thumb');
                if (thumb) {
                    thumb.classList.remove('is-dragging');
                    hideTimer = setTimeout(() => thumb.classList.remove('is-visible'), 900);
                }
            });

            if (document.readyState === 'loading') {
                document.addEventListener('DOMContentLoaded', () => {
                    measureDocument();
                    scheduleSync(false);
                });
            } else {
                measureDocument();
                scheduleSync(false);
            }
        })();
    </script>
    <?php echo $__env->yieldPushContent('scripts'); ?>
    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!empty($seo['footer_custom_scripts'])): ?>
        <?php echo $seo['footer_custom_scripts']; ?>

    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
</body>

</html><?php /**PATH C:\abhi_workspace\hcn_new1\hcn\resources\views/layouts/public.blade.php ENDPATH**/ ?>