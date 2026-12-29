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

    $gallery = $property->allGalleryImages();
    if (empty($gallery)) {
        $gallery = [
            '/images/hospitality/hero-sanctuary.svg',
            '/images/hospitality/mukundapur-suite.svg',
            '/images/hospitality/kolkata-heritage-lounge.svg',
            '/images/hospitality/rooftop-infinity-pool.svg',
        ];
    }
    $currentStagePhoto = $activePhoto ?: $gallery[0] ?? '/images/hospitality/hero-sanctuary.svg';
    $totalLiveUnits = collect($categories)->sum(fn($c) => (int) ($c['available_count'] ?? 0));
    $propBrandLogo = $property->displayLogoUrl() ?: $bhLogoIcon;
?>

<div class="relative overflow-x-clip" x-data="{
    lightboxOpen: false,
    lightboxSrc: <?php echo \Illuminate\Support\Js::from($currentStagePhoto)->toHtml() ?>,
    openFaq: 0,
    openLightbox(src) {
        this.lightboxSrc = src;
        this.lightboxOpen = true;
    }
}" @keydown.escape.window="lightboxOpen = false"
    @mousemove.window="
        const target = $event.target.closest('.hcn-ultra-card');
        if (target) {
            const rect = target.getBoundingClientRect();
            target.style.setProperty('--mx', ($event.clientX - rect.left) + 'px');
            target.style.setProperty('--my', ($event.clientY - rect.top) + 'px');
        }
     ">

    
    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(app(\App\Services\ModuleManagerService::class)->isActive(\App\Services\ModuleManagerService::MODULE_SEO_BLOG)): ?>
        <?php $__env->startPush('head'); ?>
            <script type="application/ld+json">
            <?php echo json_encode([
                '<?php $__contextArgs = [];
if (context()->has($__contextArgs[0])) :
if (isset($value)) { $__contextPrevious[] = $value; }
$value = context()->get($__contextArgs[0]); ?>' => 'https://schema.org',
                '@type' => 'LodgingBusiness',
                'name' => $cleanTerm($property->name),
                'description' => $cleanTerm($property->short_summary),
                'image' => $currentStagePhoto,
                'logo' => $bhLogoFull,
                'telephone' => $property->contact_phone,
                'email' => $property->contact_email,
                'url' => url('/properties/'.$property->slug),
                'address' => [
                    '@type' => 'PostalAddress',
                    'streetAddress' => $property->address_line_1,
                    'addressLocality' => $property->city,
                    'addressRegion' => $property->state,
                    'postalCode' => $property->postal_code,
                    'addressCountry' => 'IN',
                ],
            ], JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT); ?>

            </script>
        <?php $__env->stopPush(); ?>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

    
    <?php echo $__env->make('partials.bookinghai-loader', [
        'enableInitialPreloader' => false,
        'preloaderSubtitle' => 'Syncing Live Property Tariffs & Rooms',
    ], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

    
    <style>
        @keyframes bhPropKenBurns {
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

        @keyframes bhPropSheen {
            0% {
                transform: translateX(-140%) skewX(-18deg);
            }

            100% {
                transform: translateX(240%) skewX(-18deg);
            }
        }

        @keyframes bhPropGradientShift {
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

        @keyframes bhPropBtnBeam {
            0% {
                transform: translateX(-160%) skewX(-22deg);
            }

            45%,
            100% {
                transform: translateX(260%) skewX(-22deg);
            }
        }

        @keyframes bhPropFloat {

            0%,
            100% {
                transform: translateY(0px);
            }

            50% {
                transform: translateY(-5px);
            }
        }

        .hcn-kenburns {
            animation: bhPropKenBurns 22s ease-in-out infinite;
            will-change: transform;
        }

        .hcn-levitate {
            animation: bhPropFloat 5.8s ease-in-out infinite;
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
            animation: bhPropSheen 1.1s cubic-bezier(0.22, 1, 0.36, 1);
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
            animation: bhPropGradientShift 7s ease infinite;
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
            animation: bhPropBtnBeam 3.8s cubic-bezier(0.22, 1, 0.36, 1) infinite;
            pointer-events: none;
        }

        .bh-brand-chip {
            display: inline-flex;
            align-items: center;
            gap: 0.45rem;
            padding: 0.25rem 0.75rem 0.25rem 0.3rem;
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

        .bh-toolbar-input {
            background-color: #ffffff;
            border: 1px solid rgba(15, 23, 42, 0.14);
            border-radius: 0.85rem;
            transition: border-color 0.25s ease, box-shadow 0.25s ease;
        }

        .bh-toolbar-input:focus {
            border-color: #0052cc;
            outline: none;
            box-shadow: 0 0 0 3px rgba(0, 82, 204, 0.14);
        }
    </style>

    
    <div
        class="aurora-orb pointer-events-none absolute top-20 -left-24 h-80 w-80 rounded-full bg-aurora-emerald/15 blur-3xl">
    </div>
    <div
        class="aurora-orb-slow pointer-events-none absolute top-44 -right-24 h-96 w-96 rounded-full bg-aurora-indigo/15 blur-3xl">
    </div>

    <div class="relative pt-28 pb-24 sm:pt-32">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">

            
            
            
            <div class="mb-7 flex flex-wrap items-center justify-between gap-3">
                <nav aria-label="Breadcrumb"
                    class="inline-flex flex-wrap items-center gap-2 rounded-full border border-sandstone/80 bg-white/85 px-4 py-2 text-xs text-obsidian/70 shadow-xs backdrop-blur-md">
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
                    <span class="font-bold text-obsidian"><?php echo e($property->name); ?></span>
                </nav>

                <div class="bh-brand-chip">
                    <span class="bh-mini-icon-disc">
                        <img src="<?php echo e($bhLogoIcon); ?>" alt="BookingHai" class="h-full w-full object-contain">
                    </span>
                    <span>BookingHai Official Property · SAC 996311 GST</span>
                </div>
            </div>

            
            
            
            <div class="glass-card hcn-ultra-card rounded-3xl p-6 sm:p-8">
                <div class="relative z-10 flex flex-col justify-between gap-6 lg:flex-row lg:items-end">
                    <div class="flex items-start gap-4 sm:gap-5">
                        <div
                            class="flex h-16 w-16 shrink-0 items-center justify-center rounded-2xl border border-sandstone bg-white p-2 shadow-md sm:h-20 sm:w-20">
                            <img src="<?php echo e($propBrandLogo); ?>" alt="<?php echo e($property->name); ?> logo"
                                onerror="this.onerror=null;this.src='<?php echo e($bhLogoIcon); ?>';"
                                class="h-full w-full object-contain">
                        </div>

                        <div>
                            <div class="flex flex-wrap items-center gap-2">
                                <span
                                    class="rounded-full bg-obsidian px-3.5 py-1 text-[10px] font-bold uppercase tracking-[0.2em] text-brass-light">
                                    <?php echo e($property->type->label()); ?>

                                </span>
                                <span
                                    class="rounded-full border border-sandstone bg-linen px-3.5 py-1 text-[10px] font-bold uppercase tracking-wider text-obsidian/80">
                                    <?php echo e($property->inventory_mode->label()); ?>

                                </span>
                                <span
                                    class="inline-flex items-center gap-1.5 rounded-full border border-emerald-500/30 bg-emerald-500/10 px-3 py-1 text-[10px] font-bold uppercase tracking-wider text-emerald-800">
                                    <span class="h-2 w-2 animate-pulse rounded-full bg-emerald-500"></span>
                                    <?php echo e($totalLiveUnits); ?> Units Available
                                </span>
                            </div>

                            <h1 class="mt-3 font-serif text-3xl font-bold tracking-tight text-obsidian sm:text-5xl">
                                <?php echo e(($property->name)); ?>

                            </h1>

                            <p class="mt-2 flex flex-wrap items-center gap-2 text-xs text-obsidian/70 sm:text-sm">
                                <span>📍 <?php echo e($property->address_line_1); ?>, <?php echo e($property->area); ?>,
                                    <?php echo e($property->city); ?> <?php echo e($property->postal_code); ?></span>
                            </p>
                        </div>
                    </div>

                    <div class="flex flex-wrap items-center gap-3">
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($whatsappUrl): ?>
                            <a href="<?php echo e($whatsappUrl); ?>" target="_blank" rel="noopener"
                                class="inline-flex items-center gap-2 rounded-full border border-emerald-600/35 bg-emerald-500/10 px-5 py-3 text-xs font-bold uppercase tracking-wider text-emerald-900 transition hover:bg-emerald-deep hover:text-white">
                                <span>💬 WhatsApp Desk ↗</span>
                            </a>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        <a href="<?php echo e(route('book', ['property' => $property->slug, 'check_in' => $checkIn, 'check_out' => $checkOut, 'adults' => $adults])); ?>"
                            wire:navigate data-magnetic
                            class="btn-aurora bh-btn-shine inline-flex items-center gap-2 rounded-full px-7 py-3.5 text-xs font-bold uppercase tracking-widest text-white shadow-lg">
                            <span>Reserve on BookingHai</span>
                            <span aria-hidden="true">&rarr;</span>
                        </a>
                    </div>
                </div>
            </div>

            
            
            
            <div class="mt-8 grid gap-5 lg:grid-cols-12">
                
                <div
                    class="glass-card hcn-conic-frame hcn-ultra-card group overflow-hidden rounded-3xl bg-obsidian p-2 shadow-2xl lg:col-span-8">
                    <div class="relative aspect-[16/10] overflow-hidden rounded-2xl bg-obsidian">
                        <img src="<?php echo e($currentStagePhoto); ?>" alt="<?php echo e($property->name); ?>"
                            onerror="this.onerror=null;this.src='/images/hospitality/hero-sanctuary.svg';"
                            class="hcn-kenburns hcn-img-zoom h-full w-full object-cover">
                        <div
                            class="pointer-events-none absolute inset-0 bg-gradient-to-t from-midnight/90 via-midnight/15 to-transparent">
                        </div>

                        <div
                            class="hcn-levitate absolute top-4 left-4 inline-flex items-center gap-2 rounded-full border border-emerald-400/35 bg-midnight/85 py-1 pr-3.5 pl-1.5 text-[10px] font-bold uppercase tracking-wider text-emerald-300 backdrop-blur-md">
                            <span class="bh-mini-icon-disc" style="width: 18px; height: 18px;">
                                <img src="<?php echo e($bhLogoIcon); ?>" alt="" class="h-full w-full object-contain">
                            </span>
                            <span>BookingHai Verified Property Tour</span>
                        </div>

                        <div class="bh-wordmark-badge absolute top-4 right-4">
                            <img src="<?php echo e($bhLogoFull); ?>" alt="BookingHai"
                                style="height: 19px; width: auto; object-fit: contain;">
                        </div>

                        <div
                            class="absolute inset-x-4 bottom-4 flex flex-wrap items-end justify-between gap-3 text-white">
                            <div>
                                <span
                                    class="text-[10px] font-bold uppercase tracking-[0.22em] text-brass-light"><?php echo e($property->area); ?>

                                    · <?php echo e($property->city); ?></span>
                                <p class="font-serif text-lg font-bold sm:text-2xl"><?php echo e(count($gallery)); ?> Architectural
                                    Perspectives</p>
                            </div>
                            <button type="button" @click="openLightbox('<?php echo e($currentStagePhoto); ?>')"
                                class="inline-flex items-center gap-1.5 rounded-full border border-white/25 bg-midnight/85 px-4 py-2 text-[11px] font-bold uppercase tracking-wider text-white backdrop-blur-md transition hover:bg-white hover:text-obsidian">
                                <span>⛶ Fullscreen HD</span>
                            </button>
                        </div>
                    </div>
                </div>

                
                <div class="glass-card rounded-3xl p-3.5 lg:col-span-4">
                    <div class="mb-2.5 flex items-center justify-between px-1">
                        <span class="text-[10px] font-bold uppercase tracking-widest text-obsidian/60">Select Camera
                            Angle</span>
                        <span class="font-mono text-[11px] font-bold text-aurora-indigo">📷
                            <?php echo e(count($gallery)); ?></span>
                    </div>
                    <div
                        class="hcn-inner-scroll grid max-h-[385px] grid-cols-3 gap-2.5 overflow-y-auto pr-1 lg:grid-cols-2">
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $gallery; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $thumb): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                            <button type="button" wire:click="selectPhoto('<?php echo e($thumb); ?>')"
                                class="group relative overflow-hidden rounded-2xl border-2 transition duration-300 <?php echo e($currentStagePhoto === $thumb ? 'border-[#ff9900] ring-2 ring-[#0052cc]/30 scale-[1.02] shadow-md opacity-100' : 'border-transparent opacity-75 hover:opacity-100'); ?>">
                                <img src="<?php echo e($thumb); ?>" alt="<?php echo e($cleanTerm($property->name)); ?> gallery view"
                                    onerror="this.onerror=null;this.src='/images/hospitality/hero-sanctuary.svg';"
                                    class="aspect-[16/10] w-full object-cover transition duration-500 group-hover:scale-110">
                            </button>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                    </div>
                </div>
            </div>

            
            
            
            <div class="glass-card hcn-conic-frame hcn-ultra-card mt-9 rounded-3xl p-5 shadow-xl sm:p-6">
                <div class="relative z-10 grid items-end gap-4 sm:grid-cols-2 lg:grid-cols-12">
                    <div class="lg:col-span-3">
                        <label class="block text-[10px] font-bold uppercase tracking-wider text-obsidian/65">Check-In
                            Date</label>
                        <input type="date" wire:model.live="checkIn" min="<?php echo e(now()->toDateString()); ?>"
                            class="bh-toolbar-input mt-1.5 w-full px-3.5 py-2.5 text-xs font-semibold text-obsidian">
                    </div>

                    <div class="lg:col-span-3">
                        <label class="block text-[10px] font-bold uppercase tracking-wider text-obsidian/65">Check-Out
                            Date</label>
                        <input type="date" wire:model.live="checkOut" min="<?php echo e(now()->addDay()->toDateString()); ?>"
                            class="bh-toolbar-input mt-1.5 w-full px-3.5 py-2.5 text-xs font-semibold text-obsidian">
                    </div>

                    <div class="lg:col-span-2">
                        <label
                            class="block text-[10px] font-bold uppercase tracking-wider text-obsidian/65">Adults</label>
                        <input type="number" min="1" max="20" wire:model.live="adults"
                            class="bh-toolbar-input mt-1.5 w-full px-3.5 py-2.5 text-xs font-bold text-obsidian">
                    </div>

                    <div
                        class="flex items-center justify-between gap-3 rounded-2xl border border-emerald-500/20 bg-emerald-500/[0.06] px-4 py-2.5 lg:col-span-4">
                        <div class="flex items-center gap-3">
                            <span class="bh-mini-icon-disc" style="width: 28px; height: 28px;">
                                <img src="<?php echo e($bhLogoIcon); ?>" alt="BookingHai"
                                    class="h-full w-full object-contain">
                            </span>
                            <div class="text-xs leading-snug text-obsidian/85">
                                Live BookingHai tariffs &amp; SAC 996311 GST for <strong
                                    class="font-bold text-emerald-900"><?php echo e($nights); ?>

                                    <?php echo e($nights === 1 ? 'night' : 'nights'); ?></strong>.
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            
            
            
            <div class="mt-14">
                <div class="mb-7 flex flex-wrap items-end justify-between gap-4">
                    <div>
                        <div class="bh-brand-chip mb-2">
                            <span class="bh-mini-icon-disc">
                                <img src="<?php echo e($bhLogoIcon); ?>" alt="BookingHai"
                                    class="h-full w-full object-contain">
                            </span>
                            <span>BookingHai Direct Room &amp; Pod Ledger</span>
                        </div>
                        <h2 class="font-serif text-3xl font-bold text-obsidian sm:text-4xl">
                            Rooms, Suites &amp; Dormitory Categories
                        </h2>
                    </div>
                    <span
                        class="rounded-full border border-sandstone bg-white px-4 py-1.5 font-mono text-xs font-semibold text-obsidian">
                        <?php echo e(count($categories)); ?> Active <?php echo e(count($categories) === 1 ? 'Category' : 'Categories'); ?>

                    </span>
                </div>

                <div class="grid gap-7 md:grid-cols-2 lg:grid-cols-3" data-js-list data-page-size="6"
                    data-pager-key="microsite-categories">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $entry): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                        <?php
                            $rt = $entry['room_type'];
                            $rt->loadMissing('rooms.beds');
                            $rtGallery = $rt->allGalleryImages();
                            if (empty($rtGallery)) {
                                $rtGallery = [
                                    $rt->isBedInventory()
                                        ? '/images/hospitality/hero-sanctuary.svg'
                                        : '/images/hospitality/mukundapur-suite.svg',
                                ];
                            }
                            $quote = $entry['quote'];
                            $availCnt = (int) ($entry['available_count'] ?? 0);
                        ?>
                        <article x-data="{ activeLens: 0, photos: <?php echo \Illuminate\Support\Js::from(array_slice($rtGallery, 0, 5))->toHtml() ?> }" data-tilt
                            class="glass-card spotlight-card hcn-ultra-card group flex flex-col overflow-hidden rounded-3xl">
                            <div class="relative aspect-[16/10] overflow-hidden bg-obsidian">
                                <img :src="photos[activeLens]" src="<?php echo e($rtGallery[0]); ?>"
                                    alt="<?php echo e($cleanTerm($rt->name)); ?>"
                                    onerror="this.onerror=null;this.src='/images/hospitality/mukundapur-suite.svg';"
                                    class="hcn-img-zoom h-full w-full object-cover">
                                <div
                                    class="absolute inset-0 bg-gradient-to-t from-midnight/90 via-midnight/20 to-transparent">
                                </div>

                                <span
                                    class="absolute left-3.5 top-3.5 rounded-full bg-midnight/85 px-3 py-1 text-[10px] font-bold uppercase tracking-wider text-brass-light backdrop-blur-md">
                                    <?php echo e($rt->isBedInventory() ? 'Per-Bed Capsule Pod' : 'Whole Private Suite'); ?>

                                </span>

                                <span
                                    class="absolute right-3.5 top-3.5 flex h-8 w-8 items-center justify-center rounded-xl bg-white p-1 shadow-md">
                                    <img src="<?php echo e($bhLogoIcon); ?>" alt="BookingHai"
                                        class="h-full w-full object-contain">
                                </span>

                                <div
                                    class="absolute inset-x-3.5 bottom-3 flex items-center justify-between text-white">
                                    <span
                                        class="rounded-full px-2.5 py-0.5 text-[10px] font-bold backdrop-blur-md <?php echo e($availCnt > 0 ? 'bg-aurora-emerald/90 text-white' : 'bg-rose-600/90 text-white'); ?>">
                                        <?php echo e($availCnt > 0 ? $availCnt . ' Open Now' : 'Sold Out'); ?>

                                    </span>
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(count($rtGallery) > 1): ?>
                                        <span
                                            class="rounded-full bg-midnight/80 px-2.5 py-0.5 font-mono text-[10px] font-semibold text-alabaster backdrop-blur-md">
                                            📷 <?php echo e(count($rtGallery)); ?>

                                        </span>
                                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                </div>
                            </div>

                            
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(count($rtGallery) > 1): ?>
                                <div
                                    class="flex items-center gap-1.5 border-b border-sandstone/60 bg-linen/80 px-4 py-2">
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = array_slice($rtGallery, 0, 5); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $rIdx => $rThumb): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                                        <button type="button" @mouseenter="activeLens = <?php echo e($rIdx); ?>"
                                            @click="activeLens = <?php echo e($rIdx); ?>"
                                            :class="activeLens === <?php echo e($rIdx); ?> ?
                                                'ring-2 ring-aurora-indigo opacity-100 scale-105' :
                                                'opacity-65 hover:opacity-100'"
                                            style="width: 42px; height: 28px;"
                                            class="overflow-hidden rounded-lg transition">
                                            <img src="<?php echo e($rThumb); ?>" alt=""
                                                class="h-full w-full object-cover">
                                        </button>
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                    <span
                                        class="ml-auto text-[10px] font-semibold uppercase tracking-wider text-charcoal/55">Gallery</span>
                                </div>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                            <div class="relative z-10 flex flex-1 flex-col p-6">
                                <div class="flex items-center justify-between text-xs">
                                    <span
                                        class="font-mono font-semibold text-obsidian/60"><?php echo e($rt->bed_configuration ?: 'Luxury Configuration'); ?></span>
                                    <span class="font-mono text-[11px] font-bold text-aurora-indigo">Max
                                        <?php echo e($rt->max_occupancy ?? $rt->max_adults); ?> Guests</span>
                                </div>

                                <h3
                                    class="mt-1.5 font-serif text-2xl font-bold text-obsidian transition group-hover:text-aurora-indigo">
                                    <?php echo e($cleanTerm($rt->name)); ?>

                                </h3>
                                <p class="mt-2 flex-1 text-xs leading-relaxed text-obsidian/75">
                                    <?php echo e($cleanTerm($rt->short_description)); ?>

                                </p>

                                
                                <div
                                    class="mt-4 rounded-2xl border border-sandstone/80 bg-linen/85 p-3.5 text-xs tabular-nums">
                                    <div class="flex justify-between text-obsidian/80">
                                        <span><?php echo e($nights); ?> <?php echo e($nights === 1 ? 'night' : 'nights'); ?> base
                                            tariff</span>
                                        <span class="font-semibold">₹<?php echo e(number_format($quote['subtotal'], 0)); ?></span>
                                    </div>
                                    <div class="mt-1 flex justify-between text-obsidian/65">
                                        <span>SAC 996311 GST (<?php echo e($quote['tax_rate_percent']); ?>%)</span>
                                        <span>₹<?php echo e(number_format($quote['tax_amount'], 0)); ?></span>
                                    </div>
                                    <div
                                        class="mt-2 flex items-baseline justify-between border-t border-sandstone pt-2 font-bold text-obsidian">
                                        <span>BookingHai Total</span>
                                        <span
                                            class="font-serif text-xl text-emerald-deep">₹<?php echo e(number_format($quote['total'], 0)); ?></span>
                                    </div>
                                </div>

                                <div class="mt-5 flex gap-2.5">
                                    <a href="<?php echo e(route('rooms.show', ['propertySlug' => $property->slug, 'roomTypeSlug' => $rt->slug])); ?>"
                                        wire:navigate
                                        class="flex-1 rounded-full border border-obsidian/20 bg-white py-2.5 text-center text-xs font-bold text-obsidian transition hover:border-aurora-indigo hover:text-aurora-indigo">
                                        Inspect Room
                                    </a>
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($availCnt > 0): ?>
                                        <a href="<?php echo e(route('book', ['property' => $property->slug, 'room_type' => $rt->slug, 'check_in' => $checkIn, 'check_out' => $checkOut, 'adults' => $adults])); ?>"
                                            wire:navigate
                                            class="btn-aurora bh-btn-shine flex-1 rounded-full py-2.5 text-center text-xs font-bold text-white shadow-md">
                                            Select &rarr;
                                        </a>
                                    <?php else: ?>
                                        <span
                                            class="flex-1 rounded-full bg-stone-warm py-2.5 text-center text-xs font-bold text-obsidian/45">
                                            Sold Out
                                        </span>
                                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                </div>
                            </div>
                        </article>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                </div>
            </div>

            
            
            
            <div class="mt-16 grid gap-10 border-t border-sandstone/80 pt-14 lg:grid-cols-12">

                
                <div class="space-y-8 lg:col-span-7">
                    
                    <div class="glass-card hcn-ultra-card overflow-hidden rounded-3xl">
                        <div class="relative h-36 overflow-hidden bg-obsidian">
                            <img src="<?php echo e($gallery[0] ?? '/images/hospitality/kolkata-heritage-lounge.svg'); ?>"
                                alt="<?php echo e($cleanTerm($property->name)); ?>"
                                class="hcn-kenburns h-full w-full object-cover opacity-80">
                            <div
                                class="absolute inset-0 bg-gradient-to-r from-midnight/95 via-midnight/75 to-midnight/35">
                            </div>
                            <div class="absolute inset-x-6 inset-y-0 flex items-center justify-between">
                                <div>
                                    <p class="text-[10px] font-bold uppercase tracking-[0.22em] text-brass-light">
                                        BookingHai Architectural Dossier</p>
                                    <h2 class="mt-1 font-serif text-3xl font-bold text-white">About This Property</h2>
                                </div>
                                <span class="bh-wordmark-badge hidden sm:inline-flex">
                                    <img src="<?php echo e($bhLogoFull); ?>" alt="BookingHai"
                                        style="height: 20px; width: auto; object-fit: contain;">
                                </span>
                            </div>
                        </div>
                        <div class="relative z-10 p-6 sm:p-8">
                            <p class="text-sm leading-relaxed text-obsidian/80 sm:text-base">
                                <?php echo e($cleanTerm($property->description ?: $property->short_summary)); ?>

                            </p>

                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($property->amenities->isNotEmpty()): ?>
                                <div class="mt-6 border-t border-sandstone/70 pt-5">
                                    <p class="mb-3 text-[10px] font-bold uppercase tracking-widest text-obsidian/55">
                                        Property-Wide Facilities</p>
                                    <div class="flex flex-wrap gap-2">
                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $property->amenities; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $pAm): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                                            <span
                                                class="inline-flex items-center gap-1.5 rounded-full border border-sandstone bg-white px-3.5 py-1.5 text-xs font-semibold text-obsidian">
                                                <span class="text-aurora-emerald">&#10003;</span>
                                                <span><?php echo e($cleanTerm($pAm->name)); ?></span>
                                            </span>
                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                    </div>
                                </div>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </div>
                    </div>

                    
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!empty($property->landmarks_json)): ?>
                        <div>
                            <div class="mb-4">
                                <p class="text-[10px] font-bold uppercase tracking-[0.22em] text-aurora-indigo">
                                    Connectivity &amp; Corridors</p>
                                <h3 class="mt-0.5 font-serif text-2xl font-bold text-obsidian">Nearby Landmarks &amp;
                                    Transit</h3>
                            </div>
                            <div class="grid gap-3.5 sm:grid-cols-2">
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $property->landmarks_json; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $lm): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                                    <div
                                        class="glass-card hcn-ultra-card flex items-center justify-between gap-3 rounded-2xl p-4 text-xs">
                                        <div class="relative z-10 flex items-center gap-3">
                                            <span
                                                class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-aurora-indigo/10 text-sm text-aurora-indigo">📍</span>
                                            <div>
                                                <div class="font-bold text-obsidian">
                                                    <?php echo e($cleanTerm($lm['name'] ?? '')); ?></div>
                                                <div class="mt-0.5 text-[11px] text-obsidian/60">
                                                    <?php echo e($cleanTerm($lm['distance'] ?? '')); ?></div>
                                            </div>
                                        </div>
                                    </div>
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                            </div>
                        </div>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                    
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!empty($property->faqs_json)): ?>
                        <div>
                            <div class="mb-4">
                                <p class="text-[10px] font-bold uppercase tracking-[0.22em] text-aurora-emerald">
                                    Clarity Before Check-In</p>
                                <h3 class="mt-0.5 font-serif text-2xl font-bold text-obsidian">Property FAQs</h3>
                            </div>
                            <div class="space-y-3">
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $property->faqs_json; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $fIdx => $faq): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                                    <div class="glass-card hcn-ultra-card overflow-hidden rounded-2xl">
                                        <button type="button"
                                            @click="openFaq = (openFaq === <?php echo e($fIdx); ?> ? null : <?php echo e($fIdx); ?>)"
                                            class="relative z-10 flex w-full items-center justify-between gap-4 px-5 py-4 text-left">
                                            <span
                                                class="font-serif text-base font-bold text-obsidian"><?php echo e($cleanTerm($faq['q'] ?? '')); ?></span>
                                            <span
                                                class="flex h-7 w-7 shrink-0 items-center justify-center rounded-full border border-sandstone bg-white font-mono text-sm font-bold text-aurora-indigo"
                                                x-text="openFaq === <?php echo e($fIdx); ?> ? '−' : '+'">+</span>
                                        </button>
                                        <div x-show="openFaq === <?php echo e($fIdx); ?>" x-transition
                                            class="relative z-10 border-t border-sandstone/70 bg-white/80 px-5 py-3.5 text-xs leading-relaxed text-obsidian/80">
                                            <?php echo e($cleanTerm($faq['a'] ?? '')); ?>

                                        </div>
                                    </div>
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                            </div>
                        </div>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </div>

                
                <div class="space-y-6 lg:col-span-5">
                    
                    <div class="glass-card hcn-conic-frame hcn-ultra-card rounded-3xl p-6">
                        <div class="relative z-10">
                            <div class="flex items-center justify-between">
                                <h3 class="font-serif text-2xl font-bold text-obsidian">House Rules &amp; Timings</h3>
                                <span class="bh-mini-icon-disc" style="width: 26px; height: 26px;">
                                    <img src="<?php echo e($bhLogoIcon); ?>" alt="BookingHai"
                                        class="h-full w-full object-contain">
                                </span>
                            </div>

                            <dl class="mt-5 space-y-3 text-xs">
                                <div class="flex items-center justify-between border-b border-sandstone/60 pb-2.5">
                                    <dt class="text-obsidian/65">Standard Check-In</dt>
                                    <dd class="rounded-lg bg-linen px-2.5 py-1 font-mono font-bold text-obsidian">
                                        <?php echo e($property->check_in_time); ?></dd>
                                </div>
                                <div class="flex items-center justify-between border-b border-sandstone/60 pb-2.5">
                                    <dt class="text-obsidian/65">Standard Check-Out</dt>
                                    <dd class="rounded-lg bg-linen px-2.5 py-1 font-mono font-bold text-obsidian">
                                        <?php echo e($property->check_out_time); ?></dd>
                                </div>
                                <div class="flex items-center justify-between border-b border-sandstone/60 pb-2.5">
                                    <dt class="text-obsidian/65">24×7 Direct Reception</dt>
                                    <dd class="font-mono font-bold text-aurora-indigo"><?php echo e($property->contact_phone); ?>

                                    </dd>
                                </div>
                                <div class="flex items-center justify-between">
                                    <dt class="text-obsidian/65">GPS Coordinates</dt>
                                    <dd class="font-mono text-[11px] text-obsidian/75"><?php echo e($property->latitude); ?>,
                                        <?php echo e($property->longitude); ?></dd>
                                </div>
                            </dl>

                            <a href="https://www.google.com/maps/search/?api=1&query=<?php echo e($property->latitude); ?>,<?php echo e($property->longitude); ?>"
                                target="_blank" rel="noopener"
                                class="mt-5 flex w-full items-center justify-center gap-2 rounded-full border border-obsidian/20 bg-white py-3 text-center text-xs font-bold uppercase tracking-wider text-obsidian transition hover:border-aurora-indigo hover:text-aurora-indigo">
                                <span>🗺️ Open Directions in Google Maps ↗</span>
                            </a>
                        </div>
                    </div>

                    
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($property->reviews->isNotEmpty()): ?>
                        <div class="glass-card hcn-ultra-card rounded-3xl p-6">
                            <div class="relative z-10">
                                <div class="flex items-center justify-between">
                                    <h3 class="font-serif text-2xl font-bold text-obsidian">Recent Guest Reviews</h3>
                                    <span
                                        class="rounded-full bg-amber-500/15 px-2.5 py-0.5 text-[11px] font-bold text-amber-700">Verified</span>
                                </div>

                                <div class="mt-4 space-y-4">
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $property->reviews->take(3); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $rev): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                                        <div class="border-b border-sandstone/60 pb-4 last:border-none last:pb-0">
                                            <div class="flex items-center justify-between">
                                                <span
                                                    class="text-xs font-bold text-amber-500"><?php echo e(str_repeat('★', (int) $rev->rating)); ?></span>
                                                <img src="<?php echo e($bhLogoIcon); ?>" alt="BookingHai"
                                                    style="width: 16px; height: 16px; object-fit: contain;"
                                                    class="opacity-80">
                                            </div>
                                            <p class="mt-1.5 text-xs leading-relaxed text-obsidian/80">
                                                “<?php echo e($cleanTerm($rev->comment)); ?>”</p>
                                            <div class="mt-2.5 flex items-center gap-2">
                                                <span
                                                    class="flex h-7 w-7 items-center justify-center rounded-full bg-obsidian font-serif text-[11px] font-bold text-brass-light">
                                                    <?php echo e(mb_strtoupper(mb_substr($rev->reviewer_name ?: 'G', 0, 1))); ?>

                                                </span>
                                                <span
                                                    class="text-[11px] font-semibold text-obsidian"><?php echo e($rev->reviewer_name); ?></span>
                                            </div>
                                        </div>
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                </div>
                            </div>
                        </div>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                    
                    <div class="glass-card hcn-ultra-card group overflow-hidden rounded-3xl p-3">
                        <div class="relative h-44 overflow-hidden rounded-2xl bg-obsidian">
                            <img src="/images/hospitality/concierge-welcome.svg"
                                alt="24x7 BookingHai Property Concierge Desk"
                                onerror="this.onerror=null;this.src='/images/hospitality/culinary-thali-art.svg';"
                                class="hcn-kenburns hcn-img-zoom h-full w-full object-cover">
                            <div
                                class="absolute inset-0 bg-gradient-to-t from-midnight/95 via-midnight/35 to-transparent">
                            </div>
                            <span class="bh-wordmark-badge absolute top-3.5 left-3.5">
                                <img src="<?php echo e($bhLogoFull); ?>" alt="BookingHai"
                                    style="height: 18px; width: auto; object-fit: contain;">
                            </span>
                            <div class="absolute inset-x-4 bottom-3.5 text-white">
                                <span class="block text-[10px] font-bold uppercase tracking-wider text-brass-light">
                                    24×7 BookingHai Property Concierge
                                </span>
                                <p class="mt-0.5 text-xs font-semibold text-alabaster/95">
                                    Instant SAC 996311 GST Folios · Hospital &amp; Corporate Desk
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    
    
    
    <div x-show="lightboxOpen" x-transition.opacity x-cloak style="display: none;" @click.self="lightboxOpen = false"
        class="fixed inset-0 z-[9998] flex items-center justify-center bg-midnight/92 p-4 backdrop-blur-xl">
        <div
            class="relative max-h-[90vh] max-w-5xl overflow-hidden rounded-3xl border border-white/20 bg-obsidian shadow-2xl">
            <div
                class="absolute top-4 left-4 z-10 flex items-center gap-2 rounded-full bg-white/95 py-1 pr-3.5 pl-1.5 text-xs font-bold text-obsidian shadow-lg">
                <img src="<?php echo e($bhLogoIcon); ?>" alt="BookingHai"
                    style="width: 20px; height: 20px; object-fit: contain;">
                <span><?php echo e($cleanTerm($property->name)); ?></span>
            </div>
            <button type="button" @click="lightboxOpen = false"
                class="absolute top-4 right-4 z-10 flex h-10 w-10 items-center justify-center rounded-full border border-white/25 bg-midnight/85 text-sm font-bold text-white transition hover:bg-white hover:text-obsidian">
                ✕
            </button>
            <img :src="lightboxSrc" alt="<?php echo e($cleanTerm($property->name)); ?>"
                class="max-h-[85vh] w-auto object-contain">
        </div>
    </div>
</div>
<?php /**PATH C:\abhi_workspace\hcn_new1\hcn\resources\views/livewire/public-site/property-microsite.blade.php ENDPATH**/ ?>