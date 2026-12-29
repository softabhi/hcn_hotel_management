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

    $activePropGallery = $selectedProperty
        ? $selectedProperty->allGalleryImages()
        : ['/images/hospitality/hero-sanctuary.svg'];
    $sidebarPreviewPhoto =
        ($selectedRoomType ? $selectedRoomType->allGalleryImages()[0] ?? null : null) ??
        ($activePropGallery[0] ?? '/images/hospitality/hero-sanctuary.svg');
?>

<div class="relative overflow-x-clip pt-28 pb-24 sm:pt-32" x-data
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
        'preloaderSubtitle' => 'Locking BookingHai Live Inventory & GST Ledger',
    ], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

    
    <style>
        @keyframes bhBookKenBurns {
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

        @keyframes bhBookSheen {
            0% {
                transform: translateX(-140%) skewX(-18deg);
            }

            100% {
                transform: translateX(240%) skewX(-18deg);
            }
        }

        @keyframes bhBookGradientShift {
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

        @keyframes bhBookBtnBeam {
            0% {
                transform: translateX(-160%) skewX(-22deg);
            }

            45%,
            100% {
                transform: translateX(260%) skewX(-22deg);
            }
        }

        @keyframes bhBookFloat {

            0%,
            100% {
                transform: translateY(0px);
            }

            50% {
                transform: translateY(-5px);
            }
        }

        .hcn-kenburns {
            animation: bhBookKenBurns 22s ease-in-out infinite;
            will-change: transform;
        }

        .hcn-levitate {
            animation: bhBookFloat 5.8s ease-in-out infinite;
        }

        .hcn-levitate-delayed {
            animation: bhBookFloat 7.2s ease-in-out 1.5s infinite;
        }

        .bh-text-shimmer {
            background: linear-gradient(110deg, #ff9900 0%, #e2c777 28%, #10b981 58%, #38bdf8 82%, #ff9900 100%);
            background-size: 240% auto;
            -webkit-background-clip: text;
            background-clip: text;
            -webkit-text-fill-color: transparent;
            animation: bhBookGradientShift 6.5s linear infinite;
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
                0 0 26px -8px rgba(0, 82, 204, 0.14),
                0 0 18px -10px rgba(255, 153, 0, 0.18);
        }

        .hcn-ultra-card::before {
            content: "";
            position: absolute;
            inset: 0;
            border-radius: inherit;
            background: radial-gradient(360px circle at var(--mx, 50%) var(--my, 0%),
                    rgba(255, 153, 0, 0.09),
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
            animation: bhBookSheen 1.1s cubic-bezier(0.22, 1, 0.36, 1);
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
            animation: bhBookGradientShift 7s ease infinite;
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
            animation: bhBookBtnBeam 3.8s cubic-bezier(0.22, 1, 0.36, 1) infinite;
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

        .bh-wordmark-badge {
            display: inline-flex;
            align-items: center;
            background: #ffffff;
            border-radius: 0.75rem;
            padding: 0.28rem 0.65rem;
            box-shadow: 0 8px 20px rgba(10, 18, 36, 0.18);
            border: 1px solid rgba(15, 23, 42, 0.08);
        }

        /* Crisp Funnel Form Controls */
        .bh-funnel-input {
            background-color: #ffffff;
            border: 1px solid rgba(15, 23, 42, 0.14);
            border-radius: 0.9rem;
            color: #0b1220;
            transition: border-color 0.25s ease, box-shadow 0.25s ease;
        }

        .bh-funnel-input:focus {
            border-color: #0052cc;
            outline: none;
            box-shadow: 0 0 0 3px rgba(0, 82, 204, 0.14);
        }

        .bh-funnel-select {
            appearance: none !important;
            -webkit-appearance: none !important;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 24 24' stroke='%230b1220' stroke-width='2'%3E%3Cpath stroke-linecap='round' stroke-linejoin='round' d='M19 9l-7 7-7-7'/%3E%3C/svg%3E") !important;
            background-repeat: no-repeat !important;
            background-position: right 0.9rem center !important;
            background-size: 0.95rem 0.95rem !important;
            padding-right: 2.4rem !important;
        }

        .bh-funnel-select option {
            background-color: #ffffff !important;
            color: #0b1220 !important;
        }
    </style>

    
    <div
        class="aurora-orb pointer-events-none absolute top-24 -left-24 h-80 w-80 rounded-full bg-aurora-emerald/15 blur-3xl">
    </div>
    <div
        class="aurora-orb-slow pointer-events-none absolute top-60 -right-24 h-96 w-96 rounded-full bg-aurora-indigo/15 blur-3xl">
    </div>

    <div class="relative mx-auto max-w-6xl px-4 sm:px-6 lg:px-8">

        
        
        
        <div class="mb-8">
            <div class="mb-5 flex flex-wrap items-center justify-between gap-3">
                <nav aria-label="Breadcrumb"
                    class="inline-flex items-center gap-2 rounded-full border border-sandstone/80 bg-white/85 px-4 py-1.5 text-xs text-obsidian/70 shadow-xs backdrop-blur-md">
                    <a href="<?php echo e(route('home')); ?>" wire:navigate
                        class="inline-flex items-center gap-1.5 font-semibold text-obsidian transition hover:text-aurora-indigo">
                        <img src="<?php echo e($bhLogoIcon); ?>" alt="BookingHai"
                            style="width: 15px; height: 15px; object-fit: contain;">
                        <span>Home</span>
                    </a>
                    <span class="text-obsidian/35">/</span>
                    <a href="<?php echo e(route('properties.index')); ?>" wire:navigate
                        class="transition hover:text-aurora-indigo">Properties</a>
                    <span class="text-obsidian/35">/</span>
                    <span class="font-bold text-obsidian">Direct Reservation Funnel</span>
                </nav>

                <span
                    class="inline-flex items-center gap-1.5 rounded-full border border-emerald-500/25 bg-emerald-500/10 px-3.5 py-1 text-[11px] font-bold uppercase tracking-wider text-emerald-800">
                    <span class="h-2 w-2 animate-ping rounded-full bg-emerald-500"></span>
                    256-Bit Encrypted · 30m Inventory Lock
                </span>
            </div>

            <div
                class="aurora-hero-mesh hcn-conic-frame hcn-ultra-card relative overflow-hidden rounded-3xl p-6 text-alabaster shadow-2xl sm:p-9">
                <img src="<?php echo e($sidebarPreviewPhoto); ?>" alt=""
                    class="hcn-kenburns pointer-events-none absolute inset-0 h-full w-full object-cover"
                    style="opacity: 0.14;">
                <div
                    class="pointer-events-none absolute inset-0 bg-gradient-to-r from-midnight via-midnight/90 to-midnight/75">
                </div>
                <div
                    class="aurora-orb pointer-events-none absolute -top-14 right-8 h-52 w-52 rounded-full bg-aurora-emerald/30 blur-3xl">
                </div>

                <div class="relative z-10 grid items-center gap-6 lg:grid-cols-12">
                    <div class="lg:col-span-8">
                        <div class="bh-brand-chip-dark">
                            <span class="bh-mini-icon-disc">
                                <img src="<?php echo e($bhLogoIcon); ?>" alt="BookingHai" class="h-full w-full object-contain">
                            </span>
                            <span class="text-brass-light">BookingHai Live Server-Verified Reservation Engine</span>
                        </div>

                        <h1 class="mt-3 font-serif text-3xl font-bold text-white sm:text-5xl">
                            Reserve Your <span class="bh-text-shimmer">Kolkata Property</span>
                        </h1>
                        <p class="mt-2 text-xs leading-relaxed text-alabaster/85 sm:text-sm">
                            Zero OTA commission &middot; Automated SAC 996311 GST calculation &middot; Instant suite
                            &amp; capsule pod lock on <strong>BookingHai</strong>.
                        </p>
                    </div>

                    <div class="grid grid-cols-2 gap-3 lg:col-span-4">
                        <div
                            class="hcn-levitate group relative h-26 overflow-hidden rounded-2xl border border-white/25 bg-obsidian shadow-xl">
                            <img src="/images/hospitality/hero-sanctuary.svg" alt="BookingHai Suites"
                                class="hcn-kenburns hcn-img-zoom h-full w-full object-cover">
                            <div
                                class="absolute inset-0 bg-gradient-to-t from-midnight/95 via-midnight/25 to-transparent">
                            </div>
                            <span
                                class="absolute top-2 right-2 flex h-5 w-5 items-center justify-center rounded-full bg-white p-0.5">
                                <img src="<?php echo e($bhLogoIcon); ?>" alt="" class="h-full w-full object-contain">
                            </span>
                            <span
                                class="absolute bottom-2 left-2.5 text-[10px] font-bold uppercase tracking-wider text-brass-light">30m
                                Instant Hold</span>
                        </div>

                        <div
                            class="hcn-levitate-delayed group relative h-26 overflow-hidden rounded-2xl border border-white/25 bg-obsidian shadow-xl">
                            <img src="/images/hospitality/concierge-welcome.svg" alt="GST Folio Desk"
                                class="hcn-kenburns hcn-img-zoom h-full w-full object-cover">
                            <div
                                class="absolute inset-0 bg-gradient-to-t from-midnight/95 via-midnight/25 to-transparent">
                            </div>
                            <span
                                class="absolute bottom-2 left-2.5 text-[10px] font-bold uppercase tracking-wider text-emerald-300">SAC
                                996311 GST</span>
                        </div>
                    </div>
                </div>
            </div>

            
            <ol class="mt-5 grid grid-cols-2 gap-2.5 text-xs sm:grid-cols-4">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = [
        1 => ['title' => 'Property & Dates', 'sub' => 'Destination & Party'],
        2 => ['title' => 'Room or Pod', 'sub' => 'Live Stock & Rate'],
        3 => ['title' => 'Guest Details', 'sub' => 'KYC & GST State'],
        4 => ['title' => 'Confirm / Hold', 'sub' => 'Lock or WhatsApp'],
    ]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $num => $stMeta): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                    <?php
                        $isDone = $step > $num;
                        $isCurrent = $step === $num;
                    ?>
                    <li
                        class="flex items-center gap-2.5 rounded-2xl border px-3.5 py-3 transition duration-300 <?php echo e($isCurrent ? 'btn-aurora border-transparent text-white shadow-lg scale-[1.01]' : ($isDone ? 'border-emerald-500/35 bg-emerald-500/12 text-emerald-900' : 'border-sandstone bg-white/85 text-obsidian/55')); ?>">
                        <span
                            class="flex h-7 w-7 shrink-0 items-center justify-center rounded-full font-mono text-xs font-bold <?php echo e($isCurrent ? 'bg-white text-obsidian' : ($isDone ? 'bg-emerald-600 text-white' : 'bg-linen text-obsidian/65')); ?>">
                            <?php echo e($isDone ? '✓' : '0' . $num); ?>

                        </span>
                        <div class="min-w-0">
                            <div class="truncate font-bold"><?php echo e($stMeta['title']); ?></div>
                            <div class="truncate text-[10px] <?php echo e($isCurrent ? 'text-alabaster/80' : 'opacity-65'); ?>">
                                <?php echo e($stMeta['sub']); ?></div>
                        </div>
                    </li>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
            </ol>
        </div>

        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($errorMessage): ?>
            <div
                class="mb-6 flex items-center gap-3 rounded-2xl border border-rose-400/40 bg-rose-50 px-5 py-4 text-sm font-semibold text-rose-800 shadow-xs">
                <span
                    class="flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-rose-600 text-xs text-white">!</span>
                <span><?php echo e($cleanTerm($errorMessage)); ?></span>
            </div>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

        
        
        
        <div class="grid gap-8 lg:grid-cols-12">

            
            <div class="space-y-6 lg:col-span-8">

                
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($step === 1): ?>
                    <section class="glass-card hcn-conic-frame hcn-ultra-card rounded-3xl p-6 shadow-xl sm:p-8">
                        <div class="relative z-10">
                            <div
                                class="flex flex-wrap items-center justify-between gap-3 border-b border-sandstone/75 pb-4">
                                <div>
                                    <p class="text-[10px] font-bold uppercase tracking-[0.22em] text-aurora-indigo">Step
                                        01 of 04</p>
                                    <h2 class="mt-0.5 font-serif text-2xl font-bold text-obsidian sm:text-3xl">Select
                                        Property, Dates &amp; Party</h2>
                                </div>
                                <span class="bh-wordmark-badge">
                                    <img src="<?php echo e($bhLogoFull); ?>" alt="BookingHai"
                                        style="height: 19px; width: auto; object-fit: contain;">
                                </span>
                            </div>

                            
                            <div class="mt-6 grid gap-3 sm:grid-cols-3">
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $properties; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $propCard): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                                    <?php
                                        $isPropActive = (int) $selectedPropertyId === (int) $propCard->id;
                                        $pImg =
                                            $propCard->allGalleryImages()[0] ?? $propCard->hero_image ?:
                                            '/images/hospitality/mukundapur-suite.svg';
                                    ?>
                                    <button type="button" wire:click="$set('selectedPropertyId', <?php echo e($propCard->id); ?>)"
                                        class="group relative overflow-hidden rounded-2xl border-2 text-left transition duration-300 <?php echo e($isPropActive ? 'border-[#ff9900] ring-2 ring-[#0052cc]/25 scale-[1.02] shadow-md' : 'border-sandstone/80 bg-white opacity-80 hover:opacity-100'); ?>">
                                        <div class="relative h-24 overflow-hidden bg-obsidian">
                                            <img src="<?php echo e($pImg); ?>" alt="<?php echo e($cleanTerm($propCard->name)); ?>"
                                                onerror="this.onerror=null;this.src='/images/hospitality/mukundapur-suite.svg';"
                                                class="hcn-img-zoom h-full w-full object-cover">
                                            <div
                                                class="absolute inset-0 bg-gradient-to-t from-midnight/90 via-midnight/25 to-transparent">
                                            </div>
                                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($isPropActive): ?>
                                                <span
                                                    class="absolute top-2 right-2 rounded-full bg-emerald-500 px-2 py-0.5 text-[9px] font-extrabold uppercase text-white">Selected</span>
                                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                            <span
                                                class="absolute bottom-2 left-2.5 right-2.5 truncate text-[10px] font-bold uppercase tracking-wider text-brass-light">
                                                <?php echo e($propCard->area); ?>

                                            </span>
                                        </div>
                                        <div class="p-3">
                                            <div class="truncate font-serif text-sm font-bold text-obsidian">
                                                <?php echo e(($propCard->name)); ?></div>
                                            <div class="text-[10px] font-semibold uppercase text-obsidian/55">
                                                <?php echo e($propCard->type->label()); ?></div>
                                        </div>
                                    </button>
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                            </div>

                            <div class="mt-6 grid gap-5 sm:grid-cols-2">
                                <div class="sm:col-span-2">
                                    <label
                                        class="block text-[11px] font-bold uppercase tracking-wider text-obsidian/65">Selected
                                        BookingHai Property</label>
                                    <select wire:model.live="selectedPropertyId"
                                        class="bh-funnel-input bh-funnel-select mt-1.5 w-full px-4 py-3 text-sm font-semibold">
                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $properties; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $prop): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                                            <option value="<?php echo e($prop->id); ?>"><?php echo e($prop->name); ?> —
                                                <?php echo e($prop->area); ?></option>
                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                    </select>
                                </div>

                                <div>
                                    <label
                                        class="block text-[11px] font-bold uppercase tracking-wider text-obsidian/65">Check-In
                                        Date</label>
                                    <input type="date" wire:model.live="checkIn"
                                        min="<?php echo e(now()->toDateString()); ?>"
                                        class="bh-funnel-input mt-1.5 w-full px-4 py-2.5 text-sm font-semibold">
                                </div>

                                <div>
                                    <label
                                        class="block text-[11px] font-bold uppercase tracking-wider text-obsidian/65">Check-Out
                                        Date</label>
                                    <input type="date" wire:model.live="checkOut"
                                        min="<?php echo e(now()->addDay()->toDateString()); ?>"
                                        class="bh-funnel-input mt-1.5 w-full px-4 py-2.5 text-sm font-semibold">
                                </div>

                                <div>
                                    <label
                                        class="block text-[11px] font-bold uppercase tracking-wider text-obsidian/65">Adults</label>
                                    <input type="number" min="1" max="20" wire:model.live="adults"
                                        class="bh-funnel-input mt-1.5 w-full px-4 py-2.5 text-sm font-bold">
                                </div>

                                <div>
                                    <label
                                        class="block text-[11px] font-bold uppercase tracking-wider text-obsidian/65">Children</label>
                                    <input type="number" min="0" max="10" wire:model.live="children"
                                        class="bh-funnel-input mt-1.5 w-full px-4 py-2.5 text-sm font-bold">
                                </div>
                            </div>

                            <div class="mt-8 flex justify-end border-t border-sandstone/75 pt-5">
                                <button type="button" wire:click="goToStep(2)" data-magnetic
                                    class="btn-aurora bh-btn-shine inline-flex items-center gap-2 rounded-full px-8 py-3.5 text-xs font-bold uppercase tracking-widest text-white shadow-xl">
                                    <span>View Live Suites &amp; Pods</span>
                                    <span>&rarr;</span>
                                </button>
                            </div>
                        </div>
                    </section>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($step === 2): ?>
                    <section class="glass-card hcn-conic-frame hcn-ultra-card rounded-3xl p-6 shadow-xl sm:p-8">
                        <div class="relative z-10">
                            <div
                                class="flex flex-wrap items-center justify-between gap-3 border-b border-sandstone/75 pb-4">
                                <div>
                                    <p class="text-[10px] font-bold uppercase tracking-[0.22em] text-aurora-emerald">
                                        Step 02 of 04</p>
                                    <h2 class="mt-0.5 font-serif text-2xl font-bold text-obsidian sm:text-3xl">Choose
                                        Suite or Capsule Pod Category</h2>
                                </div>
                                <button type="button" wire:click="goToStep(1)"
                                    class="rounded-full border border-sandstone bg-linen px-4 py-1.5 text-xs font-bold text-aurora-indigo transition hover:border-aurora-indigo">
                                    &larr; Change Dates
                                </button>
                            </div>

                            <div class="mt-6 space-y-4" data-js-list data-page-size="5"
                                data-pager-key="funnel-categories">
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $entry): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                                    <?php
                                        $rt = $entry['room_type'];
                                        $isSelected = $selectedRoomTypeId === $rt->id;
                                        $rtGallery = $rt->allGalleryImages();
                                        $rtThumb =
                                            $rtGallery[0] ??
                                            ($rt->isBedInventory()
                                                ? '/images/hospitality/hero-sanctuary.svg'
                                                : '/images/hospitality/mukundapur-suite.svg');
                                        $availCnt = (int) ($entry['available_count'] ?? 0);
                                    ?>
                                    <div
                                        class="group overflow-hidden rounded-2xl border-2 p-4 transition duration-300 sm:p-5 <?php echo e($isSelected ? 'border-[#ff9900] bg-gradient-to-r from-linen/90 to-white ring-2 ring-[#0052cc]/20 shadow-md' : 'border-sandstone/80 bg-white hover:border-aurora-indigo/40'); ?>">
                                        <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
                                            <div class="flex items-start gap-4">
                                                <div
                                                    class="relative h-20 w-24 shrink-0 overflow-hidden rounded-xl bg-obsidian">
                                                    <img src="<?php echo e($rtThumb); ?>" alt="<?php echo e($cleanTerm($rt->name)); ?>"
                                                        onerror="this.onerror=null;this.src='/images/hospitality/mukundapur-suite.svg';"
                                                        class="hcn-img-zoom h-full w-full object-cover">
                                                    <span
                                                        class="absolute top-1.5 left-1.5 flex h-5 w-5 items-center justify-center rounded-full bg-white p-0.5 shadow-xs">
                                                        <img src="<?php echo e($bhLogoIcon); ?>" alt=""
                                                            class="h-full w-full object-contain">
                                                    </span>
                                                </div>

                                                <div>
                                                    <div class="flex flex-wrap items-center gap-2">
                                                        <span
                                                            class="rounded-full bg-obsidian px-2.5 py-0.5 text-[10px] font-bold uppercase tracking-wider text-brass-light">
                                                            <?php echo e($rt->isBedInventory() ? 'Capsule Pod' : 'Private Suite'); ?>

                                                        </span>
                                                        <span
                                                            class="rounded-full px-2.5 py-0.5 text-[11px] font-bold <?php echo e($availCnt > 0 ? 'bg-emerald-500/12 text-emerald-800' : 'bg-rose-100 text-rose-700'); ?>">
                                                            <?php echo e($availCnt); ?> available
                                                        </span>
                                                    </div>
                                                    <h3 class="mt-1.5 font-serif text-xl font-bold text-obsidian">
                                                        <?php echo e($cleanTerm($rt->name)); ?></h3>
                                                    <p class="mt-0.5 text-xs text-obsidian/65">
                                                        <?php echo e($rt->bed_configuration ?: 'Orthopedic Comfort'); ?> · Max
                                                        <?php echo e($rt->max_occupancy); ?> guest(s)
                                                    </p>
                                                </div>
                                            </div>

                                            <div class="flex items-center justify-between gap-4 sm:justify-end">
                                                <div class="text-right tabular-nums">
                                                    <div class="font-serif text-2xl font-bold text-obsidian">
                                                        ₹<?php echo e(number_format($rt->base_rate, 0)); ?></div>
                                                    <div class="text-[11px] text-obsidian/55">per
                                                        <?php echo e($rt->inventory_unit); ?> / night</div>
                                                </div>

                                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($availCnt > 0): ?>
                                                    <button type="button"
                                                        wire:click="selectCategory(<?php echo e($rt->id); ?>)"
                                                        class="rounded-full px-5 py-2.5 text-xs font-bold uppercase tracking-wider transition <?php echo e($isSelected ? 'bg-emerald-deep text-white shadow-md' : 'bg-obsidian text-white hover:bg-aurora-indigo'); ?>">
                                                        <?php echo e($isSelected ? '✓ Selected' : 'Select'); ?>

                                                    </button>
                                                <?php else: ?>
                                                    <span
                                                        class="rounded-full bg-stone-warm px-4 py-2 text-xs font-bold text-obsidian/45">Sold
                                                        Out</span>
                                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                            </div>
                                        </div>
                                    </div>
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                            </div>

                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($selectedRoomType): ?>
                                <div
                                    class="mt-6 grid gap-4 rounded-2xl border border-aurora-indigo/20 bg-linen/80 p-5 sm:grid-cols-2">
                                    <div>
                                        <label
                                            class="block text-[11px] font-bold uppercase tracking-wider text-obsidian/70">
                                            Quantity (<?php echo e(ucfirst($selectedRoomType->inventory_unit)); ?>s)
                                        </label>
                                        <input type="number" min="1" max="10"
                                            wire:model.live="quantity"
                                            class="bh-funnel-input mt-1.5 w-full px-3.5 py-2.5 text-sm font-bold">
                                    </div>

                                    <div>
                                        <label
                                            class="block text-[11px] font-bold uppercase tracking-wider text-obsidian/70">Rate
                                            &amp; Meal Plan</label>
                                        <select wire:model.live="selectedRatePlanId"
                                            class="bh-funnel-input bh-funnel-select mt-1.5 w-full px-3.5 py-2.5 text-xs font-semibold">
                                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $selectedRoomType->ratePlans; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $rp): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                                                <option value="<?php echo e($rp->id); ?>"><?php echo e($cleanTerm($rp->name)); ?>

                                                    (<?php echo e(strtoupper(str_replace('_', ' ', $rp->meal_plan))); ?>)</option>
                                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                        </select>
                                    </div>
                                </div>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                            <div class="mt-8 flex items-center justify-between border-t border-sandstone/75 pt-5">
                                <button type="button" wire:click="goToStep(1)"
                                    class="rounded-full border border-sandstone bg-white px-6 py-3 text-xs font-bold text-obsidian transition hover:border-aurora-indigo">
                                    &larr; Back
                                </button>
                                <button type="button" wire:click="goToStep(3)" data-magnetic
                                    class="btn-aurora bh-btn-shine rounded-full px-8 py-3.5 text-xs font-bold uppercase tracking-widest text-white shadow-xl">
                                    Continue to Guest Details &rarr;
                                </button>
                            </div>
                        </div>
                    </section>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($step === 3): ?>
                    <section class="glass-card hcn-conic-frame hcn-ultra-card rounded-3xl p-6 shadow-xl sm:p-8">
                        <div class="relative z-10">
                            <div
                                class="flex flex-wrap items-center justify-between gap-3 border-b border-sandstone/75 pb-4">
                                <div>
                                    <p class="text-[10px] font-bold uppercase tracking-[0.22em] text-aurora-indigo">
                                        Step 03 of 04</p>
                                    <h2 class="mt-0.5 font-serif text-2xl font-bold text-obsidian sm:text-3xl">Primary
                                        Guest &amp; Stay Preferences</h2>
                                </div>
                                <span class="bh-mini-icon-disc" style="width: 28px; height: 28px;">
                                    <img src="<?php echo e($bhLogoIcon); ?>" alt="BookingHai"
                                        class="h-full w-full object-contain">
                                </span>
                            </div>

                            <div class="mt-6 grid gap-5 sm:grid-cols-2">
                                <div class="sm:col-span-2">
                                    <label
                                        class="block text-[11px] font-bold uppercase tracking-wider text-obsidian/65">Full
                                        Name (As on Government ID) *</label>
                                    <input type="text" wire:model="guestName" placeholder="e.g. Rohan Chatterjee"
                                        class="bh-funnel-input mt-1.5 w-full px-4 py-2.5 text-sm font-medium">
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['guestName'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                        <p class="mt-1 text-xs font-semibold text-rose-600"><?php echo e($message); ?></p>
                                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                </div>

                                <div>
                                    <label
                                        class="block text-[11px] font-bold uppercase tracking-wider text-obsidian/65">Mobile
                                        / WhatsApp Number *</label>
                                    <div class="mt-1.5 flex gap-2">
                                        <input type="text" wire:model="countryCode"
                                            class="bh-funnel-input w-20 px-3 py-2.5 text-center font-mono text-sm font-bold">
                                        <input type="text" wire:model="guestPhone" placeholder="9830012345"
                                            class="bh-funnel-input flex-1 px-4 py-2.5 text-sm font-medium">
                                    </div>
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['guestPhone'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                        <p class="mt-1 text-xs font-semibold text-rose-600"><?php echo e($message); ?></p>
                                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                </div>

                                <div>
                                    <label
                                        class="block text-[11px] font-bold uppercase tracking-wider text-obsidian/65">Email
                                        Address (For GST Invoice)</label>
                                    <input type="email" wire:model="guestEmail" placeholder="guest@example.com"
                                        class="bh-funnel-input mt-1.5 w-full px-4 py-2.5 text-sm font-medium">
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['guestEmail'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                        <p class="mt-1 text-xs font-semibold text-rose-600"><?php echo e($message); ?></p>
                                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                </div>

                                <div>
                                    <label
                                        class="block text-[11px] font-bold uppercase tracking-wider text-obsidian/65">Billing
                                        State (GST Place of Supply)</label>
                                    <input type="text" wire:model="guestState" placeholder="West Bengal"
                                        class="bh-funnel-input mt-1.5 w-full px-4 py-2.5 text-sm font-medium">
                                </div>

                                <div>
                                    <label
                                        class="block text-[11px] font-bold uppercase tracking-wider text-obsidian/65">Expected
                                        Arrival Time</label>
                                    <input type="time" wire:model="expectedArrivalTime"
                                        class="bh-funnel-input mt-1.5 w-full px-4 py-2.5 text-sm font-semibold">
                                </div>

                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($selectedRoomType?->isBedInventory()): ?>
                                    <div>
                                        <label
                                            class="block text-[11px] font-bold uppercase tracking-wider text-obsidian/65">Guest
                                            Gender (Dorm Wing Policy)</label>
                                        <select wire:model="guestGender"
                                            class="bh-funnel-input bh-funnel-select mt-1.5 w-full px-4 py-2.5 text-xs font-semibold">
                                            <option value="any">Prefer not to specify / Mixed Wing</option>
                                            <option value="female">Female</option>
                                            <option value="male">Male</option>
                                        </select>
                                    </div>
                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($children > 0): ?>
                                    <div>
                                        <label
                                            class="block text-[11px] font-bold uppercase tracking-wider text-obsidian/65">Children
                                            Ages (comma-separated)</label>
                                        <input type="text" wire:model="childrenAges" placeholder="e.g., 5, 9"
                                            class="bh-funnel-input mt-1.5 w-full px-4 py-2.5 text-sm">
                                    </div>
                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                                <div class="sm:col-span-2">
                                    <label
                                        class="block text-[11px] font-bold uppercase tracking-wider text-obsidian/65">Special
                                        Requests (Ground floor, early check-in, meal notes)</label>
                                    <textarea wire:model="specialRequests" rows="3"
                                        placeholder="Let our Kolkata reception desk know any hospital, flight, or dietary preferences..."
                                        class="bh-funnel-input mt-1.5 w-full px-4 py-2.5 text-sm"></textarea>
                                </div>

                                <div
                                    class="space-y-2.5 rounded-2xl border border-sandstone/80 bg-linen/70 p-4 text-xs text-obsidian/80 sm:col-span-2">
                                    <label class="flex cursor-pointer items-center gap-2.5">
                                        <input type="checkbox" wire:model="whatsappConsent"
                                            class="h-4 w-4 rounded border-sandstone text-emerald-deep">
                                        <span class="font-medium">Send instant BookingHai reservation updates &amp;
                                            check-in pin on WhatsApp.</span>
                                    </label>
                                    <label class="flex cursor-pointer items-center gap-2.5">
                                        <input type="checkbox" wire:model="emailConsent"
                                            class="h-4 w-4 rounded border-sandstone text-emerald-deep">
                                        <span class="font-medium">Email my SAC 996311 itemized GST invoice &amp;
                                            booking confirmation.</span>
                                    </label>
                                </div>
                            </div>

                            <div class="mt-8 flex items-center justify-between border-t border-sandstone/75 pt-5">
                                <button type="button" wire:click="goToStep(2)"
                                    class="rounded-full border border-sandstone bg-white px-6 py-3 text-xs font-bold text-obsidian transition hover:border-aurora-indigo">
                                    &larr; Back
                                </button>
                                <button type="button" wire:click="goToStep(4)" data-magnetic
                                    class="btn-aurora bh-btn-shine rounded-full px-8 py-3.5 text-xs font-bold uppercase tracking-widest text-white shadow-xl">
                                    Review Quote &amp; Confirm &rarr;
                                </button>
                            </div>
                        </div>
                    </section>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($step === 4): ?>
                    <section class="glass-card hcn-conic-frame hcn-ultra-card rounded-3xl p-6 shadow-xl sm:p-8">
                        <div class="relative z-10">
                            <div
                                class="flex flex-wrap items-center justify-between gap-3 border-b border-sandstone/75 pb-4">
                                <div>
                                    <p class="text-[10px] font-bold uppercase tracking-[0.22em] text-aurora-emerald">
                                        Step 04 of 04 · Final Confirmation</p>
                                    <h2 class="mt-0.5 font-serif text-2xl font-bold text-obsidian sm:text-3xl">Apply
                                        Privilege Code &amp; Lock Stay</h2>
                                </div>
                                <span class="bh-wordmark-badge">
                                    <img src="<?php echo e($bhLogoFull); ?>" alt="BookingHai"
                                        style="height: 19px; width: auto; object-fit: contain;">
                                </span>
                            </div>

                            
                            <div class="mt-6 rounded-2xl border border-sandstone bg-linen/80 p-4 sm:p-5">
                                <div class="flex flex-wrap items-center justify-between gap-2">
                                    <label class="text-[11px] font-bold uppercase tracking-wider text-obsidian/70">
                                        Have a BookingHai Promo or Corporate Code?
                                    </label>
                                    <button type="button" wire:click="$set('couponCode', 'WELCOME10')"
                                        class="rounded-full border border-emerald-500/35 bg-emerald-500/10 px-3 py-0.5 font-mono text-[10px] font-bold text-emerald-800 transition hover:bg-emerald-500/20">
                                        Tap to Apply WELCOME10
                                    </button>
                                </div>

                                <div class="mt-2.5 flex gap-2">
                                    <input type="text" wire:model.live.debounce.400ms="couponCode"
                                        placeholder="Enter WELCOME10 or Corporate Voucher"
                                        class="bh-funnel-input flex-1 px-4 py-2.5 font-mono text-sm font-bold uppercase">
                                </div>

                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!empty($quote['coupon_error'])): ?>
                                    <p class="mt-2 text-xs font-semibold text-rose-600">
                                        <?php echo e($cleanTerm($quote['coupon_error'])); ?></p>
                                <?php elseif(!empty($quote['coupon'])): ?>
                                    <p class="mt-2 text-xs font-bold text-emerald-deep">
                                        ✓ BookingHai Privilege <?php echo e($quote['coupon']->code); ?> applied
                                        (-₹<?php echo e(number_format($quote['discount'], 2)); ?>)
                                    </p>
                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            </div>

                            
                            <div class="mt-6 grid gap-5 md:grid-cols-2">
                                
                                <div
                                    class="group flex flex-col justify-between overflow-hidden rounded-3xl border-2 border-emerald-600 bg-gradient-to-b from-emerald-500/[0.06] to-white shadow-lg">
                                    <div>
                                        <div class="relative h-28 overflow-hidden bg-obsidian">
                                            <img src="/images/hospitality/hero-sanctuary.svg" alt="Online Lock"
                                                class="hcn-img-zoom h-full w-full object-cover opacity-85">
                                            <div
                                                class="absolute inset-0 bg-gradient-to-t from-midnight/90 via-midnight/30 to-transparent">
                                            </div>
                                            <span
                                                class="absolute top-3 left-3 rounded-full bg-emerald-600 px-3 py-1 text-[10px] font-extrabold uppercase tracking-wider text-white shadow-sm">
                                                Recommended · Locks Unit Now
                                            </span>
                                            <span
                                                class="absolute top-3 right-3 flex h-7 w-7 items-center justify-center rounded-full bg-white p-1">
                                                <img src="<?php echo e($bhLogoIcon); ?>" alt="BookingHai"
                                                    class="h-full w-full object-contain">
                                            </span>
                                        </div>
                                        <div class="p-6 pb-2">
                                            <h3 class="font-serif text-2xl font-bold text-obsidian">Online Hold &amp;
                                                Gateway Checkout</h3>
                                            <p class="mt-2 text-xs leading-relaxed text-obsidian/75">
                                                Immediately locks your concrete room or capsule pod in the
                                                <strong>BookingHai</strong> database for 30 minutes and opens secure
                                                checkout with instant GST invoice generation.
                                            </p>

                                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($quote): ?>
                                                <div class="mt-4 grid grid-cols-2 gap-2.5 text-left">
                                                    <label
                                                        class="cursor-pointer rounded-2xl border p-3 transition <?php echo e($paymentOption === 'advance' ? 'border-emerald-600 bg-emerald-500/10 ring-1 ring-emerald-600' : 'border-sandstone bg-white hover:border-emerald-600/50'); ?>">
                                                        <input type="radio" wire:model.live="paymentOption" value="advance" class="sr-only">
                                                        <span class="block text-[10px] font-bold uppercase tracking-wider text-obsidian/65">Advance Lock</span>
                                                        <span class="mt-0.5 block font-mono text-sm font-extrabold text-emerald-deep">₹<?php echo e(number_format($quote['deposit_required'], 2)); ?></span>
                                                        <span class="mt-0.5 block text-[10px] text-obsidian/60">Balance at check-in</span>
                                                    </label>

                                                    <label
                                                        class="cursor-pointer rounded-2xl border p-3 transition <?php echo e($paymentOption === 'full' ? 'border-emerald-600 bg-emerald-500/10 ring-1 ring-emerald-600' : 'border-sandstone bg-white hover:border-emerald-600/50'); ?>">
                                                        <input type="radio" wire:model.live="paymentOption" value="full" class="sr-only">
                                                        <span class="block text-[10px] font-bold uppercase tracking-wider text-obsidian/65">Full Payment (100%)</span>
                                                        <span class="mt-0.5 block font-mono text-sm font-extrabold text-emerald-deep">₹<?php echo e(number_format($quote['total'], 2)); ?></span>
                                                        <span class="mt-0.5 block text-[10px] text-obsidian/60">Zero due at check-in</span>
                                                    </label>
                                                </div>
                                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                        </div>
                                    </div>
                                    <div class="p-6 pt-4">
                                        <button type="button" wire:click="submitOnlineReservation"
                                            class="btn-aurora bh-btn-shine w-full rounded-full py-3.5 text-xs font-bold uppercase tracking-widest text-white shadow-xl">
                                            <?php echo e($paymentOption === 'full' ? 'Lock Room & Pay Full Amount →' : 'Lock Room & Pay Advance →'); ?>

                                        </button>
                                    </div>
                                </div>

                                
                                <div
                                    class="group flex flex-col justify-between overflow-hidden rounded-3xl border border-sandstone bg-white/90 shadow-sm">
                                    <div>
                                        <div class="relative h-28 overflow-hidden bg-obsidian">
                                            <img src="/images/hospitality/concierge-welcome.svg"
                                                alt="WhatsApp Enquiry"
                                                class="hcn-img-zoom h-full w-full object-cover opacity-80">
                                            <div
                                                class="absolute inset-0 bg-gradient-to-t from-midnight/90 via-midnight/30 to-transparent">
                                            </div>
                                            <span
                                                class="absolute top-3 left-3 rounded-full bg-sky-500/90 px-3 py-1 text-[10px] font-bold uppercase tracking-wider text-white backdrop-blur-md">
                                                Enquiry Only · Desk Assisted
                                            </span>
                                        </div>
                                        <div class="p-6 pb-2">
                                            <h3 class="font-serif text-2xl font-bold text-obsidian">Submit WhatsApp
                                                Desk Enquiry</h3>
                                            <p class="mt-2 text-xs leading-relaxed text-obsidian/75">
                                                Logs your request with our Kolkata duty manager and opens WhatsApp
                                                Click-to-Chat. Inventory is <strong>not locked</strong> until staff
                                                confirms or online deposit succeeds.
                                            </p>
                                        </div>
                                    </div>
                                    <div class="p-6 pt-4">
                                        <button type="button" wire:click="submitWhatsAppEnquiry"
                                            class="w-full rounded-full border-2 border-emerald-deep py-3.5 text-xs font-bold uppercase tracking-widest text-emerald-deep transition hover:bg-emerald-deep hover:text-white">
                                            💬 Send Enquiry on WhatsApp
                                        </button>
                                    </div>
                                </div>
                            </div>

                            <div class="mt-6 border-t border-sandstone/75 pt-4">
                                <button type="button" wire:click="goToStep(3)"
                                    class="text-xs font-bold text-aurora-indigo hover:underline">
                                    &larr; Edit Guest Details &amp; Preferences
                                </button>
                            </div>
                        </div>
                    </section>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </div>

            
            
            
            <aside class="lg:col-span-4">
                <div
                    class="glass-card hcn-conic-frame hcn-ultra-card sticky top-28 overflow-hidden rounded-3xl shadow-2xl">
                    
                    <div class="relative h-36 overflow-hidden bg-obsidian">
                        <img src="<?php echo e($sidebarPreviewPhoto); ?>"
                            alt="<?php echo e($cleanTerm($selectedProperty?->name ?? 'BookingHai Property')); ?>"
                            onerror="this.onerror=null;this.src='/images/hospitality/hero-sanctuary.svg';"
                            class="hcn-kenburns h-full w-full object-cover opacity-85">
                        <div class="absolute inset-0 bg-gradient-to-t from-midnight via-midnight/35 to-transparent">
                        </div>

                        <span class="bh-wordmark-badge absolute top-3.5 left-3.5">
                            <img src="<?php echo e($bhLogoFull); ?>" alt="BookingHai"
                                style="height: 17px; width: auto; object-fit: contain;">
                        </span>

                        <div class="absolute inset-x-5 bottom-3 text-white">
                            <span class="block text-[10px] font-bold uppercase tracking-[0.22em] text-brass-light">
                                Live Itemized Folio Quote
                            </span>
                            <h3 class="mt-0.5 truncate font-serif text-xl font-bold">
                                <?php echo e($selectedProperty?->name ?? 'Select Property'); ?>

                            </h3>
                        </div>
                    </div>

                    <div class="relative z-10 p-6">
                        <div
                            class="flex flex-wrap items-center justify-between gap-2 rounded-2xl border border-sandstone/80 bg-linen/75 px-3.5 py-2.5 text-xs text-obsidian/80">
                            <span>📅 <?php echo e($checkIn); ?> &rarr; <?php echo e($checkOut); ?></span>
                            <span class="font-semibold"><?php echo e($adults); ?> Ad · <?php echo e($children); ?> Ch</span>
                        </div>

                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($quote && $selectedRoomType): ?>
                            <div class="mt-5 space-y-2.5 text-xs tabular-nums">
                                <div class="flex items-center justify-between border-b border-sandstone/70 pb-2.5">
                                    <span class="font-serif text-sm font-bold text-obsidian">
                                        <?php echo e($quantity); ?> × <?php echo e($cleanTerm($selectedRoomType->name)); ?>

                                    </span>
                                    <span
                                        class="rounded-md bg-emerald-500/10 px-2 py-0.5 font-mono text-[10px] font-bold text-emerald-800">
                                        <?php echo e($quote['nights']); ?> <?php echo e($quote['nights'] == 1 ? 'Night' : 'Nights'); ?>

                                    </span>
                                </div>

                                <div class="flex justify-between text-obsidian/80">
                                    <span>Stay Base Subtotal</span>
                                    <span class="font-semibold">₹<?php echo e(number_format($quote['subtotal'], 2)); ?></span>
                                </div>

                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($quote['discount'] > 0): ?>
                                    <div class="flex justify-between font-bold text-emerald-deep">
                                        <span>BookingHai Promo Discount</span>
                                        <span>-₹<?php echo e(number_format($quote['discount'], 2)); ?></span>
                                    </div>
                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                                <div class="flex justify-between text-obsidian/75">
                                    <span>Taxable Value (SAC <?php echo e($quote['sac_hsn_code']); ?>)</span>
                                    <span>₹<?php echo e(number_format($quote['taxable_amount'], 2)); ?></span>
                                </div>

                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($quote['cgst'] > 0): ?>
                                    <div class="flex justify-between text-obsidian/65">
                                        <span>CGST + SGST (<?php echo e($quote['tax_rate_percent']); ?>%)</span>
                                        <span>₹<?php echo e(number_format($quote['cgst'] + $quote['sgst'], 2)); ?></span>
                                    </div>
                                <?php elseif($quote['igst'] > 0): ?>
                                    <div class="flex justify-between text-obsidian/65">
                                        <span>IGST (<?php echo e($quote['tax_rate_percent']); ?>%)</span>
                                        <span>₹<?php echo e(number_format($quote['igst'], 2)); ?></span>
                                    </div>
                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                                <div
                                    class="flex items-baseline justify-between border-t border-sandstone pt-3 text-base font-bold text-obsidian">
                                    <span>Total Payable</span>
                                    <span
                                        class="font-serif text-2xl text-emerald-deep">₹<?php echo e(number_format($quote['total'], 2)); ?></span>
                                </div>

                                <div
                                    class="flex items-center justify-between rounded-xl bg-aurora-indigo/[0.06] px-3 py-2 text-aurora-indigo">
                                    <span class="font-semibold">Instant Lock Deposit</span>
                                    <span
                                        class="font-mono font-bold">₹<?php echo e(number_format($quote['deposit_required'], 2)); ?></span>
                                </div>
                            </div>
                        <?php else: ?>
                            <div
                                class="mt-5 rounded-2xl border border-dashed border-sandstone bg-linen/50 p-4 text-center text-xs text-obsidian/65">
                                Select a suite or capsule pod category in <strong>Step 2</strong> to compute live
                                nightly tariffs and SAC 996311 GST breakdown.
                            </div>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                        
                        <div
                            class="mt-5 flex items-center gap-2.5 border-t border-sandstone/70 pt-4 text-[11px] text-obsidian/65">
                            <span class="bh-mini-icon-disc">
                                <img src="<?php echo e($bhLogoIcon); ?>" alt="BookingHai"
                                    class="h-full w-full object-contain">
                            </span>
                            <span>Zero hidden fees · Instant GST invoice upon deposit</span>
                        </div>
                    </div>
                </div>
            </aside>
        </div>
    </div>
</div>
<?php /**PATH C:\abhi_workspace\hcn_new1\hcn\resources\views/livewire/public-site/booking-funnel.blade.php ENDPATH**/ ?>