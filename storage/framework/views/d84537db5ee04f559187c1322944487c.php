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

    $propPhotos = $booking->property ? $booking->property->allGalleryImages() : [];
    $heroBannerPhoto = $propPhotos[0] ?? $booking->property?->hero_image ?: '/images/hospitality/hero-sanctuary.svg';
    $propLogo = $booking->property?->displayLogoUrl() ?: $bhLogoIcon;

    $isConfirmed = $booking->status === \App\Enums\BookingStatus::Confirmed;
    $isEnquiry = $booking->status === \App\Enums\BookingStatus::Enquiry;
    $isHold = $booking->status === \App\Enums\BookingStatus::Hold;
?>

<div class="relative overflow-x-clip pt-28 pb-24 sm:pt-32"
     x-data="{
        copiedRef: false,
        razorpayOpening: false,
        razorpayError: null,
        copyBookingRef(ref) {
            if (navigator.clipboard) {
                navigator.clipboard.writeText(ref);
            }
            this.copiedRef = true;
            setTimeout(() => { this.copiedRef = false; }, 2200);
        },
        loadRazorpaySdk() {
            return new Promise((resolve, reject) => {
                if (typeof window.Razorpay !== 'undefined') {
                    resolve(window.Razorpay);
                    return;
                }
                const existing = document.querySelector('script[src*=\'checkout.razorpay.com/v1/checkout.js\']');
                if (existing) {
                    existing.addEventListener('load', () => resolve(window.Razorpay));
                    existing.addEventListener('error', () => reject(new Error('Failed to load Razorpay SDK.')));
                    return;
                }
                const script = document.createElement('script');
                script.src = 'https://checkout.razorpay.com/v1/checkout.js';
                script.async = true;
                script.onload = () => resolve(window.Razorpay);
                script.onerror = () => reject(new Error('Unable to load Razorpay Checkout. Please check internet connection.'));
                document.head.appendChild(script);
            });
        },
        async openRazorpayCheckout(session) {
            if (!session || !session.checkout_sdk_options) return;
            const sdk = session.checkout_sdk_options;
            if (!sdk.key_id || !sdk.order_id) {
                this.razorpayError = sdk.live_api_warning || 'Razorpay Key ID / Order ID is not configured in Admin Payment Gateway Settings.';
                return;
            }
            this.razorpayError = null;
            this.razorpayOpening = true;
            try {
                const RazorpayCtor = await this.loadRazorpaySdk();
                const rzp = new RazorpayCtor({
                    key: sdk.key_id,
                    amount: sdk.amount_paise || Math.round((session.amount || 0) * 100),
                    currency: session.currency || 'INR',
                    name: sdk.name || 'BookingHai Hospitality',
                    description: sdk.description || ('Ref ' + session.transaction_ref),
                    order_id: sdk.order_id,
                    prefill: sdk.prefill || {},
                    notes: {
                        transaction_ref: session.transaction_ref
                    },
                    theme: {
                        color: '#0b101e'
                    },
                    handler: (response) => {
                        this.razorpayOpening = false;
                        $wire.verifyRazorpayPayment(
                            response.razorpay_payment_id || '',
                            response.razorpay_order_id || '',
                            response.razorpay_signature || ''
                        );
                    },
                    modal: {
                        ondismiss: () => {
                            this.razorpayOpening = false;
                        }
                    }
                });
                rzp.on('payment.failed', (resp) => {
                    this.razorpayOpening = false;
                    this.razorpayError = (resp && resp.error && resp.error.description) ? resp.error.description : 'Razorpay payment failed. Please try again.';
                });
                rzp.open();
            } catch (err) {
                this.razorpayOpening = false;
                this.razorpayError = err && err.message ? err.message : 'Unable to launch Razorpay Checkout.';
            }
        }
     }"
     @bh-open-razorpay.window="openRazorpayCheckout($event.detail.session)"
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
        'preloaderSubtitle' => 'Verifying BookingHai Payment & GST Folio',
    ], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

    
    <style>
        @keyframes bhConfKenBurns {
            0% { transform: scale(1) translate3d(0, 0, 0); }
            50% { transform: scale(1.06) translate3d(-1%, -0.8%, 0); }
            100% { transform: scale(1) translate3d(0, 0, 0); }
        }
        @keyframes bhConfSheen {
            0% { transform: translateX(-140%) skewX(-18deg); }
            100% { transform: translateX(240%) skewX(-18deg); }
        }
        @keyframes bhConfGradientShift {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }
        @keyframes bhConfBtnBeam {
            0% { transform: translateX(-160%) skewX(-22deg); }
            45%, 100% { transform: translateX(260%) skewX(-22deg); }
        }

        .hcn-kenburns {
            animation: bhConfKenBurns 22s ease-in-out infinite;
            will-change: transform;
        }

        .bh-text-shimmer {
            background: linear-gradient(110deg, #ff9900 0%, #e2c777 28%, #10b981 58%, #38bdf8 82%, #ff9900 100%);
            background-size: 240% auto;
            -webkit-background-clip: text;
            background-clip: text;
            -webkit-text-fill-color: transparent;
            animation: bhConfGradientShift 6.5s linear infinite;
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
                0 26px 56px -14px rgba(10, 18, 36, 0.20),
                0 0 28px -8px rgba(0, 82, 204, 0.15),
                0 0 18px -10px rgba(255, 153, 0, 0.18);
        }
        .hcn-ultra-card::before {
            content: "";
            position: absolute;
            inset: 0;
            border-radius: inherit;
            background: radial-gradient(
                380px circle at var(--mx, 50%) var(--my, 0%),
                rgba(255, 153, 0, 0.09),
                rgba(0, 82, 204, 0.05) 45%,
                transparent 75%
            );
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
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.20), transparent);
            transform: translateX(-160%) skewX(-18deg);
            pointer-events: none;
            z-index: 2;
        }
        .hcn-ultra-card:hover::after {
            animation: bhConfSheen 1.1s cubic-bezier(0.22, 1, 0.36, 1);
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
            animation: bhConfGradientShift 7s ease infinite;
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
            box-shadow: 0 14px 28px -6px rgba(255, 153, 0, 0.38);
        }
        .bh-btn-shine::after {
            content: "";
            position: absolute;
            inset: 0;
            width: 45%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.45), transparent);
            transform: translateX(-160%) skewX(-22deg);
            animation: bhConfBtnBeam 3.8s cubic-bezier(0.22, 1, 0.36, 1) infinite;
            pointer-events: none;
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

        /* High-Contrast Dark Gateway Controls */
        .hcn-dark-field {
            background-color: #0b1326 !important;
            color: #ffffff !important;
            border: 1px solid rgba(255, 255, 255, 0.24) !important;
            border-radius: 0.85rem;
            color-scheme: dark;
            transition: border-color 0.25s ease, box-shadow 0.25s ease;
        }
        .hcn-dark-field:focus {
            border-color: #ff9900 !important;
            outline: none !important;
            box-shadow: 0 0 0 3px rgba(255, 153, 0, 0.2) !important;
        }
        .hcn-clean-select {
            appearance: none !important;
            -webkit-appearance: none !important;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 24 24' stroke='%23e2c777' stroke-width='2'%3E%3Cpath stroke-linecap='round' stroke-linejoin='round' d='M19 9l-7 7-7-7'/%3E%3C/svg%3E") !important;
            background-repeat: no-repeat !important;
            background-position: right 0.85rem center !important;
            background-size: 0.95rem 0.95rem !important;
            padding-right: 2.35rem !important;
        }
        .hcn-clean-select option {
            background-color: #0b1326 !important;
            color: #ffffff !important;
        }

        @media print {
            header, footer, #bh-loader-system, .bh-no-print {
                display: none !important;
            }
            .glass-card {
                box-shadow: none !important;
                border: 1px solid #cbd5e1 !important;
            }
        }
    </style>

    
    <div class="aurora-orb pointer-events-none absolute top-24 -left-24 h-80 w-80 rounded-full bg-aurora-emerald/15 blur-3xl"></div>
    <div class="aurora-orb-slow pointer-events-none absolute top-64 -right-24 h-96 w-96 rounded-full bg-aurora-indigo/15 blur-3xl"></div>

    <div class="relative mx-auto max-w-5xl px-4 sm:px-6 lg:px-8">

        
        <div class="bh-no-print mb-6 flex flex-wrap items-center justify-between gap-3">
            <nav aria-label="Breadcrumb"
                 class="inline-flex items-center gap-2 rounded-full border border-sandstone/80 bg-white/85 px-4 py-1.5 text-xs text-obsidian/70 shadow-xs backdrop-blur-md">
                <a href="<?php echo e(route('home')); ?>" wire:navigate class="inline-flex items-center gap-1.5 font-semibold text-obsidian transition hover:text-aurora-indigo">
                    <img src="<?php echo e($bhLogoIcon); ?>" alt="BookingHai" style="width: 15px; height: 15px; object-fit: contain;">
                    <span>Home</span>
                </a>
                <span class="text-obsidian/35">/</span>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(auth()->guard()->check()): ?>
                    <a href="<?php echo e(route('guest.portal')); ?>" wire:navigate class="transition hover:text-aurora-indigo">My Stays &amp; Bills</a>
                    <span class="text-obsidian/35">/</span>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                <span class="font-bold text-obsidian"><?php echo e($booking->booking_number); ?></span>
            </nav>

            <div class="flex flex-wrap items-center gap-2">
                <button type="button"
                        @click="window.print()"
                        class="inline-flex items-center gap-1.5 rounded-full border border-sandstone bg-white px-4 py-1.5 text-xs font-bold text-obsidian shadow-2xs transition hover:border-aurora-indigo hover:text-aurora-indigo">
                    <span>🖨️ Print Stay Pass</span>
                </button>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(auth()->guard()->check()): ?>
                    <a href="<?php echo e(route('guest.portal')); ?>"
                       wire:navigate
                       class="inline-flex items-center gap-1.5 rounded-full border border-aurora-indigo/25 bg-aurora-indigo/[0.06] px-4 py-1.5 text-xs font-bold text-aurora-indigo transition hover:bg-aurora-indigo hover:text-white">
                        <span>Guest Portal &rarr;</span>
                    </a>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </div>
        </div>

        
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($flashMessage): ?>
            <div class="mb-6 flex items-center gap-3 rounded-2xl border border-emerald-500/30 bg-emerald-50/95 px-5 py-4 text-sm font-semibold text-emerald-900 shadow-sm">
                <span class="flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-emerald-600 text-xs font-bold text-white">✓</span>
                <span><?php echo e($cleanTerm($flashMessage)); ?></span>
            </div>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

        
        
        
        <div class="glass-card hcn-conic-frame hcn-ultra-card overflow-hidden rounded-3xl shadow-2xl">

            
            <div class="relative h-52 overflow-hidden bg-obsidian sm:h-60">
                <img src="<?php echo e($heroBannerPhoto); ?>"
                     alt="<?php echo e($cleanTerm($booking->property->name)); ?>"
                     onerror="this.onerror=null;this.src='/images/hospitality/hero-sanctuary.svg';"
                     class="hcn-kenburns h-full w-full object-cover opacity-85">
                <div class="absolute inset-0 bg-gradient-to-t from-midnight via-midnight/50 to-midnight/25"></div>

                
                <div class="absolute inset-x-6 top-5 flex flex-wrap items-center justify-between gap-3 sm:inset-x-9">
                    <span class="bh-wordmark-badge">
                        <img src="<?php echo e($bhLogoFull); ?>" alt="BookingHai" style="height: 20px; width: auto; object-fit: contain;">
                    </span>

                    <span class="inline-flex items-center gap-2 rounded-full px-4 py-1.5 text-[11px] font-extrabold uppercase tracking-widest shadow-lg backdrop-blur-md <?php echo e($isConfirmed ? 'bg-emerald-500 text-white' : ($isEnquiry ? 'bg-sky-500 text-white' : 'bg-amber-400 text-midnight')); ?>">
                        <span class="h-2 w-2 rounded-full <?php echo e($isConfirmed ? 'bg-white animate-pulse' : 'bg-current'); ?>"></span>
                        <span>Status: <?php echo e($booking->status->label()); ?></span>
                    </span>
                </div>

                
                <div class="absolute inset-x-6 bottom-5 flex flex-col justify-between gap-4 text-white sm:inset-x-9 sm:flex-row sm:items-end">
                    <div class="flex items-center gap-3.5">
                        <img src="<?php echo e($propLogo); ?>"
                             alt="BookingHai Property"
                             onerror="this.onerror=null;this.src='<?php echo e($bhLogoIcon); ?>';"
                             class="hidden h-14 w-14 shrink-0 rounded-2xl border border-white/35 bg-white p-1.5 object-contain shadow-lg sm:block">
                        <div>
                            <p class="text-[10px] font-bold uppercase tracking-[0.24em] text-brass-light">
                                BookingHai Official Reservation Pass
                            </p>
                            <h1 class="mt-0.5 font-serif text-2xl font-bold text-white sm:text-4xl">
                                <?php echo e($booking->property->name); ?>

                            </h1>
                            <div class="mt-1 flex flex-wrap items-center gap-2 text-xs text-alabaster/85">
                                <span>Reference:</span>
                                <button type="button"
                                        @click="copyBookingRef('<?php echo e($booking->booking_number); ?>')"
                                        title="Copy Booking Reference"
                                        class="inline-flex items-center gap-1.5 rounded-lg border border-white/20 bg-white/10 px-2.5 py-0.5 font-mono font-bold text-brass-light transition hover:bg-white/20">
                                    <span><?php echo e($booking->booking_number); ?></span>
                                    <span class="text-[10px]" x-text="copiedRef ? '✓ Copied' : '📋'">📋</span>
                                </button>
                            </div>
                        </div>
                    </div>

                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($whatsappUrl): ?>
                        <a href="<?php echo e($whatsappUrl); ?>"
                           target="_blank"
                           rel="noopener"
                           class="bh-no-print inline-flex items-center gap-2 self-start rounded-full border border-emerald-400/45 bg-emerald-500/20 px-5 py-2.5 text-xs font-bold uppercase tracking-wider text-emerald-200 backdrop-blur-md transition hover:bg-emerald-500 hover:text-white sm:self-auto">
                            <span>💬 Open WhatsApp Desk ↗</span>
                        </a>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </div>
            </div>

            
            <div class="relative z-10 p-6 sm:p-9">

                
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($isEnquiry): ?>
                    <div class="mb-7 flex items-start gap-3.5 rounded-2xl border border-sky-300/70 bg-sky-50/90 p-5 text-sm text-sky-950">
                        <span class="mt-0.5 flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-sky-600 text-xs font-bold text-white">ℹ</span>
                        <div>
                            <strong class="font-bold">Transparent Enquiry Notice:</strong> Your request has been logged with the BookingHai desk as a <strong>WhatsApp Enquiry</strong>. Rooms or pods are <strong>NOT locked or confirmed yet</strong> — our Kolkata property reception team will verify live inventory and confirm with you shortly.
                        </div>
                    </div>
                <?php elseif($isHold): ?>
                    <div class="mb-7 flex items-start gap-3.5 rounded-2xl border border-amber-300/80 bg-amber-50/95 p-5 text-sm text-amber-950">
                        <span class="mt-0.5 flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-amber-500 font-mono text-xs font-extrabold text-midnight">⏱</span>
                        <div>
                            <strong class="font-bold">Inventory Locked Until <?php echo e($booking->hold_expires_at?->timezone('Asia/Kolkata')->format('H:i IST')); ?>:</strong>
                            Complete your online deposit below via verified BookingHai gateway webhook to convert this 30-minute hold into a confirmed reservation with instant GST invoice.
                        </div>
                    </div>
                <?php elseif($isConfirmed): ?>
                    <div class="mb-7 flex items-center justify-between gap-4 rounded-2xl border border-emerald-500/30 bg-emerald-500/[0.07] px-5 py-4 text-xs sm:text-sm text-emerald-950">
                        <div class="flex items-center gap-3">
                            <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-emerald-600 text-xs font-bold text-white">✓</span>
                            <span><strong>Confirmed on BookingHai Ledger:</strong> Your suite/pod allocation is locked and ready for arrival.</span>
                        </div>
                        <span class="hidden rounded-full bg-emerald-600/15 px-3 py-1 font-mono text-[10px] font-bold uppercase text-emerald-900 sm:inline-block">SAC 996311</span>
                    </div>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                
                <div class="grid gap-6 sm:grid-cols-2 text-sm">

                    
                    <div class="relative overflow-hidden rounded-3xl border border-sandstone/85 bg-linen/75 p-6">
                        <img src="/images/hospitality/mukundapur-suite.svg" alt="" class="pointer-events-none absolute inset-0 h-full w-full object-cover opacity-[0.06]">
                        <div class="relative">
                            <div class="flex items-center justify-between">
                                <h2 class="text-[11px] font-bold uppercase tracking-[0.2em] text-aurora-indigo">Stay Schedule &amp; Units</h2>
                                <span class="rounded-lg bg-white px-2.5 py-0.5 font-mono text-[11px] font-bold text-obsidian shadow-2xs">
                                    <?php echo e($booking->nights); ?> <?php echo e($booking->nights == 1 ? 'Night' : 'Nights'); ?>

                                </span>
                            </div>

                            <p class="mt-3 font-serif text-lg font-bold text-obsidian">
                                <?php echo e($booking->check_in_date->format('D, d M Y')); ?> &rarr; <?php echo e($booking->check_out_date->format('D, d M Y')); ?>

                            </p>
                            <p class="mt-1 text-xs font-medium text-obsidian/70">
                                👥 <?php echo e($booking->adults); ?> Adult(s) <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($booking->children > 0): ?> · <?php echo e($booking->children); ?> Child(ren) <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            </p>

                            <div class="mt-4 space-y-2 border-t border-sandstone/70 pt-3.5 text-xs">
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $booking->items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                                    <div class="flex items-center justify-between gap-2 rounded-xl bg-white/90 px-3 py-2 shadow-2xs">
                                        <span class="font-semibold text-obsidian"><?php echo e($cleanTerm($item->roomType?->name)); ?></span>
                                        <span class="rounded-md bg-emerald-500/12 px-2 py-0.5 font-mono text-[11px] font-bold text-emerald-900">
                                            <?php echo e($cleanTerm($item->assignedLabel())); ?>

                                        </span>
                                    </div>
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                            </div>
                        </div>
                    </div>

                    
                    <div class="relative overflow-hidden rounded-3xl border border-sandstone/85 bg-linen/75 p-6 tabular-nums">
                        <img src="/images/hospitality/concierge-welcome.svg" alt="" class="pointer-events-none absolute inset-0 h-full w-full object-cover opacity-[0.06]">
                        <div class="relative flex h-full flex-col justify-between">
                            <div>
                                <div class="flex items-center justify-between">
                                    <h2 class="text-[11px] font-bold uppercase tracking-[0.2em] text-aurora-emerald">BookingHai Folio Summary</h2>
                                    <span class="bh-mini-icon-disc" style="width: 22px; height: 22px;">
                                        <img src="<?php echo e($bhLogoIcon); ?>" alt="BookingHai" class="h-full w-full object-contain">
                                    </span>
                                </div>

                                <div class="mt-3.5 space-y-2 text-xs">
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($booking->discount_amount > 0): ?>
                                        <div class="flex justify-between font-semibold text-emerald-deep">
                                            <span><?php echo e($cleanTerm($booking->discountSummaryLabel() ?? 'BookingHai Privilege Discount')); ?></span>
                                            <strong>-₹<?php echo e(number_format($booking->discount_amount, 2)); ?></strong>
                                        </div>
                                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                                    <div class="flex justify-between text-obsidian/80">
                                        <span>Total Booking Value (incl. GST)</span>
                                        <strong class="text-obsidian">₹<?php echo e(number_format($booking->total_amount, 2)); ?></strong>
                                    </div>

                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($booking->advance_paid_amount > 0): ?>
                                        <div class="flex justify-between text-emerald-deep">
                                            <span>Advance Paid at Booking</span>
                                            <strong>₹<?php echo e(number_format($booking->advance_paid_amount, 2)); ?></strong>
                                        </div>
                                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                                    <div class="flex justify-between text-emerald-deep">
                                        <span>Total Settled to Date</span>
                                        <strong>₹<?php echo e(number_format($booking->paid_amount, 2)); ?></strong>
                                    </div>
                                </div>
                            </div>

                            <div class="mt-4 flex items-baseline justify-between border-t border-sandstone pt-3 text-sm font-bold text-obsidian">
                                <span>Balance Due</span>
                                <span class="font-serif text-2xl <?php echo e($booking->balance_due > 0.01 ? 'text-amber-burnt' : 'text-emerald-deep'); ?>">
                                    ₹<?php echo e(number_format($booking->balance_due, 2)); ?>

                                </span>
                            </div>
                        </div>
                    </div>
                </div>

                
                
                
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($booking->status !== \App\Enums\BookingStatus::Enquiry && $booking->balance_due > 0.01): ?>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($indianPaymentsActive && !empty($indianMethods['gateways'])): ?>
                        <div class="bh-no-print aurora-hero-mesh hcn-conic-frame mt-8 overflow-hidden rounded-3xl p-6 text-alabaster shadow-2xl sm:p-8">
                            <div class="relative z-10">
                                <div class="flex flex-wrap items-center justify-between gap-3">
                                    <span class="inline-flex items-center gap-2 rounded-full border border-brass-light/35 bg-brass/15 px-3.5 py-1 text-[10px] font-bold uppercase tracking-[0.22em] text-brass-light">
                                        <span>🇮🇳 Indian Payment Gateways &amp; Instant UPI</span>
                                    </span>
                                    <span class="bh-wordmark-badge">
                                        <img src="<?php echo e($bhLogoFull); ?>" alt="BookingHai" style="height: 18px; width: auto; object-fit: contain;">
                                    </span>
                                </div>

                                <h3 class="mt-3 font-serif text-2xl font-bold text-white sm:text-3xl">
                                    Pay Securely via <span class="bh-text-shimmer">UPI, RuPay, Cards or NetBanking</span>
                                </h3>

                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!$activePaymentSession): ?>
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($booking->paid_amount <= 0.01 && $advanceAmount < $fullAmount - 0.01): ?>
                                        <div class="mt-5 grid gap-3 sm:grid-cols-2 text-xs">
                                            <label class="cursor-pointer rounded-2xl border p-4 transition <?php echo e($paymentOption === 'advance' ? 'border-brass-light bg-brass/15 ring-1 ring-brass-light' : 'border-white/15 bg-white/5 hover:border-white/30'); ?>">
                                                <input type="radio" wire:model.live="paymentOption" value="advance" class="sr-only">
                                                <div class="flex items-center justify-between gap-2">
                                                    <span class="text-[10px] font-bold uppercase tracking-wider text-brass-light">Advance Lock Deposit</span>
                                                    <span class="rounded-full bg-white/10 px-2 py-0.5 text-[10px] font-semibold text-alabaster">Partial</span>
                                                </div>
                                                <p class="mt-1 font-mono text-lg font-extrabold text-white">₹<?php echo e(number_format($advanceAmount, 2)); ?></p>
                                                <p class="mt-0.5 text-[11px] text-alabaster/75">Lock room now; remaining ₹<?php echo e(number_format($fullAmount - $advanceAmount, 2)); ?> due at check-in.</p>
                                            </label>

                                            <label class="cursor-pointer rounded-2xl border p-4 transition <?php echo e($paymentOption === 'full' ? 'border-emerald-400 bg-emerald-500/15 ring-1 ring-emerald-400' : 'border-white/15 bg-white/5 hover:border-white/30'); ?>">
                                                <input type="radio" wire:model.live="paymentOption" value="full" class="sr-only">
                                                <div class="flex items-center justify-between gap-2">
                                                    <span class="text-[10px] font-bold uppercase tracking-wider text-emerald-300">Full Stay Payment</span>
                                                    <span class="rounded-full bg-emerald-500/20 px-2 py-0.5 text-[10px] font-semibold text-emerald-200">100% Paid</span>
                                                </div>
                                                <p class="mt-1 font-mono text-lg font-extrabold text-white">₹<?php echo e(number_format($fullAmount, 2)); ?></p>
                                                <p class="mt-0.5 text-[11px] text-alabaster/75">Settle full stay &amp; GST invoice now; zero balance at check-in.</p>
                                            </label>
                                        </div>
                                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                                    <div class="mt-5 grid gap-4 sm:grid-cols-2 text-xs">
                                        <div>
                                            <label class="mb-1.5 block text-[10px] font-bold uppercase tracking-wider text-brass-light">Select Payment Gateway</label>
                                            <select wire:model.live="selectedGatewayCode" class="hcn-dark-field hcn-clean-select w-full px-4 py-3 text-xs font-semibold">
                                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $indianMethods['gateways']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $gw): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                                                    <option value="<?php echo e($gw['gateway_code']); ?>"><?php echo e($gw['display_name']); ?> (<?php echo e(strtoupper($gw['mode'])); ?>)</option>
                                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                            </select>
                                        </div>

                                        <div>
                                            <label class="mb-1.5 block text-[10px] font-bold uppercase tracking-wider text-brass-light">Payment Rail</label>
                                            <select wire:model="selectedPaymentRail" class="hcn-dark-field hcn-clean-select w-full px-4 py-3 text-xs font-semibold">
                                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = ($indianMethods['available_rails'] ?? []); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $rk => $rl): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                                                    <option value="<?php echo e($rk); ?>"><?php echo e($rl); ?></option>
                                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                            </select>
                                        </div>
                                    </div>

                                    <div class="mt-6 flex flex-wrap items-center justify-between gap-4 border-t border-white/10 pt-5">
                                        <button type="button"
                                                wire:click="initiateIndianGatewayPayment"
                                                data-magnetic
                                                class="btn-aurora-gold bh-btn-shine rounded-full px-7 py-3.5 text-xs font-bold uppercase tracking-widest shadow-xl">
                                            Pay ₹<?php echo e(number_format($selectedPayAmount, 2)); ?> via <?php echo e(strtoupper($selectedGatewayCode)); ?> &rarr;
                                        </button>

                                        <button type="button"
                                                wire:click="simulateVerifiedDepositPayment"
                                                class="text-xs font-semibold text-alabaster/80 underline decoration-brass-light/60 underline-offset-4 transition hover:text-brass-light">
                                            Or run quick webhook deposit check
                                        </button>
                                    </div>
                                <?php else: ?>
                                    <div class="mt-5 space-y-4 rounded-2xl border border-white/20 bg-[#070d1b]/90 p-5 text-xs shadow-inner">
                                        <div class="flex flex-wrap items-center justify-between gap-2 border-b border-white/10 pb-3">
                                            <span class="font-mono text-sm font-bold text-brass-light">
                                                Ref: <?php echo e($activePaymentSession['transaction_ref']); ?> · ₹<?php echo e(number_format((float) $activePaymentSession['amount'], 2)); ?>

                                            </span>
                                            <div class="flex items-center gap-2">
                                                <span class="rounded-lg border border-white/15 bg-white/10 px-2.5 py-1 font-mono text-[10px] text-alabaster">
                                                    Order: <?php echo e($activePaymentSession['gateway_order_id']); ?>

                                                </span>
                                                <button type="button" wire:click="cancelPaymentSession"
                                                    class="rounded-lg border border-white/15 px-2.5 py-1 text-[10px] font-semibold text-alabaster/75 transition hover:bg-white/10 hover:text-white">
                                                    Change
                                                </button>
                                            </div>
                                        </div>

                                        <template x-if="razorpayError">
                                            <div class="rounded-xl border border-rose-400/40 bg-rose-500/15 px-3.5 py-2.5 text-xs text-rose-200" x-text="razorpayError"></div>
                                        </template>

                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!empty($activePaymentSession['checkout_sdk_options']['live_api_warning'])): ?>
                                            <div class="rounded-xl border border-amber-400/35 bg-amber-500/15 px-3.5 py-2.5 text-xs text-amber-200">
                                                <strong>Gateway Notice:</strong> <?php echo e($activePaymentSession['checkout_sdk_options']['live_api_warning']); ?>

                                            </div>
                                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(($activePaymentSession['gateway_code'] ?? '') === 'razorpay'): ?>
                                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!empty($activePaymentSession['checkout_sdk_options']['key_id']) && !empty($activePaymentSession['checkout_sdk_options']['order_id'])): ?>
                                                <div class="flex flex-wrap items-center justify-between gap-3 rounded-xl border border-emerald-400/35 bg-emerald-500/10 p-4">
                                                    <div>
                                                        <p class="font-bold text-emerald-200">Razorpay Checkout Ready</p>
                                                        <p class="mt-0.5 text-[11px] text-alabaster/75">If the Razorpay payment window did not open automatically, click the button to launch it.</p>
                                                    </div>
                                                    <button type="button"
                                                        @click="openRazorpayCheckout(<?php echo \Illuminate\Support\Js::from($activePaymentSession)->toHtml() ?>)"
                                                        class="btn-aurora-gold bh-btn-shine rounded-full px-6 py-2.5 text-xs font-bold uppercase tracking-wider shadow-lg">
                                                        <span x-show="!razorpayOpening">Open Razorpay Checkout &rarr;</span>
                                                        <span x-show="razorpayOpening" x-cloak>Opening Razorpay...</span>
                                                    </button>
                                                </div>
                                            <?php else: ?>
                                                <div class="rounded-xl border border-amber-400/35 bg-amber-500/10 px-3.5 py-2.5 text-xs text-amber-200">
                                                    Razorpay Key ID &amp; Key Secret are not configured in <strong>Admin &rarr; Indian Payment Gateways</strong>. Configure your Razorpay keys to launch the live/test Razorpay popup, or use the sandbox verification below.
                                                </div>
                                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!empty($activePaymentSession['upi_intent_uri']) && ($activePaymentSession['gateway_code'] ?? '') !== 'razorpay'): ?>
                                            <div class="flex flex-wrap items-center justify-between gap-3 rounded-xl border border-emerald-400/30 bg-emerald-500/10 p-3.5">
                                                <span class="text-xs text-emerald-200">Tap to launch your UPI app directly:</span>
                                                <a href="<?php echo e($activePaymentSession['upi_intent_uri']); ?>"
                                                   class="rounded-full bg-emerald-500 px-4 py-1.5 font-bold uppercase tracking-wider text-midnight transition hover:bg-emerald-400">
                                                    Open GPay / PhonePe / Paytm ↗
                                                </a>
                                            </div>
                                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(($activePaymentSession['gateway_code'] ?? '') !== 'razorpay' || empty($activePaymentSession['checkout_sdk_options']['order_id'])): ?>
                                            <div class="flex flex-col gap-2.5 sm:flex-row">
                                                <input type="text"
                                                       wire:model="utrInput"
                                                       placeholder="12-digit UPI UTR / Bank Ref (Optional in Sandbox)"
                                                       class="hcn-dark-field flex-1 px-4 py-2.5 font-mono text-xs">
                                                <button type="button"
                                                        wire:click="completeIndianGatewayPayment"
                                                        class="bh-btn-shine rounded-xl bg-emerald-500 px-6 py-2.5 text-xs font-extrabold uppercase tracking-wider text-midnight shadow-lg transition hover:bg-emerald-400">
                                                    Verify &amp; Confirm Payment ✓
                                                </button>
                                            </div>
                                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                    </div>
                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            </div>
                        </div>
                    <?php else: ?>
                        <div class="bh-no-print aurora-hero-mesh hcn-conic-frame mt-8 overflow-hidden rounded-3xl p-6 text-alabaster shadow-2xl sm:p-8">
                            <div class="relative z-10 flex flex-col justify-between gap-5 sm:flex-row sm:items-center">
                                <div class="max-w-xl">
                                    <span class="inline-flex items-center gap-2 rounded-full border border-brass-light/35 bg-brass/15 px-3 py-1 text-[10px] font-bold uppercase tracking-widest text-brass-light">
                                        BookingHai Sandbox Payment Gateway
                                    </span>
                                    <h3 class="mt-2.5 font-serif text-2xl font-bold text-white">Hosted Checkout &amp; Webhook Verification</h3>
                                    <p class="mt-1.5 text-xs leading-relaxed text-alabaster/80">
                                        Clicking below simulates provider-hosted checkout dispatching a real HMAC-SHA256 signed server webhook to capture your advance payment, lock inventory, and generate your GST invoice.
                                    </p>
                                </div>
                                <button type="button"
                                        wire:click="simulateVerifiedDepositPayment"
                                        data-magnetic
                                        class="btn-aurora-gold bh-btn-shine shrink-0 rounded-full px-7 py-3.5 text-xs font-bold uppercase tracking-widest shadow-xl">
                                    Pay Deposit (Verified Webhook) &rarr;
                                </button>
                            </div>
                        </div>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                
                
                
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($booking->invoices->isNotEmpty()): ?>
                    <div class="mt-8 border-t border-sandstone/80 pt-6">
                        <p class="mb-3 text-[10px] font-bold uppercase tracking-[0.22em] text-obsidian/55">
                            Official SAC 996311 GST Tax Invoices
                        </p>
                        <div class="flex flex-wrap gap-3">
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $booking->invoices; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $inv): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                                <a href="<?php echo e(route('documents.invoice', $inv->public_token)); ?>"
                                   target="_blank"
                                   class="inline-flex items-center gap-2 rounded-full border border-sandstone bg-white px-5 py-2.5 text-xs font-bold text-obsidian shadow-2xs transition hover:border-aurora-indigo hover:text-aurora-indigo">
                                    <img src="<?php echo e($bhLogoIcon); ?>" alt="" style="width: 15px; height: 15px; object-fit: contain;">
                                    <span>Printable GST Invoice (<?php echo e($inv->invoice_number); ?>) ↗</span>
                                </a>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                        </div>
                    </div>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                <div class="bh-no-print mt-8 flex flex-wrap items-center justify-between gap-4 rounded-2xl border border-sandstone/80 bg-linen/70 px-5 py-4 text-xs text-obsidian/75">
                    <div class="flex items-center gap-2.5">
                        <span class="bh-mini-icon-disc">
                            <img src="<?php echo e($bhLogoIcon); ?>" alt="BookingHai" class="h-full w-full object-contain">
                        </span>
                        <span>Please carry a valid Government Photo ID for all guests at check-in.</span>
                    </div>
                    <a href="<?php echo e(route('properties.show', $booking->property->slug)); ?>" wire:navigate class="font-bold text-aurora-indigo hover:underline">
                        Property Directions &amp; House Rules &rarr;
                    </a>
                </div>
            </div>
        </div>
    </div>
</div><?php /**PATH C:\abhi_workspace\hcn_new1\hcn\resources\views/livewire/public-site/booking-confirmation.blade.php ENDPATH**/ ?>