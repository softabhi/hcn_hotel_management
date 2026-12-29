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

    $totalOpenUnitsAcrossResults = collect($results)->sum(fn($r) => (int) ($r['total_available_units'] ?? 0));
?>

<div class="relative overflow-x-clip pt-28 pb-24 sm:pt-32" x-data="{
    lightboxOpen: false,
    lightboxPhotos: [],
    lightboxIdx: 0,
    lightboxTitle: '',
    openLightbox(photos, idx = 0, title = 'BookingHai Property') {
        this.lightboxPhotos = Array.isArray(photos) && photos.length ? photos : ['/images/hospitality/mukundapur-suite.svg'];
        this.lightboxIdx = idx || 0;
        this.lightboxTitle = title;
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

    
    <?php echo $__env->make('partials.bookinghai-loader', [
        'enableInitialPreloader' => false,
        'preloaderSubtitle' => 'Filtering Live Kolkata Properties & Tariffs',
    ], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

    
    <style>
        @keyframes bhDiscKenBurns {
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

        @keyframes bhDiscSheen {
            0% {
                transform: translateX(-140%) skewX(-18deg);
            }

            100% {
                transform: translateX(240%) skewX(-18deg);
            }
        }

        @keyframes bhDiscGradientFlow {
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

        @keyframes bhDiscBtnBeam {
            0% {
                transform: translateX(-160%) skewX(-22deg);
            }

            45%,
            100% {
                transform: translateX(260%) skewX(-22deg);
            }
        }

        @keyframes bhDiscFloat {

            0%,
            100% {
                transform: translateY(0px);
            }

            50% {
                transform: translateY(-6px);
            }
        }

        .hcn-kenburns {
            animation: bhDiscKenBurns 22s ease-in-out infinite;
            will-change: transform;
        }

        .hcn-levitate {
            animation: bhDiscFloat 5.8s ease-in-out infinite;
        }

        .hcn-levitate-delayed {
            animation: bhDiscFloat 7.2s ease-in-out 1.6s infinite;
        }

        .bh-text-shimmer {
            background: linear-gradient(110deg, #ff9900 0%, #e2c777 28%, #10b981 58%, #38bdf8 82%, #ff9900 100%);
            background-size: 240% auto;
            -webkit-background-clip: text;
            background-clip: text;
            -webkit-text-fill-color: transparent;
            animation: bhDiscGradientShift 6.5s linear infinite;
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
            background: radial-gradient(380px circle at var(--mx, 50%) var(--my, 0%),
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
            animation: bhDiscSheen 1.1s cubic-bezier(0.22, 1, 0.36, 1);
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
            animation: bhDiscGradientFlow 7s ease infinite;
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
            box-shadow: 0 14px 28px -6px rgba(0, 82, 204, 0.36);
        }

        .bh-btn-shine::after {
            content: "";
            position: absolute;
            inset: 0;
            width: 45%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.44), transparent);
            transform: translateX(-160%) skewX(-22deg);
            animation: bhDiscBtnBeam 3.8s cubic-bezier(0.22, 1, 0.36, 1) infinite;
            pointer-events: none;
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

        /* Clean Filter Controls */
        .bh-filter-input {
            background-color: #ffffff;
            border: 1px solid rgba(15, 23, 42, 0.14);
            border-radius: 0.85rem;
            color: #0b1220;
            transition: border-color 0.25s ease, box-shadow 0.25s ease;
        }

        .bh-filter-input:focus {
            border-color: #0052cc;
            outline: none;
            box-shadow: 0 0 0 3px rgba(0, 82, 204, 0.14);
        }

        .bh-filter-select {
            appearance: none !important;
            -webkit-appearance: none !important;
            -moz-appearance: none !important;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 24 24' stroke='%230b1220' stroke-width='2'%3E%3Cpath stroke-linecap='round' stroke-linejoin='round' d='M19 9l-7 7-7-7'/%3E%3C/svg%3E") !important;
            background-repeat: no-repeat !important;
            background-position: right 0.75rem center !important;
            background-size: 0.9rem 0.9rem !important;
            padding-right: 2.2rem !important;
        }

        .bh-filter-select option {
            background-color: #ffffff !important;
            color: #0b1220 !important;
        }

        /* Explicit Compiled-Safe Result Card Split Grid + Full-Area Media Column */
        .bh-prop-result-grid {
            display: grid;
            grid-template-columns: 1fr;
            align-items: stretch;
        }

        @media (min-width: 768px) {
            .bh-prop-result-grid {
                grid-template-columns: 335px minmax(0, 1fr);
            }
        }

        @media (min-width: 1280px) {
            .bh-prop-result-grid {
                grid-template-columns: 375px minmax(0, 1fr);
            }
        }

        .bh-prop-media-col {
            display: flex;
            flex-direction: column;
            height: 100%;
            min-height: 290px;
            background-color: #0b1220;
            position: relative;
        }

        /* Forces photo to fill 100% of available vertical & horizontal area (Zero black gap) */
        .bh-prop-stage {
            position: relative;
            flex: 1 1 auto;
            width: 100%;
            min-height: 260px;
            overflow: hidden;
            cursor: zoom-in;
        }

        .bh-prop-stage-img {
            position: absolute;
            inset: 0;
            width: 100% !important;
            height: 100% !important;
            object-fit: cover !important;
            display: block;
        }

        /* Compiled-Safe Fullscreen HD Lightbox Modal */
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
            background: rgba(9, 17, 34, 0.85);
            border: 1px solid rgba(255, 255, 255, 0.25);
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

    
    <div
        class="aurora-orb pointer-events-none absolute top-24 -left-24 h-80 w-80 rounded-full bg-aurora-emerald/15 blur-3xl">
    </div>
    <div
        class="aurora-orb-slow pointer-events-none absolute top-60 -right-24 h-96 w-96 rounded-full bg-aurora-indigo/15 blur-3xl">
    </div>

    <div class="relative mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">

        
        
        
        <div class="mb-6 flex flex-wrap items-center justify-between gap-3">
            <nav aria-label="Breadcrumb"
                class="inline-flex items-center gap-2 rounded-full border border-sandstone/80 bg-white/85 px-4 py-2 text-xs text-obsidian/70 shadow-xs backdrop-blur-md">
                <a href="<?php echo e(route('home')); ?>" wire:navigate
                    class="inline-flex items-center gap-1.5 font-semibold text-obsidian transition hover:text-aurora-indigo">
                    <img src="<?php echo e($bhLogoIcon); ?>" alt="BookingHai"
                        style="width: 15px; height: 15px; object-fit: contain;">
                    <span>Home</span>
                </a>
                <span class="text-obsidian/35">/</span>
                <span class="font-bold text-obsidian">Kolkata Properties</span>
            </nav>

            <div
                class="inline-flex items-center gap-2 rounded-full border border-emerald-500/25 bg-emerald-500/10 px-3.5 py-1.5 text-[11px] font-bold uppercase tracking-wider text-emerald-800">
                <span class="h-2 w-2 animate-ping rounded-full bg-emerald-500"></span>
                <span><?php echo e($totalOpenUnitsAcrossResults); ?> Live Units Across <?php echo e($results->count()); ?>

                    <?php echo e($results->count() === 1 ? 'Property' : 'Properties'); ?></span>
            </div>
        </div>

        
        
        
        <div
            class="aurora-hero-mesh hcn-conic-frame hcn-ultra-card relative overflow-hidden rounded-3xl p-6 text-alabaster shadow-2xl sm:p-10">
            <img src="/images/hospitality/hero-sanctuary.svg" alt=""
                class="hcn-kenburns pointer-events-none absolute inset-0 h-full w-full object-cover"
                style="opacity: 0.14;">
            <div
                class="pointer-events-none absolute inset-0 bg-gradient-to-r from-midnight via-midnight/90 to-midnight/70">
            </div>
            <div
                class="aurora-orb pointer-events-none absolute -top-16 -right-10 h-64 w-64 rounded-full bg-aurora-emerald/30 blur-3xl">
            </div>

            <div class="relative z-10 grid items-center gap-8 lg:grid-cols-12">
                <div class="lg:col-span-7">
                    <div class="flex flex-wrap items-center gap-2.5">
                        <div class="bh-brand-chip-dark">
                            <span class="bh-mini-icon-disc">
                                <img src="<?php echo e($bhLogoIcon); ?>" alt="BookingHai" class="h-full w-full object-contain">
                            </span>
                            <span class="text-brass-light">BookingHai Multi-Property Live Search</span>
                        </div>
                    </div>

                    <h1 class="mt-3 font-serif text-3xl font-bold leading-tight text-white sm:text-5xl">
                        Discover Your <span class="bh-text-shimmer">Kolkata Property</span>
                    </h1>

                    <p class="mt-2.5 max-w-xl text-sm leading-relaxed text-alabaster/85">
                        Real-time suite and capsule pod inventory across <strong><?php echo e($results->count()); ?> matching
                            BookingHai properties</strong> for <strong><?php echo e($nights); ?>

                            <?php echo e($nights === 1 ? 'night' : 'nights'); ?></strong> — zero OTA markup &amp; instant SAC 996311
                        GST folios.
                    </p>
                </div>

                <div class="grid grid-cols-3 gap-3 lg:col-span-5">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = [['img' => '/images/hospitality/rooftop-infinity-pool.svg', 'lbl' => 'Mukundapur', 'cls' => 'hcn-levitate'], ['img' => '/images/hospitality/hero-sanctuary.svg', 'lbl' => 'Salt Lake Pods', 'cls' => 'hcn-levitate-delayed'], ['img' => '/images/hospitality/kolkata-heritage-lounge.svg', 'lbl' => 'Ballygunge', 'cls' => 'hcn-levitate']]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $mini): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                        <div
                            class="<?php echo e($mini['cls']); ?> group relative h-28 overflow-hidden rounded-2xl border border-white/25 bg-obsidian shadow-xl sm:h-32">
                            <img src="<?php echo e($mini['img']); ?>" alt="<?php echo e($mini['lbl']); ?>"
                                onerror="this.onerror=null;this.src='/images/hospitality/mukundapur-suite.svg';"
                                class="hcn-kenburns hcn-img-zoom h-full w-full object-cover">
                            <div
                                class="absolute inset-0 bg-gradient-to-t from-midnight/95 via-midnight/25 to-transparent">
                            </div>
                            <span
                                class="absolute top-2 right-2 flex h-5 w-5 items-center justify-center rounded-full bg-white/95 p-0.5 shadow-xs">
                                <img src="<?php echo e($bhLogoIcon); ?>" alt="" class="h-full w-full object-contain">
                            </span>
                            <span
                                class="absolute inset-x-2 bottom-2.5 truncate text-center text-[10px] font-bold uppercase tracking-wider text-brass-light">
                                <?php echo e($mini['lbl']); ?>

                            </span>
                        </div>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                </div>
            </div>
        </div>

        
        
        
        <div class="mt-10 grid gap-8 lg:grid-cols-12">

            
            <aside class="lg:col-span-4 xl:col-span-3">
                <div
                    class="glass-card hcn-conic-frame hcn-ultra-card space-y-5 rounded-3xl p-5 shadow-xl sm:p-6 lg:sticky lg:top-28">
                    <div class="relative z-10 space-y-5">
                        <div class="flex items-center justify-between border-b border-sandstone/70 pb-3.5">
                            <div class="flex items-center gap-2">
                                <span class="bh-mini-icon-disc">
                                    <img src="<?php echo e($bhLogoIcon); ?>" alt="BookingHai"
                                        class="h-full w-full object-contain">
                                </span>
                                <h2 class="font-serif text-xl font-bold text-obsidian">Refine Stays</h2>
                            </div>
                            <button type="button" wire:click="resetFilters"
                                class="rounded-full border border-sandstone bg-linen px-3 py-1 text-[11px] font-bold text-aurora-indigo transition hover:border-aurora-indigo">
                                Reset All
                            </button>
                        </div>

                        
                        <div>
                            <label class="block text-[10px] font-bold uppercase tracking-wider text-obsidian/65">Area or
                                Property Name</label>
                            <div class="relative mt-1.5">
                                <span
                                    class="pointer-events-none absolute inset-y-0 left-3 flex items-center text-aurora-indigo">
                                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M21 21l-4.35-4.35m1.85-5.15a7 7 0 11-14 0 7 7 0 0114 0z" />
                                    </svg>
                                </span>
                                <input type="text" wire:model.live.debounce.300ms="area"
                                    placeholder="Mukundapur, Salt Lake, Ballygunge…" style="padding-left: 2.3rem;"
                                    class="bh-filter-input w-full py-2.5 pr-3 text-xs font-medium">
                            </div>
                        </div>

                        
                        <div class="grid grid-cols-2 gap-3">
                            <div>
                                <label
                                    class="block text-[10px] font-bold uppercase tracking-wider text-obsidian/65">Check-In</label>
                                <input type="date" wire:model.live="checkIn" min="<?php echo e(now()->toDateString()); ?>"
                                    class="bh-filter-input mt-1.5 w-full px-2.5 py-2 text-xs font-semibold">
                            </div>
                            <div>
                                <label
                                    class="block text-[10px] font-bold uppercase tracking-wider text-obsidian/65">Check-Out</label>
                                <input type="date" wire:model.live="checkOut"
                                    min="<?php echo e(now()->addDay()->toDateString()); ?>"
                                    class="bh-filter-input mt-1.5 w-full px-2.5 py-2 text-xs font-semibold">
                            </div>
                        </div>

                        
                        <div class="grid grid-cols-2 gap-3">
                            <div>
                                <label
                                    class="block text-[10px] font-bold uppercase tracking-wider text-obsidian/65">Adults</label>
                                <input type="number" min="1" max="20" wire:model.live="adults"
                                    class="bh-filter-input mt-1.5 w-full px-3 py-2 text-xs font-bold">
                            </div>
                            <div>
                                <label
                                    class="block text-[10px] font-bold uppercase tracking-wider text-obsidian/65">Children</label>
                                <input type="number" min="0" max="10" wire:model.live="children"
                                    class="bh-filter-input mt-1.5 w-full px-3 py-2 text-xs font-bold">
                            </div>
                        </div>

                        
                        <div>
                            <label class="block text-[10px] font-bold uppercase tracking-wider text-obsidian/65">Stay
                                Inventory Type</label>
                            <select wire:model.live="inventoryMode"
                                class="bh-filter-input bh-filter-select mt-1.5 w-full px-3 py-2.5 text-xs font-semibold">
                                <option value="">All Suites &amp; Hostel Pods</option>
                                <option value="room">Whole Private Rooms / Suites</option>
                                <option value="bed">Hostel Beds / Capsule Pods</option>
                            </select>
                        </div>

                        
                        <div>
                            <label
                                class="block text-[10px] font-bold uppercase tracking-wider text-obsidian/65">Property
                                Category</label>
                            <select wire:model.live="propertyType"
                                class="bh-filter-input bh-filter-select mt-1.5 w-full px-3 py-2.5 text-xs font-semibold">
                                <option value="">Any Property Category</option>
                                <option value="guest_house">Guest House</option>
                                <option value="hostel">Urban Hostel</option>
                                <option value="hotel">Boutique Hotel</option>
                            </select>
                        </div>

                        
                        <div class="rounded-2xl border border-sandstone/80 bg-linen/70 p-3.5">
                            <div
                                class="flex items-center justify-between text-[10px] font-bold uppercase tracking-wider text-obsidian/65">
                                <span>Max Nightly Tariff</span>
                                <span
                                    class="rounded-lg bg-white px-2.5 py-0.5 font-mono text-xs font-bold text-emerald-deep shadow-2xs">
                                    ₹<?php echo e(number_format($maxPrice)); ?>

                                </span>
                            </div>
                            <input type="range" min="500" max="12000" step="250"
                                wire:model.live="maxPrice" class="mt-2.5 w-full cursor-pointer accent-aurora-indigo">
                        </div>

                        
                        <div>
                            <label
                                class="block text-[10px] font-bold uppercase tracking-wider text-obsidian/65">Included
                                Amenities</label>
                            <div class="hcn-inner-scroll mt-2 max-h-44 space-y-1.5 overflow-y-auto pr-1 text-xs">
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $amenities; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $am): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                                    <label
                                        class="flex cursor-pointer items-center gap-2.5 rounded-xl border border-transparent px-2.5 py-1.5 transition hover:border-sandstone hover:bg-white/80">
                                        <input type="checkbox" value="<?php echo e($am->id); ?>"
                                            wire:model.live="selectedAmenities"
                                            class="h-4 w-4 rounded border-sandstone text-emerald-deep focus:ring-aurora-indigo">
                                        <span class="font-medium text-obsidian/85"><?php echo e($cleanTerm($am->name)); ?></span>
                                    </label>
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                            </div>
                        </div>

                        
                        <div class="overflow-hidden rounded-2xl border border-sandstone/80 bg-obsidian">
                            <div class="relative h-24 overflow-hidden">
                                <img src="/images/hospitality/concierge-welcome.svg" alt="BookingHai Desk"
                                    class="hcn-kenburns h-full w-full object-cover opacity-80">
                                <div
                                    class="absolute inset-0 bg-gradient-to-t from-midnight via-midnight/45 to-transparent">
                                </div>
                                <div class="absolute inset-x-3.5 bottom-2.5 flex items-end justify-between text-white">
                                    <div>
                                        <span
                                            class="block text-[9px] font-bold uppercase tracking-wider text-brass-light">Need
                                            Hospital or Group Stays?</span>
                                        <a href="<?php echo e(route('contact')); ?>" wire:navigate
                                            class="text-xs font-bold hover:underline">Message 24×7 BookingHai Desk
                                            &rarr;</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </aside>

            
            <div class="space-y-6 lg:col-span-8 xl:col-span-9" data-js-list data-page-size="4"
                data-pager-key="discovery-props">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $results; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                    <?php
                        $prop = $item['property'];
                        $propGallery = $prop->allGalleryImages();
                        if (empty($propGallery)) {
                            $propGallery = [$prop->hero_image ?: '/images/hospitality/mukundapur-suite.svg'];
                        }
                        $propLogo = $prop->displayLogoUrl() ?: $bhLogoIcon;
                        $propAvailUnits = (int) ($item['total_available_units'] ?? 0);
                        $cleanedPropTitle = $cleanTerm($prop->name);

                       
                    ?>
                    <article x-data="{ activePhotoIdx: 0, photos: <?php echo \Illuminate\Support\Js::from($propGallery)->toHtml() ?> }"
                        class="glass-card spotlight-card hcn-ultra-card group overflow-hidden rounded-3xl">
                        <div class="bh-prop-result-grid">

                            
                            <div class="bh-prop-media-col">
                                <div class="bh-prop-stage"
                                    @click="openLightbox(photos, activePhotoIdx, <?php echo \Illuminate\Support\Js::from($cleanedPropTitle)->toHtml() ?>)"
                                    title="Click to inspect full image">
                                    <img :src="photos[activePhotoIdx]" src="<?php echo e($propGallery[0]); ?>"
                                        alt="<?php echo e($cleanedPropTitle); ?>"
                                        onerror="this.onerror=null;this.src='/images/hospitality/mukundapur-suite.svg';"
                                        class="bh-prop-stage-img hcn-img-zoom">

                                    <div
                                        class="pointer-events-none absolute inset-0 bg-gradient-to-t from-midnight/85 via-midnight/10 to-transparent">
                                    </div>

                                    <div class="pointer-events-none absolute left-4 top-4 flex flex-wrap gap-2">
                                        <span
                                            class="rounded-full bg-midnight/85 px-3 py-1 text-[10px] font-bold uppercase tracking-wider text-brass-light backdrop-blur-md">
                                            <?php echo e($prop->type->label()); ?>

                                        </span>
                                    </div>

                                    <img src="<?php echo e($propLogo); ?>" alt="BookingHai Verified"
                                        onerror="this.onerror=null;this.src='<?php echo e($bhLogoIcon); ?>';"
                                        class="pointer-events-none absolute right-4 top-4 h-10 w-10 rounded-xl border border-white/40 bg-white p-1.5 object-contain shadow-lg transition duration-300 group-hover:scale-110">

                                    <div
                                        class="absolute inset-x-4 bottom-3.5 z-10 flex items-center justify-between text-white">
                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(count($propGallery) > 1): ?>
                                            <span
                                                class="pointer-events-none rounded-full bg-midnight/85 px-2.5 py-1 font-mono text-[10px] font-semibold text-alabaster backdrop-blur-md">
                                                📷 <?php echo e(count($propGallery)); ?> photos
                                            </span>
                                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                        <button type="button"
                                            @click.stop="openLightbox(photos, activePhotoIdx, <?php echo \Illuminate\Support\Js::from($cleanedPropTitle)->toHtml() ?>)"
                                            class="ml-auto inline-flex items-center gap-1 rounded-full border border-white/30 bg-midnight/90 px-3.5 py-1.5 text-[10px] font-extrabold uppercase tracking-wider text-brass-light shadow-lg backdrop-blur-md transition hover:scale-105 hover:bg-white hover:text-obsidian">
                                            <span>⛶ HD</span>
                                        </button>
                                    </div>
                                </div>

                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(count($propGallery) > 1): ?>
                                    <div
                                        class="relative z-10 flex shrink-0 items-center gap-1.5 border-t border-white/10 bg-[#080f1f] px-3.5 py-2.5">
                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = array_slice($propGallery, 0, 5); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $gIdx => $gThumb): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                                            <button type="button" @mouseenter="activePhotoIdx = <?php echo e($gIdx); ?>"
                                                @click="activePhotoIdx = <?php echo e($gIdx); ?>"
                                                :class="activePhotoIdx === <?php echo e($gIdx); ?> ?
                                                    'ring-2 ring-[#ff9900] opacity-100 scale-105' :
                                                    'opacity-60 hover:opacity-100'"
                                                style="width: 46px; height: 30px;"
                                                class="overflow-hidden rounded-md transition">
                                                <img src="<?php echo e($gThumb); ?>" alt=""
                                                    class="h-full w-full object-cover">
                                            </button>
                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                        <button type="button"
                                            @click="openLightbox(photos, activePhotoIdx, <?php echo \Illuminate\Support\Js::from($cleanedPropTitle)->toHtml() ?>)"
                                            class="ml-auto text-[10px] font-bold uppercase tracking-wider text-brass-light hover:underline">
                                            View All &nearr;
                                        </button>
                                    </div>
                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            </div>

                            
                            <div class="relative z-10 flex flex-col justify-between p-6 sm:p-7">
                                <div>
                                    <div class="flex flex-wrap items-center justify-between gap-2">
                                        <span
                                            class="text-[11px] font-bold uppercase tracking-[0.2em] text-aurora-indigo">
                                            📍 <?php echo e($prop->area); ?>, <?php echo e($prop->city); ?>

                                        </span>
                                        <span
                                            class="inline-flex items-center gap-1.5 rounded-full px-3 py-1 text-[11px] font-bold <?php echo e($propAvailUnits > 0 ? 'border border-emerald-500/30 bg-emerald-500/12 text-emerald-800' : 'border border-rose-400/30 bg-rose-100 text-rose-700'); ?>">
                                            <span
                                                class="h-2 w-2 rounded-full <?php echo e($propAvailUnits > 0 ? 'bg-emerald-500 animate-pulse' : 'bg-rose-600'); ?>"></span>
                                            <?php echo e($propAvailUnits); ?>

                                            <?php echo e($prop->inventory_mode->value === 'bed' ? 'pods' : 'units'); ?> open
                                        </span>
                                    </div>

                                    <h2
                                        class="mt-2 font-serif text-2xl font-bold text-obsidian transition group-hover:text-aurora-indigo sm:text-3xl">
                                        <?php echo e($prop->name); ?>

                                    </h2>
                                    <p class="mt-1.5 text-xs leading-relaxed text-obsidian/75 sm:text-sm">
                                        <?php echo e($cleanTerm($prop->short_summary)); ?>

                                    </p>

                                    
                                    <div
                                        class="mt-4 space-y-2 rounded-2xl border border-sandstone/80 bg-linen/75 p-3.5">
                                        <div
                                            class="flex items-center justify-between text-[10px] font-bold uppercase tracking-wider text-obsidian/50">
                                            <span>Matching Categories</span>
                                            <span>BookingHai Direct Tariff</span>
                                        </div>
                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $item['matching_categories']->take(3); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $catRow): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                                            <div
                                                class="flex items-center justify-between border-t border-sandstone/60 pt-2 text-xs">
                                                <div class="flex flex-wrap items-center gap-1.5">
                                                    <a href="<?php echo e(route('rooms.show', [$prop->slug, $catRow['room_type']->slug])); ?>"
                                                        wire:navigate
                                                        class="font-bold text-obsidian hover:text-aurora-indigo hover:underline">
                                                        <?php echo e($cleanTerm($catRow['room_type']->name)); ?>

                                                    </a>
                                                    <span
                                                        class="rounded-md border border-sandstone bg-white px-1.5 py-0.5 text-[9px] font-bold uppercase text-obsidian/65">
                                                        <?php echo e($catRow['room_type']->inventory_unit); ?>

                                                    </span>
                                                </div>
                                                <div class="tabular-nums">
                                                    <strong
                                                        class="font-serif text-sm font-bold text-obsidian">₹<?php echo e(number_format($catRow['room_type']->base_rate, 0)); ?></strong>
                                                    <span class="text-[11px] text-obsidian/60">/night</span>
                                                    <span
                                                        class="ml-1.5 font-mono text-[11px] font-semibold <?php echo e($catRow['available_count'] > 0 ? 'text-emerald-deep' : 'text-rose-600'); ?>">
                                                        (<?php echo e($catRow['available_count']); ?> left)
                                                    </span>
                                                </div>
                                            </div>
                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                    </div>
                                </div>

                                <div
                                    class="mt-6 flex flex-wrap items-center justify-between gap-4 border-t border-sandstone/80 pt-4">
                                    <div class="flex items-center gap-3">
                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($item['sample_quote']): ?>
                                            <div>
                                                <span
                                                    class="block text-[10px] font-bold uppercase tracking-wider text-obsidian/55">
                                                    <?php echo e($nights); ?>-Night BookingHai Est. (incl. GST)
                                                </span>
                                                <div class="flex items-baseline gap-2">
                                                    <span
                                                        class="font-serif text-2xl font-bold tabular-nums text-emerald-deep sm:text-3xl">
                                                        ₹<?php echo e(number_format($item['sample_quote']['total'], 0)); ?>

                                                    </span>
                                                    <span
                                                        class="rounded-md bg-emerald-500/10 px-2 py-0.5 text-[10px] font-bold text-emerald-800">
                                                        SAC 996311
                                                    </span>
                                                </div>
                                            </div>
                                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                    </div>

                                    <div class="flex flex-wrap items-center gap-2.5">
                                        <a href="<?php echo e(route('properties.show', ['slug' => $prop->slug, 'check_in' => $checkIn, 'check_out' => $checkOut, 'adults' => $adults])); ?>"
                                            wire:navigate
                                            class="rounded-full border border-obsidian/20 bg-white px-5 py-2.5 text-xs font-bold text-obsidian transition hover:border-aurora-indigo hover:text-aurora-indigo">
                                            Inspect Property
                                        </a>
                                        <a href="<?php echo e(route('book', ['property' => $prop->slug, 'check_in' => $checkIn, 'check_out' => $checkOut, 'adults' => $adults, 'children' => $children])); ?>"
                                            wire:navigate data-magnetic
                                            class="btn-aurora bh-btn-shine rounded-full px-6 py-2.5 text-xs font-bold uppercase tracking-wider text-white shadow-md">
                                            Book on BookingHai &rarr;
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </article>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                    
                    <div class="glass-card hcn-conic-frame hcn-ultra-card rounded-3xl p-12 text-center"
                        data-empty-placeholder>
                        <div class="relative z-10 mx-auto max-w-md">
                            <div
                                class="mx-auto mb-4 flex h-16 w-16 items-center justify-center rounded-2xl border border-sandstone bg-white p-3 shadow-lg">
                                <img src="<?php echo e($bhLogoIcon); ?>" alt="BookingHai"
                                    class="h-full w-full object-contain">
                            </div>
                            <h3 class="font-serif text-2xl font-bold text-obsidian">No Kolkata Properties Match Those
                                Filters</h3>
                            <p class="mt-2 text-xs leading-relaxed text-obsidian/70 sm:text-sm">
                                Try expanding your maximum nightly tariff slider, adjusting stay dates, or clearing
                                selected amenity filters to view all active BookingHai properties.
                            </p>
                            <button type="button" wire:click="resetFilters"
                                class="btn-aurora bh-btn-shine mt-6 inline-flex items-center gap-2 rounded-full px-7 py-3 text-xs font-bold uppercase tracking-widest text-white shadow-lg">
                                <span>Reset All Filters &rarr;</span>
                            </button>
                        </div>
                    </div>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </div>
        </div>
    </div>

    
    
    
    <div x-show="lightboxOpen" x-transition.opacity x-cloak style="display: none;" @click.self="closeLightbox()"
        class="bh-hd-modal-backdrop" role="dialog" aria-modal="true">

        <div class="bh-hd-modal-card" @click.stop>
            
            <div
                class="flex items-center justify-between border-b border-white/15 bg-[#0b1428] px-5 py-3.5 text-white">
                <div class="flex items-center gap-3">
                    <span class="flex h-8 w-8 items-center justify-center rounded-xl bg-white p-1 shadow-sm">
                        <img src="<?php echo e($bhLogoIcon); ?>" alt="BookingHai" class="h-full w-full object-contain">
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
<?php /**PATH C:\abhi_workspace\hcn_new1\hcn\resources\views/livewire/public-site/property-discovery.blade.php ENDPATH**/ ?>