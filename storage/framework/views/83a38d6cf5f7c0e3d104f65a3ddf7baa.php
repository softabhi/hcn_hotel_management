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

    $couponVisualFallbacks = [
        '/images/hospitality/hero-sanctuary.svg',
        '/images/hospitality/mukundapur-suite.svg',
        '/images/hospitality/rooftop-infinity-pool.svg',
        '/images/hospitality/kolkata-heritage-lounge.svg',
        '/images/hospitality/culinary-thali-art.svg',
        '/images/hospitality/concierge-welcome.svg',
    ];

    $couponCount = $coupons->count();
?>

<div class="relative overflow-x-clip" x-data="{
    copiedCode: null,
    copyVoucher(code) {
        if (navigator.clipboard) {
            navigator.clipboard.writeText(code);
        }
        this.copiedCode = code;
        setTimeout(() => {
            if (this.copiedCode === code) this.copiedCode = null;
        }, 2200);
    }
}"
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
        'preloaderSubtitle' => 'Applying BookingHai Direct Privilege Tariffs',
    ], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

    <style>
        @keyframes bhOffKenBurns {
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

        @keyframes bhOffSheen {
            0% {
                transform: translateX(-140%) skewX(-18deg);
            }

            100% {
                transform: translateX(240%) skewX(-18deg);
            }
        }

        @keyframes bhOffGradientShift {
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

        @keyframes bhOffBtnBeam {
            0% {
                transform: translateX(-160%) skewX(-22deg);
            }

            45%,
            100% {
                transform: translateX(260%) skewX(-22deg);
            }
        }

        @keyframes bhOffFloat {

            0%,
            100% {
                transform: translateY(0px);
            }

            50% {
                transform: translateY(-6px);
            }
        }

        .hcn-kenburns {
            animation: bhOffKenBurns 22s ease-in-out infinite;
            will-change: transform;
        }

        .hcn-levitate {
            animation: bhOffFloat 5.8s ease-in-out infinite;
        }

        .hcn-levitate-delayed {
            animation: bhOffFloat 7.2s ease-in-out 1.6s infinite;
        }

        .bh-text-shimmer {
            background: linear-gradient(110deg, #ff9900 0%, #e2c777 28%, #10b981 58%, #38bdf8 82%, #ff9900 100%);
            background-size: 240% auto;
            -webkit-background-clip: text;
            background-clip: text;
            -webkit-text-fill-color: transparent;
            animation: bhOffGradientShift 6.5s linear infinite;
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
            animation: bhOffSheen 1.1s cubic-bezier(0.22, 1, 0.36, 1);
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
            animation: bhOffGradientShift 7s ease infinite;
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
            animation: bhOffBtnBeam 3.8s cubic-bezier(0.22, 1, 0.36, 1) infinite;
            pointer-events: none;
        }

        .bh-brand-chip {
            display: inline-flex;
            align-items: center;
            gap: 0.45rem;
            padding: 0.3rem 0.85rem 0.3rem 0.35rem;
            border-radius: 9999px;
            background: rgba(255, 255, 255, 0.96);
            border: 1px solid rgba(15, 23, 42, 0.09);
            box-shadow: 0 4px 14px rgba(10, 18, 36, 0.07);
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

        .bh-voucher-grid {
            display: grid;
            grid-template-columns: 1fr;
            gap: 1.75rem;
        }

        @media (min-width: 768px) {
            .bh-voucher-grid.is-pair {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .bh-voucher-grid.is-multi {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media (min-width: 1024px) {
            .bh-voucher-grid.is-multi {
                grid-template-columns: repeat(3, minmax(0, 1fr));
            }
        }

        .bh-voucher-media {
            position: relative;
            height: 184px !important;
            width: 100%;
            overflow: hidden;
            background-color: #0b1220;
        }

        .bh-voucher-media-img {
            position: absolute;
            inset: 0;
            width: 100% !important;
            height: 100% !important;
            object-fit: cover !important;
            display: block;
        }

        .bh-corridor-banner {
            position: relative;
            height: 152px !important;
            width: 100%;
            overflow: hidden;
            background-color: #0b1220;
            border-radius: 1rem;
        }
    </style>

    
    
    
    <section class="aurora-hero-mesh relative overflow-hidden text-alabaster"
        style="padding-top: 9.75rem; padding-bottom: 5.25rem;">
        <img src="https://images.unsplash.com/photo-1496372412473-e8548ffd82bc?auto=format&fit=crop&w=1920&q=80"
            srcset="https://images.unsplash.com/photo-1496372412473-e8548ffd82bc?auto=format&fit=crop&w=640&q=75 640w,
                    https://images.unsplash.com/photo-1496372412473-e8548ffd82bc?auto=format&fit=crop&w=1280&q=80 1280w,
                    https://images.unsplash.com/photo-1496372412473-e8548ffd82bc?auto=format&fit=crop&w=1920&q=80 1920w"
            sizes="100vw"
            alt="Kolkata City Skyline"
            onerror="this.onerror=null;this.src='/images/kolkata/victoria-memorial.jpg';"
            class="hcn-kenburns pointer-events-none absolute inset-0 h-full w-full object-cover"
            style="object-position: center; opacity: 0.56;">
        <!-- <div class="pointer-events-none absolute inset-0 bg-gradient-to-b from-midnight/90 via-midnight/85 to-midnight">
        </div> -->
        <div
            class="aurora-orb pointer-events-none absolute -top-20 right-10 h-72 w-72 rounded-full bg-brass/30 blur-3xl">
        </div>
        <div
            class="aurora-orb-slow pointer-events-none absolute -bottom-16 left-0 h-80 w-80 rounded-full bg-aurora-emerald/30 blur-3xl">
        </div>

        <div class="relative z-10 mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">

            
            <div
                style="display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 1rem; margin-bottom: 2.5rem;">
                <nav aria-label="Breadcrumb"
                    style="display: inline-flex; align-items: center; gap: 0.55rem; padding: 0.5rem 1.1rem; border-radius: 9999px; background: rgba(255, 255, 255, 0.1); border: 1px solid rgba(255, 255, 255, 0.22); backdrop-filter: blur(12px); font-size: 0.75rem; color: rgba(248, 250, 252, 0.88);">
                    <a href="<?php echo e(route('home')); ?>" wire:navigate
                        style="display: inline-flex; align-items: center; gap: 0.45rem; font-weight: 600; color: #ffffff;">
                        <span class="bh-mini-icon-disc" style="width: 17px; height: 17px;">
                            <img src="<?php echo e($bhLogoIcon); ?>" alt="BookingHai" class="h-full w-full object-contain">
                        </span>
                        <span>Home</span>
                    </a>
                    <span style="opacity: 0.4;">/</span>
                    <span class="font-bold text-brass-light">Packages &amp; Direct Privileges</span>
                </nav>

                <div
                    style="display: inline-flex; align-items: center; gap: 0.5rem; padding: 0.35rem 1rem 0.35rem 0.38rem; border-radius: 9999px; background: rgba(255, 255, 255, 0.12); border: 1px solid rgba(255, 255, 255, 0.24); backdrop-filter: blur(14px); font-size: 10px; font-weight: 800; letter-spacing: 0.18em; text-transform: uppercase;">
                    <span class="bh-mini-icon-disc" style="width: 18px; height: 18px;">
                        <img src="<?php echo e($bhLogoIcon); ?>" alt="BookingHai" class="h-full w-full object-contain">
                    </span>
                    <span class="text-brass-light">BookingHai Seasonal Offers &amp; Direct Privileges</span>
                </div>
            </div>

            <div class="grid items-center gap-10 lg:grid-cols-12">
                <div class="lg:col-span-7" style="display: flex; flex-direction: column; gap: 1.35rem;">
                    <h1 class="font-serif text-3xl font-bold leading-[1.08] text-white sm:text-5xl lg:text-6xl"
                        style="margin: 0;">
                        Direct Rate Advantages &amp; <span class="bh-text-shimmer">Corporate Stay Blocks</span>
                    </h1>

                    <p class="max-w-2xl text-sm leading-relaxed text-alabaster/85 sm:text-base" style="margin: 0;">
                        Save instantly when reserving through the official <strong>BookingHai</strong> direct booking
                        engine — zero OTA commissions, instant 30-minute room locks, and itemized SAC 996311 GST billing
                        across Kolkata.
                    </p>

                    <div class="flex flex-wrap items-center gap-3.5" style="padding-top: 0.5rem;">
                        <a href="<?php echo e(route('book', ['coupon' => 'WELCOME10'])); ?>" wire:navigate data-magnetic
                            class="btn-aurora-gold bh-btn-shine inline-flex items-center gap-2 rounded-full px-7 py-3.5 text-xs font-bold uppercase tracking-widest shadow-xl">
                            <span>Redeem WELCOME10 Direct</span>
                            <span aria-hidden="true">&rarr;</span>
                        </a>
                        <a href="<?php echo e(route('contact')); ?>" wire:navigate
                            class="rounded-full border border-white/25 bg-white/10 px-6 py-3.5 text-xs font-bold uppercase tracking-wider text-white backdrop-blur-md transition hover:bg-white/20">
                            Request Corporate Rate Deck
                        </a>
                    </div>
                </div>

                
                <div class="grid grid-cols-2 gap-4 lg:col-span-5">
                    <div
                        class="glass-card-dark hcn-conic-frame hcn-ultra-card hcn-levitate group overflow-hidden rounded-3xl p-2.5 shadow-2xl">
                        <div class="relative overflow-hidden rounded-2xl bg-obsidian" style="height: 196px;">
                            <img src="/images/hospitality/rooftop-infinity-pool.svg"
                                alt="Rooftop Infinity Pool Privilege"
                                onerror="this.onerror=null;this.src='/images/hospitality/hero-sanctuary.svg';"
                                class="bh-voucher-media-img hcn-kenburns hcn-img-zoom">
                            <div
                                class="pointer-events-none absolute inset-0 bg-gradient-to-t from-midnight/95 via-midnight/25 to-transparent">
                            </div>
                            <span
                                class="absolute top-3 left-3 flex h-7 w-7 items-center justify-center rounded-full bg-white p-1 shadow-md">
                                <img src="<?php echo e($bhLogoIcon); ?>" alt="BookingHai" class="h-full w-full object-contain">
                            </span>
                            <div class="absolute bottom-3.5 left-3.5 right-3.5 text-white">
                                <span
                                    class="block text-[9px] font-bold uppercase tracking-widest text-brass-light">BookingHai
                                    Perk 01</span>
                                <span class="mt-0.5 block font-serif text-sm font-bold sm:text-base">Pool &amp; Extended
                                    Stay Perks</span>
                            </div>
                        </div>
                    </div>

                    <div
                        class="glass-card-dark hcn-conic-frame hcn-ultra-card hcn-levitate-delayed group overflow-hidden rounded-3xl p-2.5 shadow-2xl">
                        <div class="relative overflow-hidden rounded-2xl bg-obsidian" style="height: 196px;">
                            <img src="/images/hospitality/culinary-thali-art.svg"
                                alt="Complimentary Welcome Tea & Dining"
                                onerror="this.onerror=null;this.src='/images/hospitality/kolkata-heritage-lounge.svg';"
                                class="bh-voucher-media-img hcn-kenburns hcn-img-zoom">
                            <div
                                class="pointer-events-none absolute inset-0 bg-gradient-to-t from-midnight/95 via-midnight/25 to-transparent">
                            </div>
                            <span
                                class="absolute top-3 right-3 rounded-full bg-emerald-500/90 px-2.5 py-0.5 text-[9px] font-bold uppercase tracking-wider text-white backdrop-blur-md">
                                Zero OTA Fee
                            </span>
                            <div class="absolute bottom-3.5 left-3.5 right-3.5 text-white">
                                <span
                                    class="block text-[9px] font-bold uppercase tracking-widest text-brass-light">BookingHai
                                    Perk 02</span>
                                <span class="mt-0.5 block font-serif text-sm font-bold sm:text-base">Direct Dining &amp;
                                    Tea Credits</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    
    
    
    <section class="relative" style="padding-top: 4.25rem; padding-bottom: 5.5rem;">
        <div
            class="aurora-orb pointer-events-none absolute top-32 -left-24 h-80 w-80 rounded-full bg-aurora-emerald/10 blur-3xl">
        </div>
        <div
            class="aurora-orb-slow pointer-events-none absolute bottom-20 -right-24 h-80 w-80 rounded-full bg-aurora-indigo/10 blur-3xl">
        </div>

        <div class="relative mx-auto max-w-7xl px-4 sm:px-6 lg:px-8"
            style="display: flex; flex-direction: column; gap: 4rem;">

            
            <div>
                <div class="flex flex-wrap items-end justify-between gap-4" style="margin-bottom: 1.85rem;">
                    <div>
                        <div class="bh-brand-chip" style="margin-bottom: 0.75rem;">
                            <span class="bh-mini-icon-disc">
                                <img src="<?php echo e($bhLogoIcon); ?>" alt="BookingHai" class="h-full w-full object-contain">
                            </span>
                            <span>BookingHai Instant Promo Codes</span>
                        </div>
                        <h2 class="font-serif text-3xl font-bold text-obsidian sm:text-4xl">
                            Active Direct Voucher Ledger
                        </h2>
                        <p class="mt-1 text-xs text-charcoal/70 sm:text-sm">
                            Tap any voucher code to copy instantly or apply directly into the live checkout funnel.
                        </p>
                    </div>

                    <a href="<?php echo e(route('book')); ?>" wire:navigate data-magnetic
                        class="btn-aurora bh-btn-shine inline-flex items-center gap-2 rounded-full px-6 py-3 text-xs font-bold uppercase tracking-wider text-white shadow-lg">
                        <span>Proceed to BookingHai Checkout</span>
                        <span aria-hidden="true">&rarr;</span>
                    </a>
                </div>

                <div class="bh-voucher-grid <?php echo e($couponCount === 2 ? 'is-pair' : ($couponCount >= 3 ? 'is-multi' : '')); ?>"
                    data-js-list data-page-size="6" data-pager-key="offers-coupons-list">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $coupons; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cIdx => $cp): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                        <?php
                            $cpPhoto =
                                $cp->property?->hero_image ??
                                ($cp->property?->gallery_json[0] ??
                                    (null ?? $couponVisualFallbacks[$cIdx % count($couponVisualFallbacks)]));

                            $rawType =
                                $cp->discount_type instanceof \BackedEnum
                                    ? (string) $cp->discount_type->value
                                    : ($cp->discount_type instanceof \UnitEnum
                                        ? $cp->discount_type->name
                                        : (string) $cp->discount_type);
                            $isPercentDiscount = in_array(strtolower(trim($rawType)), ['percent', 'percentage'], true);
                            $discountBadgeLabel = $isPercentDiscount
                                ? number_format((float) $cp->discount_value, 0) . '% OFF'
                                : '₹' . number_format((float) $cp->discount_value, 0) . ' OFF';

                            $resolvedVoucherTitle = $cleanTerm(
                                $cp->name ?: $cp->title ?? null,
                                $isPercentDiscount
                                    ? number_format((float) $cp->discount_value, 0) . '% Direct Booking Privilege'
                                    : '₹' . number_format((float) $cp->discount_value, 0) . ' Instant Tariff Privilege',
                            );
                        ?>
                        <article
                            class="glass-card hcn-conic-frame hcn-ultra-card group flex flex-col justify-between overflow-hidden rounded-3xl">
                            <div class="bh-voucher-media">
                                <img src="<?php echo e($cpPhoto); ?>" alt="<?php echo e($resolvedVoucherTitle); ?>"
                                    onerror="this.onerror=null;this.src='/images/hospitality/hero-sanctuary.svg';"
                                    class="bh-voucher-media-img hcn-img-zoom opacity-90">
                                <div
                                    class="pointer-events-none absolute inset-0 bg-gradient-to-t from-midnight/95 via-midnight/35 to-midnight/15">
                                </div>

                                <span
                                    class="absolute top-4 left-4 rounded-full border border-white/20 bg-midnight/85 px-3.5 py-1 text-[10px] font-bold uppercase tracking-wider text-brass-light backdrop-blur-md">
                                    <?php echo e($cp->property ? 'Property Exclusive' : 'All Kolkata Properties'); ?>

                                </span>

                                <span
                                    class="absolute top-4 right-4 flex h-9 w-9 items-center justify-center rounded-xl bg-white p-1.5 shadow-lg">
                                    <img src="<?php echo e($bhLogoIcon); ?>" alt="BookingHai"
                                        class="h-full w-full object-contain">
                                </span>

                                <div
                                    class="absolute bottom-3.5 left-4 right-4 flex items-center justify-between gap-2">
                                    <button type="button" @click="copyVoucher('<?php echo e($cp->code); ?>')"
                                        title="Click to copy promo code"
                                        class="inline-flex items-center gap-2 rounded-xl bg-gradient-to-r from-emerald-deep to-aurora-indigo px-3.5 py-1.5 font-mono text-xs font-bold tracking-wider text-white shadow-lg ring-1 ring-white/25 transition hover:scale-105">
                                        <span><?php echo e($cp->code); ?></span>
                                        <svg x-show="copiedCode !== '<?php echo e($cp->code); ?>'"
                                            class="h-3.5 w-3.5 text-brass-light" fill="none" viewBox="0 0 24 24"
                                            stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z" />
                                        </svg>
                                        <span x-show="copiedCode === '<?php echo e($cp->code); ?>'" x-cloak
                                            class="text-[10px] font-extrabold text-emerald-300">✓ COPIED</span>
                                    </button>

                                    <span
                                        class="rounded-full border border-brass-light/50 bg-midnight/90 px-3.5 py-1 font-mono text-xs font-extrabold text-brass-light shadow-md backdrop-blur-md">
                                        <?php echo e($discountBadgeLabel); ?>

                                    </span>
                                </div>
                            </div>

                            <div class="relative z-10 flex flex-1 flex-col justify-between p-6">
                                <div>
                                    <h3
                                        class="font-serif text-2xl font-bold text-obsidian transition group-hover:text-aurora-indigo">
                                        <?php echo e($resolvedVoucherTitle); ?>

                                    </h3>

                                    <p class="mt-1.5 text-xs leading-relaxed text-charcoal/80 sm:text-sm">
                                        <?php echo e($cp->property ? 'Exclusive to ' . $cleanTerm($cp->property->name) : 'Valid across all BookingHai properties in Mukundapur, Salt Lake & Ballygunge'); ?>

                                    </p>

                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!empty($cp->description)): ?>
                                        <p class="mt-1.5 text-xs text-obsidian/65"><?php echo e($cleanTerm($cp->description)); ?>

                                        </p>
                                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                                    <div class="mt-4 flex flex-wrap items-center gap-2">
                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($cp->min_nights && $cp->min_nights > 1): ?>
                                            <span
                                                class="rounded-full border border-aurora-indigo/25 bg-aurora-indigo/10 px-3 py-1 font-mono text-[11px] font-bold text-aurora-indigo">
                                                Min <?php echo e($cp->min_nights); ?> Nights
                                            </span>
                                        <?php else: ?>
                                            <span
                                                class="rounded-full border border-emerald-500/25 bg-emerald-500/12 px-3 py-1 font-mono text-[11px] font-bold text-emerald-800">
                                                ✓ 1+ Night Eligible
                                            </span>
                                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                        <span
                                            class="rounded-full border border-sandstone bg-linen px-3 py-1 text-[10px] font-bold uppercase tracking-wider text-obsidian/70">
                                            SAC 996311 GST
                                        </span>
                                    </div>
                                </div>

                                <div class="mt-6 flex items-center gap-2.5 border-t border-sandstone/75 pt-4">
                                    <button type="button" @click="copyVoucher('<?php echo e($cp->code); ?>')"
                                        class="inline-flex items-center gap-1.5 rounded-full border border-sandstone bg-white px-4 py-2.5 text-xs font-bold text-obsidian transition hover:border-aurora-indigo hover:text-aurora-indigo">
                                        <span
                                            x-text="copiedCode === '<?php echo e($cp->code); ?>' ? '✓ Copied!' : 'Copy Code'">Copy
                                            Code</span>
                                    </button>
                                    <a href="<?php echo e(route('book', ['coupon' => $cp->code])); ?>" wire:navigate
                                        class="btn-aurora-gold bh-btn-shine inline-flex flex-1 items-center justify-center gap-1.5 rounded-full px-5 py-2.5 text-xs font-bold uppercase tracking-wider shadow-md">
                                        <span>Redeem <?php echo e($cp->code); ?></span>
                                        <span>&rarr;</span>
                                    </a>
                                </div>
                            </div>
                        </article>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                        <div class="glass-card hcn-conic-frame hcn-ultra-card col-span-full rounded-3xl p-10 text-center"
                            data-empty-placeholder>
                            <div class="relative z-10 mx-auto max-w-lg">
                                <div
                                    class="mx-auto mb-3 flex h-14 w-14 items-center justify-center rounded-2xl border border-sandstone bg-white p-2.5 shadow-md">
                                    <img src="<?php echo e($bhLogoIcon); ?>" alt="BookingHai"
                                        class="h-full w-full object-contain">
                                </div>
                                <h3 class="font-serif text-2xl font-bold text-obsidian">Custom Direct &amp; Extended
                                    Stay Tariffs Available</h3>
                                <p class="mt-2 text-xs leading-relaxed text-charcoal/75 sm:text-sm">
                                    Seasonal promotional vouchers are refreshed regularly. Contact the BookingHai 24×7
                                    Desk for bespoke medical, long-stay, or corporate GST rate slabs.
                                </p>
                                <a href="<?php echo e(route('contact')); ?>" wire:navigate
                                    class="btn-aurora bh-btn-shine mt-5 inline-flex rounded-full px-6 py-2.5 text-xs font-bold uppercase tracking-widest text-white">
                                    Message Concierge Desk &rarr;
                                </a>
                            </div>
                        </div>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </div>
            </div>

            
            <div class="glass-card hcn-ultra-card rounded-3xl p-6 sm:p-9">
                <div class="relative z-10">
                    <div class="flex flex-wrap items-end justify-between gap-4" style="margin-bottom: 1.5rem;">
                        <div>
                            <p class="text-[11px] font-bold uppercase tracking-[0.22em] text-aurora-indigo">Structured
                                Rate Architecture</p>
                            <h2 class="mt-1 font-serif text-2xl font-bold text-obsidian sm:text-3xl">
                                Long-Stay, Medical &amp; Corporate Tariff Tiers
                            </h2>
                        </div>
                        <span class="bh-wordmark-badge">
                            <img src="<?php echo e($bhLogoFull); ?>" alt="BookingHai"
                                style="height: 20px; width: auto; object-fit: contain;">
                        </span>
                    </div>

                    <div class="grid gap-4 sm:grid-cols-3" style="margin-bottom: 1.5rem;">
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = [['img' => '/images/hospitality/mukundapur-suite.svg', 'tag' => 'Mukundapur Corridor', 'title' => 'Medical Family Care Stays', 'badge' => '15%–18% Slab'], ['img' => '/images/hospitality/hero-sanctuary.svg', 'tag' => 'Salt Lake Sector V', 'title' => 'Tech Sprint & Pod Passes', 'badge' => 'Up to 20% Off'], ['img' => '/images/hospitality/kolkata-heritage-lounge.svg', 'tag' => 'Ballygunge & Citywide', 'title' => 'Corporate GST Retainers', 'badge' => 'GSTIN Consolidated']]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $tierCard): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                            <div class="bh-corridor-banner group border border-sandstone">
                                <img src="<?php echo e($tierCard['img']); ?>" alt="<?php echo e($tierCard['title']); ?>"
                                    onerror="this.onerror=null;this.src='/images/hospitality/concierge-welcome.svg';"
                                    class="bh-voucher-media-img hcn-img-zoom opacity-85">
                                <div
                                    class="pointer-events-none absolute inset-0 bg-gradient-to-t from-midnight/95 via-midnight/35 to-transparent">
                                </div>
                                <span
                                    class="absolute top-3 right-3 rounded-full bg-midnight/85 px-2.5 py-0.5 font-mono text-[10px] font-bold text-brass-light backdrop-blur-md">
                                    <?php echo e($tierCard['badge']); ?>

                                </span>
                                <div class="absolute bottom-3.5 left-4 right-4 text-white">
                                    <span
                                        class="block text-[9px] font-bold uppercase tracking-widest text-emerald-300"><?php echo e($tierCard['tag']); ?></span>
                                    <h3 class="mt-0.5 font-serif text-base font-bold"><?php echo e($tierCard['title']); ?></h3>
                                </div>
                            </div>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                    </div>

                    <div class="hcn-inner-scroll overflow-x-auto rounded-2xl border border-sandstone/80">
                        <table class="min-w-full divide-y divide-sandstone text-left text-xs" data-page-size="5"
                            data-pager-key="offers-tiers-tbl">
                            <thead class="bg-linen/90 text-[11px] uppercase tracking-wider text-charcoal/80">
                                <tr>
                                    <th class="px-4 py-3.5 font-bold">BookingHai Privilege Program</th>
                                    <th class="px-4 py-3.5 font-bold">Eligibility</th>
                                    <th class="px-4 py-3.5 font-bold">Tariff Savings</th>
                                    <th class="px-4 py-3.5 font-bold">Key Perks</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-sandstone/70 bg-white/90">
                                <tr class="transition hover:bg-aurora-emerald/[0.04]">
                                    <td class="px-4 py-3.5 font-semibold text-obsidian">BookingHai Direct Privilege
                                        (WELCOME10)</td>
                                    <td class="px-4 py-3.5 text-charcoal/85">All Direct Website Reservations</td>
                                    <td class="px-4 py-3.5">
                                        <span
                                            class="rounded-full bg-emerald-500/12 px-2.5 py-1 font-mono font-bold text-aurora-emerald">10%
                                            Instant Off</span>
                                    </td>
                                    <td class="px-4 py-3.5 text-charcoal/80">Priority early check-in subject to
                                        readiness + complimentary welcome tea</td>
                                </tr>
                                <tr class="transition hover:bg-aurora-indigo/[0.04]">
                                    <td class="px-4 py-3.5 font-semibold text-obsidian">Mukundapur Extended Medical
                                        Care</td>
                                    <td class="px-4 py-3.5 text-charcoal/85">7+ Nights near Medica / RN Tagore / AMRI
                                    </td>
                                    <td class="px-4 py-3.5">
                                        <span
                                            class="rounded-full bg-aurora-indigo/12 px-2.5 py-1 font-mono font-bold text-aurora-indigo">15%–18%
                                            Custom Slab</span>
                                    </td>
                                    <td class="px-4 py-3.5 text-charcoal/80">Ground-suite / lift priority, gentle diet
                                        kitchen support, flexible checkout extensions</td>
                                </tr>
                                <tr class="transition hover:bg-brass/[0.06]">
                                    <td class="px-4 py-3.5 font-semibold text-obsidian">Sector V Tech Sprint &amp; Pod
                                        Pass</td>
                                    <td class="px-4 py-3.5 text-charcoal/85">IT Consultants &amp; Founding Teams (14+
                                        Nights)</td>
                                    <td class="px-4 py-3.5">
                                        <span
                                            class="rounded-full bg-brass/15 px-2.5 py-1 font-mono font-bold text-amber-burnt">Up
                                            to 20% Off</span>
                                    </td>
                                    <td class="px-4 py-3.5 text-charcoal/80">Dedicated RFID vault locker, coworking
                                        desk access, 300 Mbps UPS fiber</td>
                                </tr>
                                <tr class="transition hover:bg-aurora-emerald/[0.04]">
                                    <td class="px-4 py-3.5 font-semibold text-obsidian">Corporate GST Monthly Retainer
                                    </td>
                                    <td class="px-4 py-3.5 text-charcoal/85">Companies Booking Multi-Room Blocks</td>
                                    <td class="px-4 py-3.5">
                                        <span
                                            class="rounded-full bg-emerald-500/12 px-2.5 py-1 font-mono font-bold text-aurora-emerald">Contracted
                                            Corporate Rate</span>
                                    </td>
                                    <td class="px-4 py-3.5 text-charcoal/80">Consolidated company GSTIN invoicing
                                        (CGST/SGST or IGST), priority airport pickup</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            
            <div
                class="aurora-hero-mesh hcn-conic-frame hcn-ultra-card relative overflow-hidden rounded-3xl p-8 text-alabaster shadow-2xl sm:p-10">
                <img src="/images/hospitality/concierge-welcome.svg" alt=""
                    class="hcn-kenburns pointer-events-none absolute inset-0 h-full w-full object-cover"
                    style="opacity: 0.16;">
                <div
                    class="pointer-events-none absolute inset-0 bg-gradient-to-r from-midnight via-midnight/90 to-midnight/70">
                </div>

                <div class="relative z-10 flex flex-col items-start justify-between gap-6 lg:flex-row lg:items-center">
                    <div class="max-w-2xl">
                        <div class="inline-flex items-center gap-3" style="margin-bottom: 0.75rem;">
                            <span class="bh-wordmark-badge">
                                <img src="<?php echo e($bhLogoFull); ?>" alt="BookingHai"
                                    style="height: 20px; width: auto; object-fit: contain;">
                            </span>
                            <span class="text-[11px] font-bold uppercase tracking-[0.22em] text-brass-light">Bespoke
                                Rate Desk</span>
                        </div>
                        <h3 class="font-serif text-2xl font-bold text-white sm:text-3xl">
                            Planning a 7+ Night Medical Stay or Corporate Team Block?
                        </h3>
                        <p class="mt-1.5 text-sm text-alabaster/80">
                            Receive a custom GST-compliant rate sheet and locked room allocation within 15 minutes from
                            our Kolkata desk.
                        </p>
                    </div>
                    <div class="flex flex-wrap gap-3">
                        <a href="<?php echo e(route('contact')); ?>" wire:navigate data-magnetic
                            class="btn-aurora-gold bh-btn-shine rounded-full px-7 py-3.5 text-xs font-bold uppercase tracking-widest shadow-xl">
                            Request Custom Quote &rarr;
                        </a>
                        <a href="<?php echo e(route('properties.index')); ?>" wire:navigate
                            class="rounded-full border border-white/25 bg-white/10 px-6 py-3.5 text-xs font-bold uppercase tracking-widest text-white transition hover:bg-white/20">
                            Browse Properties
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>
<?php /**PATH C:\abhi_workspace\hcn_new1\hcn\resources\views/livewire/public-site/offers-page.blade.php ENDPATH**/ ?>