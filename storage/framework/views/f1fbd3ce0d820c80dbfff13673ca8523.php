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
        'preloaderSubtitle' => 'Routing Enquiry to BookingHai Duty Desk',
    ], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

    
    <style>
        @keyframes bhContactKenBurns {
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

        @keyframes bhContactSheen {
            0% {
                transform: translateX(-140%) skewX(-18deg);
            }

            100% {
                transform: translateX(240%) skewX(-18deg);
            }
        }

        @keyframes bhContactGradientShift {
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

        @keyframes bhContactBtnBeam {
            0% {
                transform: translateX(-160%) skewX(-22deg);
            }

            45%,
            100% {
                transform: translateX(260%) skewX(-22deg);
            }
        }

        @keyframes bhContactFloat {

            0%,
            100% {
                transform: translateY(0px);
            }

            50% {
                transform: translateY(-6px);
            }
        }

        .hcn-kenburns {
            animation: bhContactKenBurns 22s ease-in-out infinite;
            will-change: transform;
        }

        .hcn-levitate {
            animation: bhContactFloat 5.8s ease-in-out infinite;
        }

        .bh-text-shimmer {
            background: linear-gradient(110deg, #ff9900 0%, #e2c777 28%, #10b981 58%, #38bdf8 82%, #ff9900 100%);
            background-size: 240% auto;
            -webkit-background-clip: text;
            background-clip: text;
            -webkit-text-fill-color: transparent;
            animation: bhContactGradientShift 6.5s linear infinite;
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
            animation: bhContactSheen 1.1s cubic-bezier(0.22, 1, 0.36, 1);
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
            animation: bhContactGradientShift 7s ease infinite;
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
            box-shadow: 0 14px 28px -6px rgba(0, 82, 204, 0.36);
        }

        .bh-btn-shine::after {
            content: "";
            position: absolute;
            inset: 0;
            width: 45%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.44), transparent);
            transform: translateX(-160%) skewX(-22deg);
            animation: bhContactBtnBeam 3.8s cubic-bezier(0.22, 1, 0.36, 1) infinite;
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

        .bh-contact-cover-img {
            position: absolute;
            inset: 0;
            width: 100% !important;
            height: 100% !important;
            object-fit: cover !important;
            display: block;
        }

        /* Crisp Light Form Inputs & Clean Single-Arrow Select */
        .bh-contact-input {
            background-color: #ffffff;
            border: 1px solid rgba(15, 23, 42, 0.14);
            border-radius: 0.9rem;
            color: #0b1220;
            transition: border-color 0.25s ease, box-shadow 0.25s ease;
        }

        .bh-contact-input:focus {
            border-color: #0052cc;
            outline: none;
            box-shadow: 0 0 0 3px rgba(0, 82, 204, 0.14);
        }

        .bh-contact-select {
            appearance: none !important;
            -webkit-appearance: none !important;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 24 24' stroke='%230b1220' stroke-width='2'%3E%3Cpath stroke-linecap='round' stroke-linejoin='round' d='M19 9l-7 7-7-7'/%3E%3C/svg%3E") !important;
            background-repeat: no-repeat !important;
            background-position: right 0.9rem center !important;
            background-size: 0.95rem 0.95rem !important;
            padding-right: 2.4rem !important;
        }

        .bh-contact-select option {
            background-color: #ffffff !important;
            color: #0b1220 !important;
        }
    </style>

    
    
    
    <section class="aurora-hero-mesh relative overflow-hidden text-alabaster"
        style="padding-top: 9.75rem; padding-bottom: 5.25rem;">
        <img src="https://images.unsplash.com/photo-1571679654681-ba01b9e1e117?auto=format&fit=crop&w=1920&q=80"
            srcset="https://images.unsplash.com/photo-1571679654681-ba01b9e1e117?auto=format&fit=crop&w=640&q=75 640w,
                    https://images.unsplash.com/photo-1571679654681-ba01b9e1e117?auto=format&fit=crop&w=1280&q=80 1280w,
                    https://images.unsplash.com/photo-1571679654681-ba01b9e1e117?auto=format&fit=crop&w=1920&q=80 1920w"
            sizes="100vw"
            alt="Kolkata City Skyline"
            onerror="this.onerror=null;this.src='/images/kolkata/victoria-memorial.jpg';"
            class="hcn-kenburns pointer-events-none absolute inset-0 h-full w-full object-cover"
            style="object-position: center; opacity: 0.56;">
        <!-- <div class="pointer-events-none absolute inset-0 bg-gradient-to-b from-midnight/90 via-midnight/85 to-midnight">
        </div> -->
        <div
            class="aurora-orb pointer-events-none absolute -top-16 -left-12 h-72 w-72 rounded-full bg-aurora-emerald/30 blur-3xl">
        </div>
        <div
            class="aurora-orb-slow pointer-events-none absolute -bottom-16 right-0 h-80 w-80 rounded-full bg-brass/25 blur-3xl">
        </div>

        <div class="relative z-10 mx-auto max-w-6xl px-4 sm:px-6 lg:px-8">

            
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
                    <span class="font-bold text-brass-light">Concierge &amp; Group Enquiries</span>
                </nav>

                <div
                    style="display: inline-flex; align-items: center; gap: 0.5rem; padding: 0.35rem 1rem 0.35rem 0.38rem; border-radius: 9999px; background: rgba(255, 255, 255, 0.12); border: 1px solid rgba(255, 255, 255, 0.24); backdrop-filter: blur(14px); font-size: 10px; font-weight: 800; letter-spacing: 0.18em; text-transform: uppercase;">
                    <span class="bh-mini-icon-disc" style="width: 18px; height: 18px;">
                        <img src="<?php echo e($bhLogoIcon); ?>" alt="BookingHai" class="h-full w-full object-contain">
                    </span>
                    <span class="text-brass-light">BookingHai 24×7 Hospitality Desk</span>
                </div>
            </div>

            <div class="grid items-center gap-10 lg:grid-cols-12">
                <div class="lg:col-span-7" style="display: flex; flex-direction: column; gap: 1.25rem;">
                    <h1 class="font-serif text-3xl font-bold leading-tight text-white sm:text-5xl lg:text-6xl"
                        style="margin: 0;">
                        Concierge &amp; <span class="bh-text-shimmer">Group Enquiries</span>
                    </h1>

                    <p class="max-w-xl text-sm leading-relaxed text-alabaster/85 sm:text-base" style="margin: 0;">
                        Reach our Mukundapur, Salt Lake Sector V, or Ballygunge duty managers on
                        <strong>BookingHai</strong> for corporate GST blocks, extended medical family stays, or priority
                        airport transfers.
                    </p>

                    <div class="flex flex-wrap gap-2.5 text-xs" style="padding-top: 0.35rem;">
                        <span
                            class="inline-flex items-center gap-1.5 rounded-full border border-white/15 bg-white/[0.07] px-3.5 py-1.5 text-alabaster/90 backdrop-blur-md">
                            <span class="text-aurora-emerald">&#10003;</span> 15-Min Desk Response
                        </span>
                        <span
                            class="inline-flex items-center gap-1.5 rounded-full border border-white/15 bg-white/[0.07] px-3.5 py-1.5 text-alabaster/90 backdrop-blur-md">
                            <span class="text-aurora-emerald">&#10003;</span> B2B SAC 996311 GST Quotes
                        </span>
                        <span
                            class="inline-flex items-center gap-1.5 rounded-full border border-white/15 bg-white/[0.07] px-3.5 py-1.5 text-alabaster/90 backdrop-blur-md">
                            <span class="text-aurora-emerald">&#10003;</span> Hospital Family Priority
                        </span>
                    </div>
                </div>

                
                <div class="lg:col-span-5">
                    <div
                        class="glass-card-dark hcn-conic-frame hcn-ultra-card hcn-levitate group overflow-hidden rounded-3xl p-3 shadow-2xl">
                        <div class="relative overflow-hidden rounded-2xl bg-obsidian" style="height: 224px;">
                            <img src="/images/hospitality/concierge-welcome.svg"
                                alt="BookingHai 24x7 Concierge Reception"
                                onerror="this.onerror=null;this.src='/images/hospitality/kolkata-heritage-lounge.svg';"
                                class="bh-contact-cover-img hcn-kenburns hcn-img-zoom">
                            <div
                                class="pointer-events-none absolute inset-0 bg-gradient-to-t from-midnight/95 via-midnight/30 to-transparent">
                            </div>

                            <span class="bh-wordmark-badge absolute top-3.5 left-3.5">
                                <img src="<?php echo e($bhLogoFull); ?>" alt="BookingHai"
                                    style="height: 19px; width: auto; object-fit: contain;">
                            </span>

                            <span
                                class="absolute top-3.5 right-3.5 inline-flex items-center gap-1.5 rounded-full border border-emerald-400/35 bg-midnight/85 px-3 py-1 font-mono text-[10px] font-bold text-emerald-300 backdrop-blur-md">
                                <span class="h-2 w-2 animate-ping rounded-full bg-aurora-emerald"></span>
                                24×7 IST
                            </span>

                            <div
                                class="absolute bottom-4 left-4 right-4 flex items-end justify-between text-xs text-white">
                                <div>
                                    <span
                                        class="block text-[10px] font-bold uppercase tracking-wider text-brass-light">Direct
                                        Property Routing</span>
                                    <span class="font-serif text-lg font-bold">Live Kolkata Duty Managers</span>
                                </div>
                                <span
                                    class="rounded-xl border border-white/15 bg-white/10 px-2.5 py-1 font-mono text-[11px] font-semibold text-alabaster backdrop-blur-md">
                                    <?php echo e($properties->count()); ?> Desks
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    
    
    
    <section class="relative" style="padding-top: 4.25rem; padding-bottom: 5.5rem;">
        <div
            class="aurora-orb pointer-events-none absolute top-28 -left-24 h-80 w-80 rounded-full bg-aurora-emerald/10 blur-3xl">
        </div>
        <div
            class="aurora-orb-slow pointer-events-none absolute bottom-16 -right-24 h-80 w-80 rounded-full bg-aurora-indigo/10 blur-3xl">
        </div>

        <div class="relative mx-auto max-w-6xl px-4 sm:px-6 lg:px-8"
            style="display: flex; flex-direction: column; gap: 3rem;">

            
            <div class="grid gap-5 sm:grid-cols-3">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = [['img' => '/images/hospitality/mukundapur-suite.svg', 'tag' => 'Mukundapur Corridor', 'title' => 'Medical & Family Stays', 'preset' => 'Extended Medical Family Stay Enquiry'], ['img' => '/images/hospitality/hero-sanctuary.svg', 'tag' => 'Salt Lake Sector V', 'title' => 'Tech Team & Pod Blocks', 'preset' => 'Corporate / Startup Team Pod Block'], ['img' => '/images/hospitality/kolkata-heritage-lounge.svg', 'tag' => 'Ballygunge & Citywide', 'title' => 'B2B GST Retainers & Events', 'preset' => 'Corporate GST Rate Contract Enquiry']]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $track): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                    <div
                        class="glass-card hcn-ultra-card group flex flex-col justify-between overflow-hidden rounded-3xl">
                        <div class="relative overflow-hidden bg-obsidian" style="height: 136px;">
                            <img src="<?php echo e($track['img']); ?>" alt="<?php echo e($track['title']); ?>"
                                onerror="this.onerror=null;this.src='/images/hospitality/concierge-welcome.svg';"
                                class="bh-contact-cover-img hcn-img-zoom opacity-85">
                            <div
                                class="pointer-events-none absolute inset-0 bg-gradient-to-t from-midnight/90 via-midnight/30 to-transparent">
                            </div>
                            <span
                                class="absolute top-3 left-3 rounded-full bg-midnight/85 px-2.5 py-0.5 text-[9px] font-bold uppercase tracking-widest text-brass-light backdrop-blur-md">
                                <?php echo e($track['tag']); ?>

                            </span>
                            <span
                                class="absolute top-3 right-3 flex h-6 w-6 items-center justify-center rounded-full bg-white p-0.5 shadow-sm">
                                <img src="<?php echo e($bhLogoIcon); ?>" alt="BookingHai" class="h-full w-full object-contain">
                            </span>
                        </div>
                        <div class="relative z-10 flex items-center justify-between gap-2 p-4">
                            <h3 class="font-serif text-base font-bold text-obsidian"><?php echo e($track['title']); ?></h3>
                            <button type="button" wire:click="$set('subject', '<?php echo e($track['preset']); ?>')"
                                class="shrink-0 rounded-full border border-sandstone bg-linen px-3 py-1 text-[10px] font-bold uppercase tracking-wider text-aurora-indigo transition hover:border-aurora-indigo hover:bg-white">
                                Select Topic &darr;
                            </button>
                        </div>
                    </div>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
            </div>

            <div class="grid gap-10 lg:grid-cols-12">

                
                <div class="lg:col-span-5">
                    <div style="margin-bottom: 1.35rem;">
                        <div class="bh-brand-chip" style="margin-bottom: 0.65rem;">
                            <span class="bh-mini-icon-disc">
                                <img src="<?php echo e($bhLogoIcon); ?>" alt="BookingHai"
                                    class="h-full w-full object-contain">
                            </span>
                            <span>BookingHai Verified Locations</span>
                        </div>
                        <h2 class="font-serif text-2xl font-bold text-obsidian sm:text-3xl">Direct Property Desks</h2>
                        <p class="mt-1 text-xs leading-relaxed text-obsidian/65">
                            Instant phone, GPS directions &amp; WhatsApp escalation across all active Kolkata addresses.
                        </p>
                    </div>

                    <div data-js-list data-page-size="4" data-pager-key="contact-props"
                        style="display: flex; flex-direction: column; gap: 1rem;">
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $properties; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $prop): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                            <?php
                                $propThumb =
                                    $prop->allGalleryImages()[0] ?? $prop->hero_image ?:
                                    '/images/hospitality/mukundapur-suite.svg';
                                $propLogo = $prop->displayLogoUrl() ?: $bhLogoIcon;
                                $waUrl = $prop->whatsappClickToChatUrl(
                                    "Hello BookingHai Desk ({$cleanTerm($prop->name)}), I have a stay enquiry.",
                                );
                            ?>
                            <article class="glass-card hcn-ultra-card group overflow-hidden rounded-3xl">
                                <div class="relative overflow-hidden bg-obsidian" style="height: 132px;">
                                    <img src="<?php echo e($propThumb); ?>" alt="<?php echo e($cleanTerm($prop->name)); ?>"
                                        onerror="this.onerror=null;this.src='/images/hospitality/mukundapur-suite.svg';"
                                        class="bh-contact-cover-img hcn-img-zoom">
                                    <div
                                        class="pointer-events-none absolute inset-0 bg-gradient-to-t from-midnight/90 via-midnight/30 to-transparent">
                                    </div>

                                    <span
                                        class="absolute top-3 left-3 rounded-full bg-midnight/85 px-2.5 py-0.5 text-[9px] font-bold uppercase tracking-wider text-brass-light backdrop-blur-md">
                                        <?php echo e($prop->area); ?>

                                    </span>

                                    <img src="<?php echo e($propLogo); ?>" alt="BookingHai"
                                        onerror="this.onerror=null;this.src='<?php echo e($bhLogoIcon); ?>';"
                                        class="absolute top-3 right-3 h-8 w-8 rounded-lg bg-white p-1 object-contain shadow-md">

                                    <div class="absolute bottom-2.5 left-4 right-4 text-white">
                                        <h3 class="font-serif text-lg font-bold leading-snug">
                                            <?php echo e($prop->name); ?></h3>
                                    </div>
                                </div>

                                <div class="relative z-10 p-4 text-xs">
                                    <p class="text-obsidian/70">📍 <?php echo e($prop->address_line_1); ?>, <?php echo e($prop->area); ?>,
                                        <?php echo e($prop->city); ?></p>

                                    <div
                                        class="mt-3.5 flex flex-wrap items-center justify-between gap-2 border-t border-sandstone/70 pt-3">
                                        <a href="tel:<?php echo e(preg_replace('/\s+/', '', (string) $prop->contact_phone)); ?>"
                                            class="inline-flex items-center gap-1.5 rounded-full border border-sandstone bg-linen px-3 py-1.5 font-mono text-[11px] font-bold text-obsidian transition hover:border-aurora-indigo hover:text-aurora-indigo">
                                            <span>📞 <?php echo e($prop->contact_phone); ?></span>
                                        </a>

                                        <div class="flex items-center gap-2">
                                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($waUrl): ?>
                                                <a href="<?php echo e($waUrl); ?>" target="_blank" rel="noopener"
                                                    class="inline-flex items-center gap-1 rounded-full border border-emerald-500/30 bg-emerald-500/10 px-3 py-1.5 text-[11px] font-bold text-emerald-800 transition hover:bg-emerald-deep hover:text-white">
                                                    <span>💬 WhatsApp ↗</span>
                                                </a>
                                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                            <button type="button"
                                                wire:click="$set('propertyId', <?php echo e($prop->id); ?>)"
                                                class="rounded-full border border-aurora-indigo/25 bg-aurora-indigo/[0.06] px-2.5 py-1.5 text-[10px] font-bold text-aurora-indigo transition hover:bg-aurora-indigo hover:text-white"
                                                title="Route form message to this property">
                                                Select
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </article>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                    </div>
                </div>

                
                <div class="lg:col-span-7">
                    <div
                        class="glass-card hcn-conic-frame hcn-ultra-card overflow-hidden rounded-3xl p-7 shadow-2xl sm:p-9 lg:sticky lg:top-28">
                        <div class="relative z-10">
                            <div
                                class="flex flex-wrap items-center justify-between gap-4 border-b border-sandstone/75 pb-5">
                                <div>
                                    <p class="text-[10px] font-bold uppercase tracking-[0.22em] text-aurora-indigo">
                                        Priority Concierge Routing</p>
                                    <h2 class="mt-1 font-serif text-2xl font-bold text-obsidian sm:text-3xl">Send a
                                        Direct Message</h2>
                                </div>
                                <span class="bh-wordmark-badge">
                                    <img src="<?php echo e($bhLogoFull); ?>" alt="BookingHai"
                                        style="height: 20px; width: auto; object-fit: contain;">
                                </span>
                            </div>

                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($submitted): ?>
                                <div
                                    class="mt-5 flex items-start gap-3 rounded-2xl border border-emerald-500/30 bg-emerald-50/95 p-4 text-sm font-semibold text-emerald-900 shadow-2xs">
                                    <span
                                        class="mt-0.5 flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-emerald-600 text-xs font-bold text-white">✓</span>
                                    <div>
                                        <p>Enquiry Recorded &amp; Routed to BookingHai Duty Desk</p>
                                        <p class="mt-0.5 text-xs font-normal text-emerald-800/85">
                                            Our Kolkata concierge team will respond promptly via phone, WhatsApp, or
                                            email.
                                        </p>
                                    </div>
                                </div>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                            <form wire:submit="submitEnquiry" class="mt-6 grid gap-4 sm:grid-cols-2">
                                <div class="sm:col-span-2">
                                    <label
                                        class="block text-[11px] font-bold uppercase tracking-wider text-obsidian/65">
                                        Target Property Desk (Optional)
                                    </label>
                                    <select wire:model="propertyId"
                                        class="bh-contact-input bh-contact-select mt-1.5 w-full px-4 py-3 text-xs font-semibold">
                                        <option value="">BookingHai Central Group Desk (All Kolkata Properties)
                                        </option>
                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $properties; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $prop): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                                            <option value="<?php echo e($prop->id); ?>"><?php echo e($prop->name); ?>

                                                (<?php echo e($prop->area); ?>)</option>
                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                    </select>
                                </div>

                                <div>
                                    <label
                                        class="block text-[11px] font-bold uppercase tracking-wider text-obsidian/65">Your
                                        Full Name *</label>
                                    <input type="text" wire:model="name" placeholder="e.g. Dr. Anirban Sen"
                                        class="bh-contact-input mt-1.5 w-full px-4 py-2.5 text-sm font-medium">
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['name'];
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
                                        class="block text-[11px] font-bold uppercase tracking-wider text-obsidian/65">Phone
                                        / WhatsApp *</label>
                                    <input type="text" wire:model="phone" placeholder="+91 98XXX XXXXX"
                                        class="bh-contact-input mt-1.5 w-full px-4 py-2.5 text-sm font-medium">
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['phone'];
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
                                        Address</label>
                                    <input type="email" wire:model="email" placeholder="name@company.com"
                                        class="bh-contact-input mt-1.5 w-full px-4 py-2.5 text-sm font-medium">
                                </div>

                                <div>
                                    <label
                                        class="block text-[11px] font-bold uppercase tracking-wider text-obsidian/65">Enquiry
                                        Subject *</label>
                                    <input type="text" wire:model="subject"
                                        placeholder="Corporate Block / Medical Stay / GST Quote"
                                        class="bh-contact-input mt-1.5 w-full px-4 py-2.5 text-sm font-medium">
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['subject'];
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

                                <div class="sm:col-span-2">
                                    <label
                                        class="block text-[11px] font-bold uppercase tracking-wider text-obsidian/65">Stay
                                        Requirements &amp; Dates *</label>
                                    <textarea wire:model="message" rows="4"
                                        placeholder="Share expected check-in/out dates, number of guests/rooms, hospital or corporate GSTIN details..."
                                        class="bh-contact-input mt-1.5 w-full px-4 py-3 text-sm leading-relaxed"></textarea>
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['message'];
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

                                <div class="pt-1 sm:col-span-2">
                                    <button type="submit" data-magnetic
                                        class="btn-aurora bh-btn-shine flex w-full items-center justify-center gap-2 rounded-full py-4 text-xs font-bold uppercase tracking-[0.2em] text-white shadow-xl">
                                        <span>Dispatch Enquiry to BookingHai Desk</span>
                                        <span aria-hidden="true">&rarr;</span>
                                    </button>
                                </div>
                            </form>

                            
                            <div
                                class="mt-6 flex flex-wrap items-center justify-between gap-3 rounded-2xl border border-sandstone/80 bg-linen/75 px-4 py-3 text-xs">
                                <span class="text-obsidian/75">Need an immediate 30-minute room or pod lock
                                    instead?</span>
                                <a href="<?php echo e(route('book')); ?>" wire:navigate
                                    class="font-bold text-aurora-indigo hover:underline">
                                    Book Live Inventory &rarr;
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>
<?php /**PATH C:\abhi_workspace\hcn_new1\hcn\resources\views/livewire/public-site/contact-page.blade.php ENDPATH**/ ?>