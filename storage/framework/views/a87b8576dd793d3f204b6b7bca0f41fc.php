<?php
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

    $accentBadges = [
        'emerald' => 'border-aurora-emerald/30 bg-aurora-emerald/15 text-aurora-emerald',
        'indigo' => 'border-aurora-indigo/30 bg-aurora-indigo/15 text-aurora-indigo',
        'brass' => 'border-brass/40 bg-brass/15 text-amber-burnt',
        'rose' => 'border-aurora-rose/30 bg-aurora-rose/15 text-aurora-rose',
    ];

    $visualPool = [
        '/images/hospitality/kolkata-heritage-lounge.svg',
        '/images/hospitality/mukundapur-suite.svg',
        '/images/hospitality/rooftop-infinity-pool.svg',
        '/images/hospitality/culinary-thali-art.svg',
        '/images/hospitality/concierge-welcome.svg',
        '/images/hospitality/hero-sanctuary.svg',
    ];
?>

<div class="relative overflow-x-clip" x-data
    @mousemove.window="
        const target = $event.target.closest('.hcn-ultra-card');
        if (target) {
            const rect = target.getBoundingClientRect();
            target.style.setProperty('--mx', ($event.clientX - rect.left) + 'px');
            target.style.setProperty('--my', ($event.clientY - rect.top) + 'px');
        }
     ">

    
    <?php echo $__env->make('partials.bookinghai-loader', [
        'enableInitialPreloader' => false,
        'preloaderSubtitle' => 'Exploring BookingHai Kolkata Heritage & Portfolio',
    ], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

    
    <style>
        @keyframes bhAbtKenBurns {
            0% {
                transform: scale(1) translate3d(0, 0, 0);
            }

            50% {
                transform: scale(1.07) translate3d(-1%, -0.8%, 0);
            }

            100% {
                transform: scale(1) translate3d(0, 0, 0);
            }
        }

        @keyframes bhAbtSheen {
            0% {
                transform: translateX(-140%) skewX(-18deg);
            }

            100% {
                transform: translateX(240%) skewX(-18deg);
            }
        }

        @keyframes bhAbtGradientShift {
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

        @keyframes bhAbtBtnBeam {
            0% {
                transform: translateX(-160%) skewX(-22deg);
            }

            45%,
            100% {
                transform: translateX(260%) skewX(-22deg);
            }
        }

        @keyframes bhAbtFloat {

            0%,
            100% {
                transform: translateY(0px);
            }

            50% {
                transform: translateY(-6px);
            }
        }

        .hcn-kenburns {
            animation: bhAbtKenBurns 22s ease-in-out infinite;
            will-change: transform;
        }

        .hcn-levitate {
            animation: bhAbtFloat 5.8s ease-in-out infinite;
        }

        .hcn-levitate-delayed {
            animation: bhAbtFloat 7.2s ease-in-out 1.6s infinite;
        }

        /* Explicit Section & Header Spacing (Fixes Touching Sections & Headings) */
        .bh-about-hero {
            padding-top: 9rem !important;
            padding-bottom: 5rem !important;
        }

        .bh-about-body {
            padding-top: 4.25rem !important;
            padding-bottom: 5.5rem !important;
        }

        .bh-about-stack {
            display: flex;
            flex-direction: column;
            gap: 4.25rem !important;
        }

        .bh-section-header {
            margin-bottom: 2rem !important;
        }

        .bh-section-header-center {
            text-align: center;
            margin-bottom: 2.25rem !important;
        }

        /* Fixed-Height Image Headers for Cards */
        .bh-triptych-media {
            position: relative;
            height: 210px !important;
            width: 100%;
            overflow: hidden;
            background-color: #0b1220;
            border-radius: 1rem;
        }

        .bh-milestone-media {
            position: relative;
            height: 138px !important;
            width: 100%;
            overflow: hidden;
            background-color: #0b1220;
        }

        .bh-value-media {
            position: relative;
            height: 126px !important;
            width: 100%;
            overflow: hidden;
            background-color: #0b1220;
        }

        .bh-cover-img {
            position: absolute;
            inset: 0;
            width: 100% !important;
            height: 100% !important;
            object-fit: cover !important;
            display: block;
        }

        /* Crisp High-Contrast KPI Stat Tiles */
        .bh-stat-tile {
            position: relative;
            overflow: hidden;
            border-radius: 1.15rem;
            background: linear-gradient(145deg, #ffffff 0%, #f8f5ef 100%) !important;
            border: 1px solid rgba(15, 23, 42, 0.1) !important;
            padding: 1.35rem 1rem !important;
            text-align: center;
            box-shadow: 0 6px 18px rgba(10, 18, 36, 0.05);
            transition: transform 0.3s ease, border-color 0.3s ease;
        }

        .bh-stat-tile:hover {
            transform: translateY(-3px);
            border-color: rgba(0, 82, 204, 0.35) !important;
        }

        .bh-stat-watermark {
            position: absolute;
            inset: 0;
            width: 100% !important;
            height: 100% !important;
            object-fit: cover !important;
            opacity: 0.055 !important;
            pointer-events: none;
        }

        .bh-text-shimmer {
            background: linear-gradient(110deg, #ff9900 0%, #e2c777 28%, #10b981 58%, #38bdf8 82%, #ff9900 100%);
            background-size: 240% auto;
            -webkit-background-clip: text;
            background-clip: text;
            -webkit-text-fill-color: transparent;
            animation: bhAbtGradientShift 6.5s linear infinite;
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
            animation: bhAbtSheen 1.1s cubic-bezier(0.22, 1, 0.36, 1);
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
            animation: bhAbtGradientShift 7s ease infinite;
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
            animation: bhAbtBtnBeam 3.8s cubic-bezier(0.22, 1, 0.36, 1) infinite;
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
            box-shadow: 0 4px 14px rgba(10, 18, 36, 0.07);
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
            padding: 0.3rem 0.85rem 0.3rem 0.35rem;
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
    </style>

    
    
    
    <section class="aurora-hero-mesh bh-about-hero relative overflow-hidden text-alabaster">
        <img src="https://images.unsplash.com/photo-1603813507806-0d311a6eecd1?auto=format&fit=crop&w=1920&q=80"
            srcset="https://images.unsplash.com/photo-1603813507806-0d311a6eecd1?auto=format&fit=crop&w=640&q=75 640w,
                    https://images.unsplash.com/photo-1603813507806-0d311a6eecd1?auto=format&fit=crop&w=1280&q=80 1280w,
                    https://images.unsplash.com/photo-1603813507806-0d311a6eecd1?auto=format&fit=crop&w=1920&q=80 1920w"
            sizes="100vw"
            alt="Kolkata City Skyline"
            onerror="this.onerror=null;this.src='/images/kolkata/victoria-memorial.jpg';"
            class="hcn-kenburns pointer-events-none absolute inset-0 h-full w-full object-cover"
            style="object-position: center; opacity: 0.56;">
        <!-- <div class="pointer-events-none absolute inset-0 bg-gradient-to-b from-midnight/90 via-midnight/85 to-midnight">
        </div> -->
        <div
            class="aurora-orb pointer-events-none absolute -top-16 -left-16 h-72 w-72 rounded-full bg-aurora-emerald/30 blur-3xl">
        </div>
        <div
            class="aurora-orb-slow pointer-events-none absolute top-0 right-0 h-80 w-80 rounded-full bg-aurora-indigo/30 blur-3xl">
        </div>

        <div class="relative z-10 mx-auto max-w-6xl px-4 sm:px-6 lg:px-8">
            
            <nav aria-label="Breadcrumb" style="margin-bottom: 1.75rem; padding: 0.45rem 1rem;"
                class="inline-flex items-center gap-2 rounded-full border border-white/20 bg-white/[0.08] text-xs text-alabaster/85 backdrop-blur-md">
                <a href="<?php echo e(route('home')); ?>" wire:navigate
                    class="inline-flex items-center gap-1.5 font-semibold text-white transition hover:text-brass-light">
                    <span class="bh-mini-icon-disc" style="width: 16px; height: 16px;">
                        <img src="<?php echo e($bhLogoIcon); ?>" alt="BookingHai" class="h-full w-full object-contain">
                    </span>
                    <span>Home</span>
                </a>
                <span class="text-white/35">/</span>
                <span class="font-bold text-brass-light">About BookingHai</span>
            </nav>

            <div class="grid items-center gap-10 lg:grid-cols-12">
                <div class="lg:col-span-7">
                    <div class="bh-brand-chip-dark">
                        <span class="bh-mini-icon-disc">
                            <img src="<?php echo e($bhLogoIcon); ?>" alt="BookingHai" class="h-full w-full object-contain">
                        </span>
                        <span
                            class="text-brass-light"><?php echo e($cleanTerm($cmsAbout['eyebrow'] ?? null, 'BookingHai · Our Heritage & Vision')); ?></span>
                    </div>

                    <h1 class="mt-3 font-serif text-3xl font-bold leading-tight text-white sm:text-5xl lg:text-6xl">
                        <span class="bh-text-shimmer">
                            <?php echo e($cleanTerm($cmsAbout['heading'] ?? ($organization?->legal_name ?? null), 'BookingHai Hospitality Collection')); ?>

                        </span>
                    </h1>

                    <p class="mt-4 max-w-2xl text-base leading-relaxed text-alabaster/85 sm:text-lg">
                        <?php echo e($cleanTerm($cmsAbout['lead'] ?? null, 'Blending calm residential warmth with server-verified hospitality governance across Mukundapur, Salt Lake Sector V, and Ballygunge.')); ?>

                    </p>

                    <div class="mt-6 flex flex-wrap items-center gap-3.5">
                        <a href="<?php echo e(route('properties.index')); ?>" wire:navigate data-magnetic
                            class="btn-aurora-gold bh-btn-shine inline-flex items-center gap-2 rounded-full px-7 py-3 text-xs font-bold uppercase tracking-widest shadow-xl">
                            <span>Explore Our Properties</span>
                            <span aria-hidden="true">&rarr;</span>
                        </a>
                        <a href="<?php echo e(route('book')); ?>" wire:navigate
                            class="rounded-full border border-white/25 bg-white/10 px-6 py-3 text-xs font-bold uppercase tracking-wider text-white backdrop-blur-md transition hover:bg-white/20">
                            Reserve Direct
                        </a>
                    </div>
                </div>

                
                <div class="lg:col-span-5">
                    <div
                        class="glass-card-dark hcn-conic-frame hcn-ultra-card hcn-levitate group relative overflow-hidden rounded-3xl p-3.5 shadow-2xl">
                        <div class="relative overflow-hidden rounded-2xl bg-obsidian" style="height: 256px;">
                            <img src="/images/hospitality/kolkata-heritage-lounge.svg"
                                alt="BookingHai Kolkata Heritage Veranda Lounge"
                                onerror="this.onerror=null;this.src='/images/hospitality/hero-sanctuary.svg';"
                                class="bh-cover-img hcn-kenburns hcn-img-zoom">
                            <div
                                class="pointer-events-none absolute inset-0 bg-gradient-to-t from-midnight/95 via-midnight/25 to-transparent">
                            </div>

                            <span class="bh-wordmark-badge absolute top-3.5 left-3.5">
                                <img src="<?php echo e($bhLogoFull); ?>" alt="BookingHai"
                                    style="height: 19px; width: auto; object-fit: contain;">
                            </span>

                            <span
                                class="absolute top-3.5 right-3.5 rounded-full border border-emerald-400/35 bg-midnight/85 px-3 py-1 font-mono text-[10px] font-bold text-emerald-300 backdrop-blur-md">
                                EST. KOLKATA
                            </span>

                            <div
                                class="absolute bottom-4 left-4 right-4 flex items-end justify-between text-xs text-alabaster">
                                <div>
                                    <span
                                        class="block text-[10px] font-bold uppercase tracking-wider text-brass-light">Direct
                                        Hospitality Standard</span>
                                    <span class="font-serif text-lg font-bold text-white sm:text-xl">Restored Kolkata
                                        Architecture</span>
                                </div>
                                <span
                                    class="rounded-xl border border-white/15 bg-white/10 px-2.5 py-1 font-mono text-[10px] font-semibold text-alabaster backdrop-blur-md">
                                    SAC 996311
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    
    
    
    <section class="bh-about-body relative">
        <div
            class="aurora-orb pointer-events-none absolute top-32 -left-24 h-80 w-80 rounded-full bg-aurora-emerald/10 blur-3xl">
        </div>
        <div
            class="aurora-orb-slow pointer-events-none absolute bottom-24 -right-24 h-80 w-80 rounded-full bg-aurora-indigo/10 blur-3xl">
        </div>

        <div class="bh-about-stack relative mx-auto max-w-6xl px-4 sm:px-6 lg:px-8">

            
            <div class="grid gap-6 md:grid-cols-3">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = [['img' => '/images/hospitality/mukundapur-suite.svg', 'fallback' => '/images/hospitality/hero-sanctuary.svg', 'badge' => 'Mukundapur Hub', 'title' => 'Calm Medical & Family Suites', 'anim' => 'hcn-levitate'], ['img' => '/images/hospitality/saltlake-pods.svg', 'fallback' => '/images/hospitality/hero-sanctuary.svg', 'badge' => 'Salt Lake Sector V', 'title' => 'Acoustic Co-Living Capsule Pods', 'anim' => 'hcn-levitate-delayed'], ['img' => '/images/hospitality/ballygunge-heritage.svg', 'fallback' => '/images/hospitality/kolkata-heritage-lounge.svg', 'badge' => 'Ballygunge Place', 'title' => 'South Kolkata Colonial Residence', 'anim' => 'hcn-levitate']]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $frame): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                    <div class="<?php echo e($frame['anim']); ?>">
                        <div class="glass-card hcn-conic-frame hcn-ultra-card group overflow-hidden rounded-3xl p-2">
                            <div class="bh-triptych-media">
                                <img src="<?php echo e($frame['img']); ?>" alt="<?php echo e($frame['title']); ?>"
                                    onerror="this.onerror=null;this.src='<?php echo e($frame['fallback']); ?>';"
                                    class="bh-cover-img hcn-kenburns hcn-img-zoom">
                                <div
                                    class="pointer-events-none absolute inset-0 bg-gradient-to-t from-midnight/95 via-midnight/25 to-transparent">
                                </div>
                                <span
                                    class="absolute top-3 left-3 rounded-full border border-white/20 bg-midnight/85 px-3 py-1 text-[10px] font-bold uppercase tracking-wider text-brass-light backdrop-blur-md">
                                    <?php echo e($frame['badge']); ?>

                                </span>
                                <span
                                    class="absolute top-3 right-3 flex h-7 w-7 items-center justify-center rounded-full bg-white p-1 shadow-md">
                                    <img src="<?php echo e($bhLogoIcon); ?>" alt="BookingHai"
                                        class="h-full w-full object-contain">
                                </span>
                                <h3
                                    class="absolute bottom-3.5 left-4 right-4 font-serif text-xl font-bold text-white transition duration-300 group-hover:-translate-y-1">
                                    <?php echo e($frame['title']); ?>

                                </h3>
                            </div>
                        </div>
                    </div>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
            </div>

            
            <div class="glass-card hcn-ultra-card overflow-hidden rounded-3xl p-7 sm:p-10">
                <div class="relative z-10 grid items-center gap-8 lg:grid-cols-12">
                    <div class="lg:col-span-7">
                        <div class="bh-brand-chip" style="margin-bottom: 0.85rem;">
                            <span class="bh-mini-icon-disc">
                                <img src="<?php echo e($bhLogoIcon); ?>" alt="BookingHai" class="h-full w-full object-contain">
                            </span>
                            <span>BookingHai Hospitality Philosophy</span>
                        </div>

                        <h2 class="font-serif text-3xl font-bold text-obsidian sm:text-4xl">
                            Quiet Residential Warmth Meets Operational Rigour
                        </h2>

                        <p class="mt-4 text-sm leading-relaxed text-charcoal/85 sm:text-base">
                            <?php echo e($cleanTerm($cmsAbout['story_body'] ?? '')); ?>

                        </p>

                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($organization): ?>
                            <div
                                class="mt-6 flex flex-wrap gap-2.5 border-t border-sandstone/75 pt-5 text-xs text-charcoal/85">
                                <span class="rounded-full border border-sandstone bg-linen px-3.5 py-1.5">
                                    <strong class="text-obsidian">HQ:</strong>
                                    <?php echo e($organization->headquarters_address); ?>

                                </span>
                                <span class="rounded-full border border-sandstone bg-linen px-3.5 py-1.5 font-mono">
                                    <strong class="font-sans text-obsidian">Desk:</strong>
                                    <?php echo e($organization->primary_phone); ?>

                                </span>
                                <span
                                    class="rounded-full border border-emerald-500/25 bg-emerald-500/10 px-3.5 py-1.5 font-semibold text-emerald-800">
                                    ✓ SAC 996311 Multi-Property GST Ledger
                                </span>
                            </div>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </div>

                    <div class="grid grid-cols-2 gap-3.5 lg:col-span-5">
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $cmsStats; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $sIdx => $st): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                            <?php $stBg = $st['image'] ?? $visualPool[$sIdx % count($visualPool)]; ?>
                            <div class="bh-stat-tile">
                                <img src="<?php echo e($stBg); ?>" alt="" class="bh-stat-watermark">
                                <p class="relative z-10 font-serif text-3xl font-bold text-obsidian sm:text-4xl"
                                    data-counter="<?php echo e($st['value'] ?? 0); ?>"
                                    data-decimals="<?php echo e($st['decimals'] ?? 0); ?>"
                                    data-suffix="<?php echo e($st['suffix'] ?? ''); ?>">
                                    <?php echo e($st['value'] ?? 0); ?><?php echo e($st['suffix'] ?? ''); ?>

                                </p>
                                <p class="relative z-10 mt-1.5 text-xs font-bold text-aurora-indigo">
                                    <?php echo e($cleanTerm($st['label'] ?? '')); ?>

                                </p>
                            </div>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                    </div>
                </div>
            </div>

            
            <div>
                <div class="bh-section-header flex flex-wrap items-end justify-between gap-4">
                    <div>
                        <p class="text-[11px] font-bold uppercase tracking-[0.22em] text-aurora-indigo">Our Journey</p>
                        <h2 class="mt-1 font-serif text-3xl font-bold text-obsidian sm:text-4xl">
                            BookingHai Milestones Across <span class="gradient-text-vivid">Kolkata</span>
                        </h2>
                    </div>
                    <span class="bh-wordmark-badge">
                        <img src="<?php echo e($bhLogoFull); ?>" alt="BookingHai"
                            style="height: 20px; width: auto; object-fit: contain;">
                    </span>
                </div>

                <div class="grid gap-6 md:grid-cols-2 lg:grid-cols-4">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $cmsAbout['milestones'] ?? []; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $mIdx => $ms): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                        <?php $msPhoto = $ms['image'] ?? $visualPool[$mIdx % count($visualPool)]; ?>
                        <article class="glass-card hcn-ultra-card group flex flex-col overflow-hidden rounded-3xl">
                            <div class="bh-milestone-media">
                                <img src="<?php echo e($msPhoto); ?>" alt="<?php echo e($cleanTerm($ms['title'] ?? 'Milestone')); ?>"
                                    onerror="this.onerror=null;this.src='/images/hospitality/hero-sanctuary.svg';"
                                    class="bh-cover-img hcn-img-zoom opacity-85">
                                <div
                                    class="pointer-events-none absolute inset-0 bg-gradient-to-t from-midnight/90 via-midnight/30 to-transparent">
                                </div>
                                <span
                                    class="absolute bottom-3 left-4 inline-flex rounded-full bg-gradient-to-r from-emerald-deep to-aurora-indigo px-3 py-1 font-mono text-xs font-bold text-white shadow-md">
                                    <?php echo e($ms['year'] ?? ''); ?>

                                </span>
                                <span
                                    class="absolute top-3 right-3 flex h-6 w-6 items-center justify-center rounded-full bg-white p-0.5 shadow-sm">
                                    <img src="<?php echo e($bhLogoIcon); ?>" alt="BookingHai"
                                        class="h-full w-full object-contain">
                                </span>
                            </div>
                            <div class="relative z-10 flex-1 p-6">
                                <h3
                                    class="font-serif text-xl font-bold text-obsidian transition group-hover:text-aurora-indigo">
                                    <?php echo e($cleanTerm($ms['title'] ?? '')); ?>

                                </h3>
                                <p class="mt-2 text-xs leading-relaxed text-charcoal/80">
                                    <?php echo e($cleanTerm($ms['description'] ?? '')); ?>

                                </p>
                            </div>
                        </article>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                </div>
            </div>

            
            <div>
                <div class="bh-section-header-center">
                    <div class="bh-brand-chip" style="margin-bottom: 0.75rem;">
                        <span class="bh-mini-icon-disc">
                            <img src="<?php echo e($bhLogoIcon); ?>" alt="BookingHai" class="h-full w-full object-contain">
                        </span>
                        <span>BookingHai Core Standards</span>
                    </div>
                    <h2 class="font-serif text-3xl font-bold text-obsidian sm:text-4xl">
                        Principles That Govern Every Stay
                    </h2>
                </div>

                <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $cmsAbout['values'] ?? []; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $vIdx => $val): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                        <?php
                            $badge = $accentBadges[$val['accent'] ?? 'emerald'] ?? $accentBadges['emerald'];
                            $valPhoto = $val['image'] ?? $visualPool[($vIdx + 2) % count($visualPool)];
                        ?>
                        <div class="glass-card hcn-ultra-card group flex flex-col overflow-hidden rounded-3xl">
                            <div class="bh-value-media">
                                <img src="<?php echo e($valPhoto); ?>" alt="<?php echo e($cleanTerm($val['title'] ?? '')); ?>"
                                    onerror="this.onerror=null;this.src='/images/hospitality/concierge-welcome.svg';"
                                    class="bh-cover-img hcn-img-zoom opacity-85">
                                <div
                                    class="pointer-events-none absolute inset-0 bg-gradient-to-t from-midnight/90 via-midnight/30 to-transparent">
                                </div>
                                <span
                                    class="absolute top-3.5 left-3.5 rounded-full border bg-white/95 px-2.5 py-0.5 text-[10px] font-bold uppercase tracking-wider shadow-xs <?php echo e($badge); ?>">
                                    BookingHai Standard
                                </span>
                            </div>
                            <div class="relative z-10 flex-1 p-6">
                                <h3 class="font-serif text-lg font-bold text-obsidian">
                                    <?php echo e($cleanTerm($val['title'] ?? '')); ?></h3>
                                <p class="mt-2 text-xs leading-relaxed text-charcoal/80">
                                    <?php echo e($cleanTerm($val['description'] ?? '')); ?></p>
                            </div>
                        </div>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                </div>
            </div>

            
            <div class="glass-card hcn-conic-frame hcn-ultra-card rounded-3xl p-6 sm:p-9">
                <div class="relative z-10">
                    <div class="flex flex-wrap items-end justify-between gap-4" style="margin-bottom: 1.5rem;">
                        <div>
                            <p class="text-[11px] font-bold uppercase tracking-[0.22em] text-aurora-emerald">
                                Server-Verified Inventory Matrix</p>
                            <h2 class="mt-1 font-serif text-2xl font-bold text-obsidian sm:text-3xl">
                                Live BookingHai Kolkata Portfolio Directory
                            </h2>
                        </div>
                        <a href="<?php echo e(route('properties.index')); ?>" wire:navigate
                            class="rounded-full border border-sandstone bg-white px-5 py-2 text-xs font-bold text-aurora-indigo shadow-2xs transition hover:border-aurora-indigo">
                            Check Live Tariffs &rarr;
                        </a>
                    </div>

                    <div class="hcn-inner-scroll overflow-x-auto rounded-2xl border border-sandstone/80">
                        <table class="min-w-full divide-y divide-sandstone text-left text-xs" data-page-size="5"
                            data-pager-key="about-props-tbl">
                            <thead class="bg-linen/90 text-[11px] uppercase tracking-wider text-charcoal/80">
                                <tr>
                                    <th class="px-4 py-3.5 font-bold">BookingHai Property</th>
                                    <th class="px-4 py-3.5 font-bold">Code</th>
                                    <th class="px-4 py-3.5 font-bold">Category</th>
                                    <th class="px-4 py-3.5 font-bold">District</th>
                                    <th class="px-4 py-3.5 font-bold">Inventory Scale</th>
                                    <th class="px-4 py-3.5 font-bold">Check-In / Out</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-sandstone/70 bg-white/90">
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $properties; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                                    <?php
                                        $pThumb =
                                            $p->allGalleryImages()[0] ?? $p->hero_image ?:
                                            '/images/hospitality/mukundapur-suite.svg';
                                    ?>
                                    <tr class="transition hover:bg-aurora-indigo/[0.04]">
                                        <td class="px-4 py-3.5">
                                            <a href="<?php echo e(route('properties.show', $p->slug)); ?>" wire:navigate
                                                class="inline-flex items-center gap-3 font-semibold text-obsidian hover:text-aurora-indigo">
                                                <img src="<?php echo e($pThumb); ?>" alt="<?php echo e($cleanTerm($p->name)); ?>"
                                                    onerror="this.onerror=null;this.src='/images/hospitality/mukundapur-suite.svg';"
                                                    style="width: 48px; height: 36px; object-fit: cover;"
                                                    class="shrink-0 rounded-lg border border-sandstone">
                                                <span><?php echo e($p->name); ?></span>
                                            </a>
                                        </td>
                                        <td class="px-4 py-3.5">
                                            <span
                                                class="rounded-md bg-emerald-500/12 px-2.5 py-1 font-mono font-bold text-aurora-emerald">
                                                <?php echo e($cleanTerm($p->code)); ?>

                                            </span>
                                        </td>
                                        <td class="px-4 py-3.5 font-medium text-obsidian/80"><?php echo e($p->type->label()); ?>

                                        </td>
                                        <td class="px-4 py-3.5 text-charcoal/80"><?php echo e($p->area); ?>,
                                            <?php echo e($p->city); ?></td>
                                        <td class="px-4 py-3.5 font-mono text-obsidian/85">
                                            <?php echo e($p->room_types_count); ?> types &middot; <?php echo e($p->rooms_count); ?>

                                            rooms<?php echo e($p->beds_count > 0 ? ' · ' . $p->beds_count . ' pods' : ''); ?>

                                        </td>
                                        <td class="px-4 py-3.5 font-mono text-obsidian/75">
                                            <?php echo e($p->check_in_time ?? '13:00'); ?> / <?php echo e($p->check_out_time ?? '11:00'); ?>

                                            IST
                                        </td>
                                    </tr>
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            
            <div
                class="aurora-hero-mesh hcn-conic-frame hcn-ultra-card relative overflow-hidden rounded-3xl p-8 text-alabaster shadow-2xl sm:p-11">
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
                                <img src="<?php echo e($bhLogoFull); ?>" alt="BookingHai"
                                    style="height: 20px; width: auto; object-fit: contain;">
                            </span>
                            <span class="text-[11px] font-bold uppercase tracking-[0.22em] text-brass-light">Direct
                                Kolkata Collection</span>
                        </div>
                        <h3 class="font-serif text-2xl font-bold text-white sm:text-3xl">
                            Experience BookingHai Hospitality on Your Next Kolkata Visit
                        </h3>
                        <p class="mt-2 text-sm leading-relaxed text-alabaster/80">
                            Lock suites or capsule pods directly with automated SAC 996311 GST billing and 24×7 local
                            concierge care.
                        </p>
                    </div>

                    <div class="flex flex-wrap gap-3">
                        <a href="<?php echo e(route('book')); ?>" wire:navigate data-magnetic
                            class="btn-aurora-gold bh-btn-shine rounded-full px-7 py-3.5 text-xs font-bold uppercase tracking-widest shadow-xl">
                            Book Live Now &rarr;
                        </a>
                        <a href="<?php echo e(route('contact')); ?>" wire:navigate
                            class="rounded-full border border-white/25 bg-white/10 px-6 py-3.5 text-xs font-bold uppercase tracking-widest text-white transition hover:bg-white/20">
                            Contact Concierge
                        </a>
                    </div>
                </div>
            </div>

        </div>
    </section>
</div>
<?php /**PATH C:\abhi_workspace\hcn_new1\hcn\resources\views/livewire/public-site/about-page.blade.php ENDPATH**/ ?>