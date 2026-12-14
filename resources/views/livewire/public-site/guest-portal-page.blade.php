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

    $portalAvatar = $user->resolvedAvatarUrl();

    $portalTabs = [
        'stays' => ['label' => 'My Bookings & Folios', 'icon' => '🏨'],
        'bills' => ['label' => 'Pay Stay Bills Online', 'icon' => '💳'],
        'invoices' => ['label' => 'GST Tax Invoices', 'icon' => '🧾'],
    ];
    if (!empty($diningModuleActive)) {
        $portalTabs['dining'] = ['label' => 'Dining, Pool & Room Service', 'icon' => '🍽️'];
    }
    $portalTabs['profile'] = ['label' => 'Profile, GSTIN & Security', 'icon' => '🛡️'];

    $payableBookings = $bookings
        ->where('balance_due', '>', 0.01)
        ->whereNotIn('status', [\App\Enums\BookingStatus::Cancelled, \App\Enums\BookingStatus::Enquiry]);
@endphp

<div class="relative min-h-screen overflow-x-clip pt-28 pb-24 sm:pt-32"
     x-data
     @mousemove.window="
        const target = $event.target.closest('.hcn-ultra-card');
        if (target) {
            const rect = target.getBoundingClientRect();
            target.style.setProperty('--mx', ($event.clientX - rect.left) + 'px');
            target.style.setProperty('--my', ($event.clientY - rect.top) + 'px');
        }
     ">

    {{-- BookingHai Livewire Tab, Payment & Order Action Loader --}}
    @include('partials.bookinghai-loader', [
        'enableInitialPreloader' => false,
        'preloaderSubtitle' => 'Syncing BookingHai Guest Ledger & Folios',
    ])

    {{-- ULTRA-PREMIUM PORTAL MOTION, CONIC BORDERS & FORM CONTRAST ENGINE --}}
    <style>
        @keyframes bhPortalKenBurns {
            0% { transform: scale(1) translate3d(0, 0, 0); }
            50% { transform: scale(1.06) translate3d(-1%, -0.8%, 0); }
            100% { transform: scale(1) translate3d(0, 0, 0); }
        }
        @keyframes bhPortalSheen {
            0% { transform: translateX(-140%) skewX(-18deg); }
            100% { transform: translateX(240%) skewX(-18deg); }
        }
        @keyframes bhPortalGradientShift {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }
        @keyframes bhPortalBtnBeam {
            0% { transform: translateX(-160%) skewX(-22deg); }
            45%, 100% { transform: translateX(260%) skewX(-22deg); }
        }

        .hcn-kenburns {
            animation: bhPortalKenBurns 22s ease-in-out infinite;
            will-change: transform;
        }

        .bh-text-shimmer {
            background: linear-gradient(110deg, #ff9900 0%, #e2c777 28%, #10b981 58%, #38bdf8 82%, #ff9900 100%);
            background-size: 240% auto;
            -webkit-background-clip: text;
            background-clip: text;
            -webkit-text-fill-color: transparent;
            animation: bhPortalGradientShift 6.5s linear infinite;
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
                0 0 18px -10px rgba(255, 153, 0, 0.16);
        }
        .hcn-ultra-card::before {
            content: "";
            position: absolute;
            inset: 0;
            border-radius: inherit;
            background: radial-gradient(
                360px circle at var(--mx, 50%) var(--my, 0%),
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
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
            transform: translateX(-160%) skewX(-18deg);
            pointer-events: none;
            z-index: 2;
        }
        .hcn-ultra-card:hover::after {
            animation: bhPortalSheen 1.1s cubic-bezier(0.22, 1, 0.36, 1);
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
            animation: bhPortalGradientShift 7s ease infinite;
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
            box-shadow: 0 14px 28px -6px rgba(255, 153, 0, 0.35);
        }
        .bh-btn-shine::after {
            content: "";
            position: absolute;
            inset: 0;
            width: 45%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.44), transparent);
            transform: translateX(-160%) skewX(-22deg);
            animation: bhPortalBtnBeam 3.8s cubic-bezier(0.22, 1, 0.36, 1) infinite;
            pointer-events: none;
        }

        .bh-brand-chip-dark {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.26rem 0.85rem 0.26rem 0.3rem;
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
            width: 1.35rem;
            height: 1.35rem;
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

        /* Crisp Portal Form Controls (Light Cards + Dark Checkout Panel) */
        .bh-portal-input {
            background-color: #ffffff;
            border: 1px solid rgba(15, 23, 42, 0.14);
            border-radius: 0.85rem;
            color: #0b1220;
            transition: border-color 0.25s ease, box-shadow 0.25s ease;
        }
        .bh-portal-input:focus {
            border-color: #0052cc;
            outline: none;
            box-shadow: 0 0 0 3px rgba(0, 82, 204, 0.14);
        }
        .bh-portal-select {
            appearance: none !important;
            -webkit-appearance: none !important;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 24 24' stroke='%230b1220' stroke-width='2'%3E%3Cpath stroke-linecap='round' stroke-linejoin='round' d='M19 9l-7 7-7-7'/%3E%3C/svg%3E") !important;
            background-repeat: no-repeat !important;
            background-position: right 0.75rem center !important;
            background-size: 0.9rem 0.9rem !important;
            padding-right: 2.25rem !important;
        }
        .bh-portal-select option {
            background-color: #ffffff !important;
            color: #0b1220 !important;
        }

        .hcn-dark-field {
            background-color: #0b1326 !important;
            color: #ffffff !important;
            border: 1px solid rgba(255, 255, 255, 0.22) !important;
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
            background-position: right 0.8rem center !important;
            background-size: 0.95rem 0.95rem !important;
            padding-right: 2.3rem !important;
        }
        .hcn-clean-select option {
            background-color: #0b1326 !important;
            color: #ffffff !important;
        }

        /* Explicit Reservation Split Layout */
        .bh-stay-card-grid {
            display: grid;
            grid-template-columns: 1fr;
        }
        @media (min-width: 768px) {
            .bh-stay-card-grid {
                grid-template-columns: 240px minmax(0, 1fr);
            }
        }
    </style>

    {{-- Ambient Decorative Background Orbs --}}
    <div class="aurora-orb pointer-events-none absolute top-24 -left-24 h-80 w-80 rounded-full bg-aurora-emerald/15 blur-3xl"></div>
    <div class="aurora-orb-slow pointer-events-none absolute top-64 -right-24 h-96 w-96 rounded-full bg-aurora-indigo/15 blur-3xl"></div>

    <div class="relative mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">

        {{-- ================================================================= --}}
        {{-- 1. AURORA EXECUTIVE GUEST WELCOME BANNER & LIVE KPI STRIP         --}}
        {{-- ================================================================= --}}
        <div class="aurora-hero-mesh hcn-conic-frame hcn-ultra-card relative overflow-hidden rounded-3xl p-7 text-alabaster shadow-2xl sm:p-10">
            <img src="/images/hospitality/kolkata-heritage-lounge.svg"
                 alt=""
                 class="hcn-kenburns pointer-events-none absolute inset-0 h-full w-full object-cover"
                 style="opacity: 0.15;">
            <div class="pointer-events-none absolute inset-0 bg-gradient-to-r from-midnight via-midnight/90 to-midnight/75"></div>
            <div class="aurora-orb pointer-events-none absolute -top-20 -right-12 h-72 w-72 rounded-full bg-aurora-emerald/30 blur-3xl"></div>

            <div class="relative z-10 flex flex-col justify-between gap-6 lg:flex-row lg:items-center">
                <div class="flex flex-col gap-4 sm:flex-row sm:items-center">
                    <div class="relative shrink-0">
                        @if ($portalAvatar)
                            <img src="{{ $portalAvatar }}"
                                 alt="{{ $user->name }}"
                                 class="h-20 w-20 rounded-2xl object-cover shadow-2xl ring-2 ring-brass-light/65">
                        @else
                            <span class="flex h-20 w-20 items-center justify-center rounded-2xl bg-gradient-to-br from-aurora-emerald via-aurora-indigo to-brass font-serif text-2xl font-bold tracking-wider text-white shadow-2xl ring-2 ring-white/30">
                                {{ $user->initials() }}
                            </span>
                        @endif
                        <span class="absolute -bottom-1.5 -right-1.5 flex h-7 w-7 items-center justify-center rounded-full bg-white p-1 shadow-lg ring-2 ring-midnight">
                            <img src="{{ $bhLogoIcon }}" alt="BookingHai" class="h-full w-full object-contain">
                        </span>
                    </div>

                    <div>
                        <div class="bh-brand-chip-dark">
                            <span class="bh-mini-icon-disc">
                                <img src="{{ $bhLogoIcon }}" alt="BookingHai" class="h-full w-full object-contain">
                            </span>
                            <span class="text-brass-light">BookingHai Verified Guest Property Portal</span>
                        </div>
                        <h1 class="mt-3 font-serif text-3xl font-bold text-white sm:text-4xl">
                            Namaskar, <span class="bh-text-shimmer">{{ $user->name }}</span>
                        </h1>
                        <p class="mt-1 text-xs text-alabaster/80">
                            {{ $user->email }} @if ($user->phone) · {{ $user->phone }} @endif · SAC 996311 Direct Ledger
                        </p>
                    </div>
                </div>

                <div class="flex flex-wrap items-center gap-3">
                    <span class="bh-wordmark-badge hidden xl:inline-flex">
                        <img src="{{ $bhLogoFull }}" alt="BookingHai" style="height: 20px; width: auto; object-fit: contain;">
                    </span>
                    <a href="{{ route('book') }}"
                       wire:navigate
                       data-magnetic
                       class="btn-aurora-gold bh-btn-shine rounded-full px-6 py-3 text-xs font-bold uppercase tracking-widest shadow-xl">
                        + Reserve New Stay
                    </a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit"
                                class="rounded-full border border-white/25 bg-white/10 px-5 py-3 text-xs font-bold uppercase tracking-widest text-alabaster backdrop-blur-md transition hover:border-rose-400/50 hover:bg-rose-500/20">
                            Sign Out
                        </button>
                    </form>
                </div>
            </div>

            {{-- 3 Visual Glass KPI Cards --}}
            <div class="relative z-10 mt-8 grid gap-4 sm:grid-cols-3">
                <div class="glass-card-dark group relative overflow-hidden rounded-2xl p-4">
                    <img src="/images/hospitality/mukundapur-suite.svg" alt="" class="pointer-events-none absolute inset-0 h-full w-full object-cover" style="opacity: 0.14;">
                    <div class="relative flex items-center justify-between">
                        <div>
                            <div class="text-[10px] font-bold uppercase tracking-widest text-alabaster/70">My Reservations</div>
                            <div class="mt-1 font-serif text-3xl font-bold text-white">{{ $bookings->count() }}</div>
                        </div>
                        <span class="rounded-xl border border-white/15 bg-white/10 px-2.5 py-1 text-[10px] font-bold uppercase text-brass-light">Stays</span>
                    </div>
                </div>

                <div class="glass-card-dark group relative overflow-hidden rounded-2xl p-4">
                    <img src="/images/hospitality/concierge-welcome.svg" alt="" class="pointer-events-none absolute inset-0 h-full w-full object-cover" style="opacity: 0.14;">
                    <div class="relative flex items-center justify-between">
                        <div>
                            <div class="text-[10px] font-bold uppercase tracking-widest text-alabaster/70">Settled Amount</div>
                            <div class="mt-1 font-mono text-2xl font-bold text-emerald-300">₹{{ number_format($totalPaid, 2) }}</div>
                        </div>
                        <span class="rounded-xl border border-emerald-400/30 bg-emerald-500/15 px-2.5 py-1 text-[10px] font-bold uppercase text-emerald-300">Verified</span>
                    </div>
                </div>

                <div class="glass-card-dark group relative overflow-hidden rounded-2xl p-4">
                    <img src="/images/hospitality/rooftop-infinity-pool.svg" alt="" class="pointer-events-none absolute inset-0 h-full w-full object-cover" style="opacity: 0.14;">
                    <div class="relative flex items-center justify-between">
                        <div>
                            <div class="text-[10px] font-bold uppercase tracking-widest text-alabaster/70">Pending Bill Balance</div>
                            <div class="mt-1 font-mono text-2xl font-bold {{ $totalDue > 0 ? 'text-brass-light' : 'text-emerald-300' }}">
                                ₹{{ number_format($totalDue, 2) }}
                            </div>
                        </div>
                        @if ($totalDue > 0.01)
                            <button type="button"
                                    wire:click="$set('activeTab', 'bills')"
                                    class="rounded-xl bg-brass px-3 py-1 text-[10px] font-extrabold uppercase tracking-wider text-midnight transition hover:scale-105">
                                Pay Now
                            </button>
                        @else
                            <span class="rounded-xl border border-emerald-400/30 bg-emerald-500/15 px-2.5 py-1 text-[10px] font-bold uppercase text-emerald-300">Clear</span>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        {{-- Flash & Error Alerts --}}
        @if ($flashMessage)
            <div class="mt-6 flex items-center gap-3 rounded-2xl border border-emerald-500/30 bg-emerald-50/95 px-5 py-4 text-sm font-semibold text-emerald-900 shadow-sm">
                <span class="flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-emerald-600 text-xs text-white">✓</span>
                <span>{{ $cleanTerm($flashMessage) }}</span>
            </div>
        @endif
        @if ($errorMessage)
            <div class="mt-6 flex items-center gap-3 rounded-2xl border border-rose-500/30 bg-rose-50/95 px-5 py-4 text-sm font-semibold text-rose-800 shadow-sm">
                <span class="flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-rose-600 text-xs text-white">!</span>
                <span>{{ $cleanTerm($errorMessage) }}</span>
            </div>
        @endif

        {{-- ================================================================= --}}
        {{-- 2. PORTAL NAVIGATION PILLS                                        --}}
        {{-- ================================================================= --}}
        <div class="hcn-inner-scroll mt-8 flex flex-wrap gap-2.5">
            @foreach ($portalTabs as $tabKey => $tabMeta)
                <button
                    type="button"
                    wire:click="$set('activeTab', '{{ $tabKey }}')"
                    class="inline-flex items-center gap-2 rounded-full px-5 py-2.5 text-xs font-bold uppercase tracking-wider transition duration-300 {{ $activeTab === $tabKey ? 'btn-aurora bh-btn-shine text-white shadow-lg scale-[1.02]' : 'glass-card border border-sandstone text-obsidian/80 hover:border-aurora-indigo hover:text-aurora-indigo' }}"
                >
                    <span>{{ $tabMeta['icon'] }}</span>
                    <span>{{ $tabMeta['label'] }}</span>
                    @if ($tabKey === 'bills' && $payableBookings->count() > 0)
                        <span class="rounded-full bg-amber-400 px-2 py-0.5 font-mono text-[10px] font-extrabold text-midnight">
                            {{ $payableBookings->count() }}
                        </span>
                    @endif
                </button>
            @endforeach
        </div>

        {{-- ================================================================= --}}
        {{-- TAB 1: MY BOOKINGS & FOLIOS                                       --}}
        {{-- ================================================================= --}}
        @if ($activeTab === 'stays')
            <div class="mt-7 space-y-6">
                @forelse ($bookings as $bIdx => $booking)
                    @php
                        $stayPhoto = $booking->property?->hero_image
                            ?? ($booking->property?->gallery_json[0] ?? null)
                            ?? ['/images/hospitality/mukundapur-suite.svg', '/images/hospitality/hero-sanctuary.svg', '/images/hospitality/kolkata-heritage-lounge.svg'][$bIdx % 3];
                    @endphp
                    <article class="glass-card hcn-ultra-card group overflow-hidden rounded-3xl shadow-sm">
                        <div class="bh-stay-card-grid">
                            {{-- Left Property Photo Banner --}}
                            <div class="relative h-48 overflow-hidden bg-obsidian md:h-full md:min-h-[210px]">
                                <img src="{{ $stayPhoto }}"
                                     alt="{{ $cleanTerm($booking->property?->name ?? 'BookingHai Property') }}"
                                     onerror="this.onerror=null;this.src='/images/hospitality/mukundapur-suite.svg';"
                                     class="hcn-img-zoom h-full w-full object-cover">
                                <div class="absolute inset-0 bg-gradient-to-t from-midnight/90 via-midnight/25 to-transparent"></div>

                                <span class="absolute top-3.5 left-3.5 rounded-full bg-midnight/85 px-3 py-1 font-mono text-[11px] font-bold text-brass-light backdrop-blur-md">
                                    {{ $booking->booking_number }}
                                </span>

                                <span class="absolute top-3.5 right-3.5 flex h-8 w-8 items-center justify-center rounded-xl bg-white p-1 shadow-md">
                                    <img src="{{ $bhLogoIcon }}" alt="BookingHai" class="h-full w-full object-contain">
                                </span>

                                <div class="absolute inset-x-3.5 bottom-3 flex items-center justify-between text-white">
                                    <span class="rounded-full bg-aurora-emerald/90 px-2.5 py-0.5 text-[10px] font-bold uppercase tracking-wider text-white">
                                        {{ $booking->status->label() }}
                                    </span>
                                    <span class="font-mono text-[11px] font-semibold text-alabaster/90">{{ $booking->nights }} {{ $booking->nights == 1 ? 'Night' : 'Nights' }}</span>
                                </div>
                            </div>

                            {{-- Right Stay Details, Ledger & Actions --}}
                            <div class="relative z-10 flex flex-col justify-between p-6 sm:p-7">
                                <div class="flex flex-col justify-between gap-4 border-b border-sandstone/70 pb-5 lg:flex-row lg:items-start">
                                    <div>
                                        <p class="text-[10px] font-bold uppercase tracking-[0.2em] text-aurora-indigo">
                                            BookingHai Verified Reservation
                                        </p>
                                        <h3 class="mt-1 font-serif text-2xl font-bold text-obsidian">
                                            {{ $cleanTerm($booking->property?->name) }}
                                        </h3>
                                        <p class="mt-1 text-xs leading-relaxed text-obsidian/70">
                                            📅 <strong>{{ $booking->check_in_date->format('d M Y') }}</strong> &rarr; <strong>{{ $booking->check_out_date->format('d M Y') }}</strong> ·
                                            {{ $cleanTerm($booking->items->map(fn ($i) => ($i->roomType?->name ?? 'Room').($i->room ? ' · Room '.$i->room->room_number : '').($i->bed ? ' · Pod '.$i->bed->bed_code : ''))->implode(', ')) }}
                                        </p>
                                    </div>

                                    <div class="flex flex-wrap items-center gap-2.5">
                                        <div class="rounded-2xl border border-sandstone bg-linen/85 px-4 py-2 text-right">
                                            <div class="text-[10px] font-bold uppercase tracking-widest text-obsidian/55">Balance Due</div>
                                            <div class="font-mono text-lg font-bold {{ $booking->balance_due > 0.01 ? 'text-amber-burnt' : 'text-emerald-deep' }}">
                                                ₹{{ number_format((float) $booking->balance_due, 2) }}
                                            </div>
                                        </div>

                                        @if ($booking->balance_due > 0.01 && !in_array($booking->status, [\App\Enums\BookingStatus::Cancelled, \App\Enums\BookingStatus::Enquiry], true))
                                            <button type="button"
                                                    wire:click="selectForPayment({{ $booking->id }})"
                                                    class="btn-aurora bh-btn-shine rounded-full px-5 py-2.5 text-xs font-bold uppercase tracking-wider text-white shadow-md">
                                                Pay Bill &rarr;
                                            </button>
                                        @endif

                                        @if ($booking->invoices->isNotEmpty())
                                            <a href="{{ route('documents.invoice', $booking->invoices->last()->public_token) }}"
                                               target="_blank"
                                               class="rounded-full border border-sandstone bg-white px-4 py-2.5 text-xs font-bold text-obsidian transition hover:border-aurora-indigo hover:text-aurora-indigo">
                                                🧾 GST Invoice ↗
                                            </a>
                                        @endif
                                    </div>
                                </div>

                                <div class="mt-4 flex flex-wrap items-center justify-between gap-3 text-xs text-obsidian/75">
                                    <div class="rounded-xl bg-linen/70 px-3 py-1.5">
                                        Total Folio: <strong class="font-mono text-obsidian">₹{{ number_format((float) $booking->total_amount, 2) }}</strong> ·
                                        Settled: <strong class="font-mono text-emerald-deep">₹{{ number_format((float) $booking->paid_amount, 2) }}</strong>
                                    </div>

                                    <div class="flex flex-wrap items-center gap-2.5">
                                        <a href="{{ route('booking.confirmation', $booking->public_token) }}"
                                           wire:navigate
                                           class="font-bold text-aurora-indigo hover:underline">
                                            Full Folio &amp; Pass &rarr;
                                        </a>

                                        @if (!empty($diningModuleActive) && in_array($booking->status->value, ['checked_in', 'confirmed'], true))
                                            <button type="button"
                                                    wire:click="openDiningForStay({{ $booking->id }}, 'room')"
                                                    class="rounded-full border border-emerald-500/30 bg-emerald-500/10 px-3 py-1 text-[11px] font-bold text-emerald-800 transition hover:bg-emerald-500/20">
                                                🍽️ Room / Pod Food
                                            </button>
                                            <button type="button"
                                                    wire:click="openDiningForStay({{ $booking->id }}, 'swimming_pool')"
                                                    class="rounded-full border border-indigo-500/30 bg-indigo-500/10 px-3 py-1 text-[11px] font-bold text-indigo-800 transition hover:bg-indigo-500/20">
                                                🏊 Poolside / Swim
                                            </button>
                                        @endif

                                        <button type="button"
                                                wire:click="$set('reviewBookingId', {{ $reviewBookingId === $booking->id ? 'null' : $booking->id }})"
                                                class="rounded-full border border-brass/40 bg-brass/10 px-3 py-1 text-[11px] font-bold text-amber-burnt transition hover:bg-brass/20">
                                            ★ Rate Stay
                                        </button>

                                        @if (in_array($booking->status, [\App\Enums\BookingStatus::Hold, \App\Enums\BookingStatus::Confirmed, \App\Enums\BookingStatus::Enquiry], true))
                                            <button type="button"
                                                    wire:click="cancelGuestBooking({{ $booking->id }})"
                                                    wire:confirm="Cancel booking {{ $booking->booking_number }}?"
                                                    class="font-bold text-rose-600 hover:underline">
                                                Cancel
                                            </button>
                                        @endif
                                    </div>
                                </div>

                                {{-- Inline Verified Review Composer --}}
                                @if ($reviewBookingId === $booking->id)
                                    <form wire:submit="submitReview" class="mt-5 space-y-3 rounded-2xl border border-sandstone bg-linen/80 p-4">
                                        <div class="flex flex-wrap items-center justify-between gap-2">
                                            <span class="text-xs font-bold uppercase tracking-wider text-obsidian">
                                                Write Verified BookingHai Review for {{ $cleanTerm($booking->property?->name) }}
                                            </span>
                                            <select wire:model="reviewRating" class="bh-portal-input bh-portal-select px-3 py-1.5 text-xs font-bold">
                                                @for ($s = 5; $s >= 1; $s--)
                                                    <option value="{{ $s }}">{{ $s }} ★ Rating</option>
                                                @endfor
                                            </select>
                                        </div>
                                        <input type="text"
                                               wire:model="reviewTitle"
                                               placeholder="Headline (e.g. Spotless suite near Medica corridor)"
                                               required
                                               class="bh-portal-input w-full px-3.5 py-2 text-xs">
                                        <textarea wire:model="reviewComment"
                                                  rows="2"
                                                  placeholder="Share your stay, hygiene, Wi-Fi or kitchen experience..."
                                                  required
                                                  class="bh-portal-input w-full px-3.5 py-2 text-xs"></textarea>
                                        <div class="flex justify-end gap-2">
                                            <button type="button" wire:click="$set('reviewBookingId', null)" class="rounded-full border border-sandstone bg-white px-4 py-2 text-xs font-semibold text-obsidian">
                                                Close
                                            </button>
                                            <button type="submit" class="btn-aurora bh-btn-shine rounded-full px-5 py-2 text-xs font-bold uppercase tracking-wider text-white">
                                                Publish Verified Review
                                            </button>
                                        </div>
                                    </form>
                                @endif
                            </div>
                        </div>
                    </article>
                @empty
                    <div class="glass-card hcn-conic-frame hcn-ultra-card rounded-3xl p-12 text-center">
                        <div class="relative z-10 mx-auto max-w-md">
                            <div class="mx-auto mb-4 flex h-16 w-16 items-center justify-center rounded-2xl border border-sandstone bg-white p-3 shadow-lg">
                                <img src="{{ $bhLogoIcon }}" alt="BookingHai" class="h-full w-full object-contain">
                            </div>
                            <h3 class="font-serif text-2xl font-bold text-obsidian">No Stays Linked to Your Account Yet</h3>
                            <p class="mt-2 text-xs leading-relaxed text-obsidian/70 sm:text-sm">
                                Reserve a Mukundapur Suite, Salt Lake Capsule Pod, or Ballygunge Heritage room on BookingHai to manage your folios and GST invoices here.
                            </p>
                            <a href="{{ route('book') }}"
                               wire:navigate
                               class="btn-aurora bh-btn-shine mt-6 inline-flex rounded-full px-7 py-3 text-xs font-bold uppercase tracking-widest text-white shadow-lg">
                                Explore Live Availability &rarr;
                            </a>
                        </div>
                    </div>
                @endforelse
            </div>
        @endif

        {{-- ================================================================= --}}
        {{-- TAB 2: PAY STAY BILLS ONLINE                                      --}}
        {{-- ================================================================= --}}
        @if ($activeTab === 'bills')
            <div class="mt-7 grid gap-7 lg:grid-cols-12">
                <div class="space-y-4 lg:col-span-7">
                    @forelse ($payableBookings as $payable)
                        <div class="glass-card hcn-ultra-card rounded-3xl p-6 {{ $selectedBookingId === $payable->id ? 'ring-2 ring-aurora-indigo' : '' }}">
                            <div class="relative z-10 flex flex-wrap items-center justify-between gap-4">
                                <div class="flex items-center gap-3.5">
                                    <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl border border-sandstone bg-white p-2 shadow-xs">
                                        <img src="{{ $bhLogoIcon }}" alt="BookingHai" class="h-full w-full object-contain">
                                    </span>
                                    <div>
                                        <div class="font-mono text-xs font-bold text-aurora-indigo">{{ $payable->booking_number }}</div>
                                        <div class="font-serif text-xl font-bold text-obsidian">{{ $cleanTerm($payable->property?->name) }}</div>
                                        <div class="text-xs text-obsidian/65">{{ $payable->check_in_date->format('d M') }} – {{ $payable->check_out_date->format('d M Y') }}</div>
                                    </div>
                                </div>

                                <div class="text-right">
                                    <div class="text-[10px] font-bold uppercase tracking-widest text-obsidian/55">Balance Due</div>
                                    <div class="font-mono text-xl font-bold text-amber-burnt">₹{{ number_format((float) $payable->balance_due, 2) }}</div>
                                    <button type="button"
                                            wire:click="selectForPayment({{ $payable->id }})"
                                            class="mt-2 rounded-full px-4 py-1.5 text-xs font-bold transition {{ $selectedBookingId === $payable->id ? 'btn-aurora text-white shadow-sm' : 'border border-aurora-indigo/40 bg-indigo-50 text-aurora-indigo hover:bg-aurora-indigo hover:text-white' }}">
                                        {{ $selectedBookingId === $payable->id ? '✓ Selected for Checkout' : 'Select to Pay' }}
                                    </button>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="glass-card hcn-ultra-card rounded-3xl p-10 text-center">
                            <div class="relative z-10 mx-auto max-w-md">
                                <span class="mx-auto mb-3 flex h-12 w-12 items-center justify-center rounded-full bg-emerald-500/15 text-lg font-bold text-emerald-700">✓</span>
                                <h3 class="font-serif text-2xl font-bold text-obsidian">All Folios Settled</h3>
                                <p class="mt-1.5 text-xs text-obsidian/70 sm:text-sm">
                                    All active BookingHai reservations are settled cleanly with zero pending balance due.
                                </p>
                            </div>
                        </div>
                    @endforelse
                </div>

                <div class="lg:col-span-5">
                    @php
                        $checkoutBooking = $selectedBookingId
                            ? $bookings->firstWhere('id', $selectedBookingId)
                            : $payableBookings->first();
                    @endphp
                    @if ($checkoutBooking)
                        <div class="aurora-hero-mesh hcn-conic-frame hcn-ultra-card sticky top-28 overflow-hidden rounded-3xl p-7 text-alabaster shadow-2xl">
                            <div class="relative z-10">
                                <div class="flex items-center justify-between">
                                    <span class="text-[10px] font-bold uppercase tracking-[0.22em] text-brass-light">BookingHai Instant Checkout</span>
                                    <span class="bh-wordmark-badge">
                                        <img src="{{ $bhLogoFull }}" alt="BookingHai" style="height: 18px; width: auto; object-fit: contain;">
                                    </span>
                                </div>

                                <h3 class="mt-3 font-serif text-2xl font-bold text-white">Settle {{ $checkoutBooking->booking_number }}</h3>
                                <p class="mt-1 text-xs leading-relaxed text-alabaster/80">
                                    Verified gateway settlement automatically confirms Holds, generates your SAC 996311 GST Tax Invoice, and emails your receipt.
                                </p>

                                <div class="mt-5 space-y-3.5 text-xs">
                                    <div>
                                        <label class="block text-[10px] font-bold uppercase tracking-wider text-brass-light">Payment Scope</label>
                                        <select wire:model.live="paymentScope" class="hcn-dark-field hcn-clean-select mt-1.5 w-full px-4 py-2.5 text-xs font-semibold">
                                            <option value="full_balance">Pay Full Balance Due (₹{{ number_format((float) $checkoutBooking->balance_due, 2) }})</option>
                                            <option value="deposit">Pay Advance Deposit</option>
                                            <option value="custom">Custom Partial Amount</option>
                                        </select>
                                    </div>

                                    @if ($paymentScope === 'custom')
                                        <div>
                                            <label class="block text-[10px] font-bold uppercase tracking-wider text-brass-light">Custom Amount (INR)</label>
                                            <input type="number"
                                                   step="0.01"
                                                   wire:model="customAmount"
                                                   placeholder="Enter amount in ₹"
                                                   class="hcn-dark-field mt-1.5 w-full px-4 py-2.5 text-xs font-bold">
                                        </div>
                                    @endif

                                    <div>
                                        <label class="block text-[10px] font-bold uppercase tracking-wider text-brass-light">Payment Mode</label>
                                        <select wire:model="paymentMethod" class="hcn-dark-field hcn-clean-select mt-1.5 w-full px-4 py-2.5 text-xs font-semibold">
                                            <option value="upi">UPI (GPay / PhonePe / Paytm)</option>
                                            <option value="card">Credit / Debit Card</option>
                                            <option value="netbanking">NetBanking</option>
                                            <option value="payment_gateway">Hosted Gateway Checkout</option>
                                        </select>
                                    </div>

                                    <button type="button"
                                            wire:click="payBookingBill({{ $checkoutBooking->id }})"
                                            class="btn-aurora-gold bh-btn-shine mt-4 w-full rounded-full px-6 py-3.5 text-xs font-bold uppercase tracking-widest shadow-xl">
                                        Complete Payment &amp; Issue GST Invoice &rarr;
                                    </button>
                                </div>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        @endif

        {{-- ================================================================= --}}
        {{-- TAB 3: GST TAX INVOICES                                           --}}
        {{-- ================================================================= --}}
        @if ($activeTab === 'invoices')
            <div class="mt-7 space-y-4">
                @forelse ($invoices as $inv)
                    <div class="glass-card hcn-ultra-card flex flex-col justify-between gap-4 rounded-3xl p-6 sm:flex-row sm:items-center">
                        <div class="relative z-10 flex items-start gap-4">
                            <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl border border-sandstone bg-white p-2 shadow-xs">
                                <img src="{{ $bhLogoIcon }}" alt="BookingHai" class="h-full w-full object-contain">
                            </span>
                            <div>
                                <div class="flex flex-wrap items-center gap-2">
                                    <span class="font-mono text-sm font-bold text-aurora-indigo">{{ $inv->invoice_number }}</span>
                                    <span class="rounded-md bg-linen px-2 py-0.5 font-mono text-[10px] font-bold text-obsidian/70">SAC 996311</span>
                                </div>
                                <div class="mt-1 text-xs font-medium text-obsidian/80">
                                    Issued {{ $inv->issue_date?->format('d M Y') }} · {{ $inv->billing_name }}
                                    @if ($inv->billing_gstin)
                                        <span class="font-mono text-aurora-indigo">({{ $inv->billing_gstin }})</span>
                                    @endif
                                </div>
                                <div class="mt-1 text-xs text-obsidian/60">
                                    Taxable: <strong>₹{{ number_format((float) $inv->taxable_amount, 2) }}</strong> ·
                                    Total GST: <strong>₹{{ number_format((float) ($inv->cgst_amount + $inv->sgst_amount + $inv->igst_amount), 2) }}</strong>
                                </div>
                            </div>
                        </div>

                        <div class="relative z-10 flex items-center justify-between gap-4 sm:justify-end">
                            <div class="text-right">
                                <div class="font-mono text-lg font-bold text-obsidian">₹{{ number_format((float) $inv->total_amount, 2) }}</div>
                                <div class="text-[10px] font-bold uppercase tracking-wider {{ $inv->due_amount <= 0.01 ? 'text-emerald-deep' : 'text-amber-burnt' }}">
                                    {{ strtoupper(str_replace('_', ' ', (string) $inv->status)) }}
                                </div>
                            </div>
                            <a href="{{ route('documents.invoice', $inv->public_token) }}"
                               target="_blank"
                               class="btn-aurora bh-btn-shine rounded-full px-5 py-2.5 text-xs font-bold uppercase tracking-wider text-white shadow-md">
                                View / Print PDF ↗
                            </a>
                        </div>
                    </div>
                @empty
                    <div class="glass-card hcn-ultra-card rounded-3xl p-10 text-center text-sm text-obsidian/70">
                        SAC 996311 GST Tax Invoices are generated automatically whenever you pay a booking deposit or settle a stay folio on BookingHai.
                    </div>
                @endforelse
            </div>
        @endif

        {{-- ================================================================= --}}
        {{-- TAB 4: PROFILE, AVATAR, CORPORATE GSTIN & SECURITY                --}}
        {{-- ================================================================= --}}
        @if ($activeTab === 'profile')
            <div class="mt-7 grid gap-7 lg:grid-cols-12">
                <form wire:submit="updateProfile" class="glass-card hcn-ultra-card space-y-4 rounded-3xl p-7 lg:col-span-7">
                    <div class="relative z-10 space-y-4">
                        <div class="flex items-center justify-between border-b border-sandstone/70 pb-4">
                            <div>
                                <p class="text-[10px] font-bold uppercase tracking-widest text-aurora-indigo">BookingHai Verified Identity</p>
                                <h3 class="font-serif text-2xl font-bold text-obsidian">Guest Profile, Avatar &amp; Corporate GSTIN</h3>
                            </div>
                            <span class="bh-mini-icon-disc" style="width: 28px; height: 28px;">
                                <img src="{{ $bhLogoIcon }}" alt="BookingHai" class="h-full w-full object-contain">
                            </span>
                        </div>

                        <div class="flex flex-col gap-4 rounded-2xl border border-sandstone bg-linen/75 p-4 sm:flex-row sm:items-center">
                            <div class="shrink-0">
                                @if ($profilePhotoUpload)
                                    <img src="{{ $profilePhotoUpload->temporaryUrl() }}" alt="Preview" class="h-16 w-16 rounded-2xl object-cover shadow-sm ring-2 ring-emerald-deep/40">
                                @elseif ($user->resolvedAvatarUrl())
                                    <img src="{{ $user->resolvedAvatarUrl() }}" alt="{{ $user->name }}" class="h-16 w-16 rounded-2xl object-cover shadow-sm ring-1 ring-sandstone">
                                @else
                                    <span class="flex h-16 w-16 items-center justify-center rounded-2xl bg-gradient-to-br from-emerald-deep via-aurora-indigo to-brass font-serif text-lg font-bold text-white">
                                        {{ $user->initials() }}
                                    </span>
                                @endif
                            </div>
                            <div class="min-w-0 flex-1 space-y-2 text-xs">
                                <label class="block font-bold uppercase tracking-wider text-obsidian/70">Profile Photo (Upload or Image URL)</label>
                                <div class="grid gap-2 sm:grid-cols-2">
                                    <input type="file" wire:model="profilePhotoUpload" accept="image/*" class="bh-portal-input w-full px-3 py-1.5 text-[11px]">
                                    <input type="text" wire:model="profilePhotoUrl" placeholder="Or paste image URL..." class="bh-portal-input w-full px-3 py-1.5 text-[11px]">
                                </div>
                                @error('profilePhotoUpload') <p class="text-rose-600">{{ $message }}</p> @enderror
                                @if ($user->resolvedAvatarUrl() || $profilePhotoUrl !== '')
                                    <button type="button" wire:click="removeProfilePhoto" class="text-[11px] font-bold text-rose-600 hover:underline">Remove Profile Photo</button>
                                @endif
                            </div>
                        </div>

                        <div class="grid gap-4 sm:grid-cols-2">
                            <div>
                                <label class="block text-[11px] font-bold uppercase tracking-wider text-obsidian/70">Full Name</label>
                                <input type="text" wire:model="profileName" required class="bh-portal-input mt-1.5 w-full px-4 py-2.5 text-sm font-medium">
                            </div>
                            <div>
                                <label class="block text-[11px] font-bold uppercase tracking-wider text-obsidian/70">Phone Number</label>
                                <input type="text" wire:model="profilePhone" required class="bh-portal-input mt-1.5 w-full px-4 py-2.5 text-sm font-medium">
                            </div>
                        </div>

                        <div class="grid gap-4 sm:grid-cols-2">
                            <div>
                                <label class="block text-[11px] font-bold uppercase tracking-wider text-obsidian/70">Billing State</label>
                                <input type="text" wire:model="profileState" required class="bh-portal-input mt-1.5 w-full px-4 py-2.5 text-sm font-medium">
                            </div>
                            <div>
                                <label class="block text-[11px] font-bold uppercase tracking-wider text-obsidian/70">City</label>
                                <input type="text" wire:model="profileCity" class="bh-portal-input mt-1.5 w-full px-4 py-2.5 text-sm font-medium">
                            </div>
                        </div>

                        <div>
                            <label class="block text-[11px] font-bold uppercase tracking-wider text-obsidian/70">Street Address</label>
                            <input type="text" wire:model="profileAddress" class="bh-portal-input mt-1.5 w-full px-4 py-2.5 text-sm font-medium">
                        </div>

                        <div class="grid gap-4 rounded-2xl border border-aurora-indigo/20 bg-aurora-indigo/[0.04] p-4 sm:grid-cols-2">
                            <div>
                                <label class="block text-[11px] font-bold uppercase tracking-wider text-obsidian/70">Company Name (For B2B GST)</label>
                                <input type="text" wire:model="companyName" placeholder="Registered Business Name" class="bh-portal-input mt-1.5 w-full px-3.5 py-2 text-sm">
                            </div>
                            <div>
                                <label class="block text-[11px] font-bold uppercase tracking-wider text-obsidian/70">Company GSTIN</label>
                                <input type="text" wire:model="companyGstin" placeholder="19AABCH1234F1Z5" class="bh-portal-input mt-1.5 w-full px-3.5 py-2 font-mono text-sm uppercase">
                            </div>
                        </div>

                        <button type="submit" class="btn-aurora bh-btn-shine rounded-full px-7 py-3 text-xs font-bold uppercase tracking-widest text-white shadow-lg">
                            Save Profile &amp; GST Details
                        </button>
                    </div>
                </form>

                <div class="space-y-6 lg:col-span-5">
                    <form wire:submit="updatePassword" class="glass-card hcn-ultra-card space-y-4 rounded-3xl p-7">
                        <div class="relative z-10 space-y-4">
                            <div>
                                <p class="text-[10px] font-bold uppercase tracking-widest text-aurora-emerald">Account Protection</p>
                                <h3 class="mt-0.5 font-serif text-2xl font-bold text-obsidian">Update Security Password</h3>
                            </div>
                            <div>
                                <label class="block text-[11px] font-bold uppercase tracking-wider text-obsidian/70">New Password</label>
                                <input type="password" wire:model="newPassword" required class="bh-portal-input mt-1.5 w-full px-4 py-2.5 text-sm">
                                @error('newPassword') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                            </div>
                            <div>
                                <label class="block text-[11px] font-bold uppercase tracking-wider text-obsidian/70">Confirm Password</label>
                                <input type="password" wire:model="newPassword_confirmation" required class="bh-portal-input mt-1.5 w-full px-4 py-2.5 text-sm">
                            </div>
                            <button type="submit" class="w-full rounded-full bg-obsidian px-6 py-3 text-xs font-bold uppercase tracking-widest text-alabaster transition hover:bg-emerald-deep">
                                Update Security Password
                            </button>
                        </div>
                    </form>

                    {{-- BookingHai Direct Security Card --}}
                    <div class="glass-card hcn-ultra-card overflow-hidden rounded-3xl p-3">
                        <div class="relative h-36 overflow-hidden rounded-2xl bg-obsidian">
                            <img src="/images/hospitality/concierge-welcome.svg" alt="BookingHai Desk" class="hcn-kenburns h-full w-full object-cover opacity-80">
                            <div class="absolute inset-0 bg-gradient-to-t from-midnight/95 via-midnight/35 to-transparent"></div>
                            <span class="bh-wordmark-badge absolute top-3 left-3">
                                <img src="{{ $bhLogoFull }}" alt="BookingHai" style="height: 17px; width: auto; object-fit: contain;">
                            </span>
                            <div class="absolute inset-x-4 bottom-3 text-white">
                                <span class="block text-[10px] font-bold uppercase tracking-wider text-brass-light">Encrypted KYC &amp; Billing</span>
                                <p class="mt-0.5 text-xs text-alabaster/90">Your corporate GSTIN auto-populates on future BookingHai invoices.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @endif

        {{-- ================================================================= --}}
        {{-- TAB 5: DINING, POOL & IN-ROOM / POD KOT SERVICE                   --}}
        {{-- ================================================================= --}}
        @if (!empty($diningModuleActive) && $activeTab === 'dining')
            <div class="mt-8 space-y-8">
                @if ($portalFeedbackMessage !== '')
                    <div class="flex items-center gap-3 rounded-2xl border border-emerald-500/30 bg-emerald-50 px-5 py-4 text-sm font-semibold text-emerald-900">
                        <span class="flex h-6 w-6 items-center justify-center rounded-full bg-emerald-600 text-xs text-white">✓</span>
                        <span>{{ $cleanTerm($portalFeedbackMessage) }}</span>
                    </div>
                @endif

                <div class="grid gap-8 lg:grid-cols-12">
                    {{-- Left: Order Food to Room, Hostel Pod or Poolside --}}
                    <div class="glass-card hcn-ultra-card overflow-hidden rounded-3xl lg:col-span-6">
                        <div class="relative h-36 overflow-hidden bg-obsidian">
                            <img src="/images/hospitality/culinary-thali-art.svg"
                                 alt="BookingHai Kitchen & Room Service"
                                 class="hcn-kenburns h-full w-full object-cover opacity-85">
                            <div class="absolute inset-0 bg-gradient-to-t from-midnight/95 via-midnight/40 to-transparent"></div>
                            <span class="absolute top-3.5 right-3.5 flex h-8 w-8 items-center justify-center rounded-xl bg-white p-1 shadow-md">
                                <img src="{{ $bhLogoIcon }}" alt="BookingHai" class="h-full w-full object-contain">
                            </span>
                            <div class="absolute inset-x-6 bottom-3.5 text-white">
                                <div class="text-[10px] font-bold uppercase tracking-[0.22em] text-brass-light">BookingHai Kitchen &amp; KOT Desk</div>
                                <h3 class="mt-0.5 font-serif text-2xl font-bold">Order Food to Room, Pod or Poolside</h3>
                            </div>
                        </div>

                        <div class="relative z-10 p-6 sm:p-7">
                            @error('portalFood')
                                <div class="mb-4 rounded-xl bg-rose-50 px-3.5 py-2 text-xs font-semibold text-rose-700">{{ $message }}</div>
                            @enderror

                            <form wire:submit="placePortalFoodOrder" class="space-y-4">
                                @if ($eligibleStays->isNotEmpty())
                                    <div>
                                        <label class="text-[10px] font-bold uppercase tracking-wider text-obsidian/65">Link Active Stay (Enables Room Folio Billing)</label>
                                        <select wire:model.live="portalStayBookingId" class="bh-portal-input bh-portal-select mt-1.5 w-full px-3.5 py-2.5 text-xs font-semibold">
                                            <option value="">Walk-in / No Stay Link</option>
                                            @foreach ($eligibleStays as $es)
                                                <option value="{{ $es['id'] }}">{{ $es['booking_number'] }} · {{ $cleanTerm($es['property_name']) }} ({{ $es['unit_label'] }} · {{ $es['status_label'] }})</option>
                                            @endforeach
                                        </select>
                                    </div>
                                @endif

                                <div class="grid gap-4 sm:grid-cols-2">
                                    <div>
                                        <label class="text-[10px] font-bold uppercase tracking-wider text-obsidian/65">Delivery Zone</label>
                                        <select wire:model.live="portalDeliveryZone" class="bh-portal-input bh-portal-select mt-1.5 w-full px-3.5 py-2.5 text-xs font-semibold">
                                            @foreach (($diningCatalog['delivery_zones'] ?? []) as $zoneKey => $zoneName)
                                                <option value="{{ $zoneKey }}">{{ $cleanTerm($zoneName) }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div>
                                        <label class="text-[10px] font-bold uppercase tracking-wider text-obsidian/65">Exact Room / Pod / Lounger</label>
                                        <input type="text"
                                               wire:model="portalLocationLabel"
                                               placeholder="e.g., Room 101 / Pool Lounger #4"
                                               class="bh-portal-input mt-1.5 w-full px-3.5 py-2.5 text-xs font-medium"
                                               required />
                                    </div>
                                </div>

                                <div class="grid gap-4 sm:grid-cols-3">
                                    <div class="sm:col-span-2">
                                        <label class="text-[10px] font-bold uppercase tracking-wider text-obsidian/65">Select Dish / Beverage</label>
                                        <select wire:model="portalMenuItemId" class="bh-portal-input bh-portal-select mt-1.5 w-full px-3.5 py-2.5 text-xs font-semibold">
                                            @foreach (($diningCatalog['menu_items'] ?? []) as $item)
                                                <option value="{{ $item['id'] }}">{{ $item['name'] }} (&#8377;{{ number_format((float) $item['price']) }} · {{ strtoupper($item['dietary_type']) }})</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div>
                                        <label class="text-[10px] font-bold uppercase tracking-wider text-obsidian/65">Qty</label>
                                        <input type="number" min="1" max="20" wire:model="portalQty" class="bh-portal-input mt-1.5 w-full px-3.5 py-2.5 text-xs font-bold" />
                                    </div>
                                </div>

                                <div class="grid gap-4 sm:grid-cols-2">
                                    <div>
                                        <label class="text-[10px] font-bold uppercase tracking-wider text-obsidian/65">Payment Option</label>
                                        <select wire:model="portalPaymentMode" class="bh-portal-input bh-portal-select mt-1.5 w-full px-3.5 py-2.5 text-xs font-semibold">
                                            <option value="post_to_folio">Post Charge to Stay Folio</option>
                                            <option value="upi">UPI Instant Settlement</option>
                                            <option value="pay_at_venue">Pay on Delivery</option>
                                        </select>
                                    </div>
                                    <div>
                                        <label class="text-[10px] font-bold uppercase tracking-wider text-obsidian/65">Chef / Spice Notes</label>
                                        <input type="text" wire:model="portalOrderNotes" placeholder="Less spicy, extra lime..." class="bh-portal-input mt-1.5 w-full px-3.5 py-2.5 text-xs" />
                                    </div>
                                </div>

                                <div class="flex flex-wrap items-center justify-between gap-3 border-t border-sandstone/70 pt-4">
                                    <a href="{{ route('experiences', ['tab' => 'food']) }}" wire:navigate class="text-xs font-bold text-aurora-indigo hover:underline">
                                        Open Full Multi-Item Menu &rarr;
                                    </a>
                                    <button type="submit" class="btn-aurora bh-btn-shine rounded-full px-6 py-2.5 text-xs font-bold uppercase tracking-wider text-white shadow-md">
                                        Place Kitchen Order
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>

                    {{-- Right: Table Reservation & Swimming Pool / Activities --}}
                    <div class="space-y-6 lg:col-span-6">
                        {{-- Table Reservation --}}
                        <div class="glass-card hcn-ultra-card overflow-hidden rounded-3xl">
                            <div class="relative h-28 overflow-hidden bg-obsidian">
                                <img src="/images/hospitality/kolkata-heritage-lounge.svg" alt="Restaurant Table" class="hcn-kenburns h-full w-full object-cover opacity-80">
                                <div class="absolute inset-0 bg-gradient-to-t from-midnight/95 via-midnight/35 to-transparent"></div>
                                <div class="absolute inset-x-6 bottom-3 text-white">
                                    <div class="text-[10px] font-bold uppercase tracking-[0.2em] text-brass-light">Restaurant Reservation</div>
                                    <h3 class="font-serif text-xl font-bold">Reserve a Dining Table</h3>
                                </div>
                            </div>

                            <div class="relative z-10 p-6">
                                @error('portalTable')
                                    <div class="mb-3 rounded-xl bg-rose-50 px-3 py-1.5 text-xs text-rose-700">{{ $message }}</div>
                                @enderror
                                <form wire:submit="bookPortalTable" class="grid gap-3 sm:grid-cols-2">
                                    <select wire:model="portalTablePropertyId" class="bh-portal-input bh-portal-select px-3 py-2.5 text-xs font-semibold">
                                        @foreach ($portalProperties as $pp)
                                            <option value="{{ $pp->id }}">{{ $cleanTerm($pp->name) }}</option>
                                        @endforeach
                                    </select>
                                    <select wire:model="portalTableZone" class="bh-portal-input bh-portal-select px-3 py-2.5 text-xs font-semibold">
                                        @foreach (($diningCatalog['seating_zones'] ?? []) as $szKey => $szLabel)
                                            <option value="{{ $szKey }}">{{ $cleanTerm($szLabel) }}</option>
                                        @endforeach
                                    </select>
                                    <input type="date" wire:model="portalTableDate" class="bh-portal-input px-3 py-2 text-xs font-semibold" />
                                    <div class="grid grid-cols-2 gap-2">
                                        <input type="text" wire:model="portalTableSlot" placeholder="20:00" class="bh-portal-input px-3 py-2 text-xs font-semibold" />
                                        <input type="number" min="1" max="20" wire:model="portalTablePartySize" placeholder="Guests" class="bh-portal-input px-3 py-2 text-xs font-bold" />
                                    </div>
                                    <div class="flex justify-end pt-1 sm:col-span-2">
                                        <button type="submit" class="rounded-full bg-obsidian px-6 py-2.5 text-xs font-bold uppercase tracking-wider text-white transition hover:bg-emerald-900">
                                            Reserve Table
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div>

                        {{-- Swimming Pool & Wellness Pass --}}
                        <div class="glass-card hcn-ultra-card overflow-hidden rounded-3xl">
                            <div class="relative h-28 overflow-hidden bg-obsidian">
                                <img src="/images/hospitality/rooftop-infinity-pool.svg" alt="Swimming Pool Slot" class="hcn-kenburns h-full w-full object-cover opacity-85">
                                <div class="absolute inset-0 bg-gradient-to-t from-midnight/95 via-midnight/35 to-transparent"></div>
                                <div class="absolute inset-x-6 bottom-3 text-white">
                                    <div class="text-[10px] font-bold uppercase tracking-[0.2em] text-brass-light">Poolside &amp; Property Experiences</div>
                                    <h3 class="font-serif text-xl font-bold">Book Swimming Pool or Wellness Slot</h3>
                                </div>
                            </div>

                            <div class="relative z-10 p-6">
                                @error('portalActivity')
                                    <div class="mb-3 rounded-xl bg-rose-50 px-3 py-1.5 text-xs text-rose-700">{{ $message }}</div>
                                @enderror
                                <form wire:submit="bookPortalActivity" class="grid gap-3 sm:grid-cols-2">
                                    <div class="sm:col-span-2">
                                        <select wire:model="portalActivityId" class="bh-portal-input bh-portal-select w-full px-3 py-2.5 text-xs font-semibold">
                                            @foreach (($diningCatalog['activities'] ?? []) as $act)
                                                <option value="{{ $act['id'] }}">{{ $cleanTerm($act['name']) }} ({{ $cleanTerm($act['property_code'] ?? '', 'BookingHai') }} · &#8377;{{ number_format((float) $act['price_per_person']) }})</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <input type="date" wire:model="portalActivityDate" class="bh-portal-input px-3 py-2 text-xs font-semibold" />
                                    <input type="text" wire:model="portalActivitySlot" placeholder="09:00 AM" class="bh-portal-input px-3 py-2 text-xs font-semibold" />
                                    <input type="number" min="1" max="12" wire:model="portalActivityParticipants" placeholder="Guests" class="bh-portal-input px-3 py-2 text-xs font-bold" />
                                    <select wire:model="portalActivityPaymentMode" class="bh-portal-input bh-portal-select px-3 py-2 text-xs font-semibold">
                                        <option value="post_to_folio">Post to Stay Folio</option>
                                        <option value="upi">UPI Payment</option>
                                        <option value="pay_at_venue">Pay at Pool Deck</option>
                                    </select>
                                    <div class="flex justify-end pt-1 sm:col-span-2">
                                        <button type="submit" class="btn-aurora bh-btn-shine rounded-full px-6 py-2.5 text-xs font-bold uppercase tracking-wider text-white shadow-md">
                                            Confirm Activity Pass
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Guest Orders, Table Bookings & Pool Passes History --}}
                <div class="grid gap-6 lg:grid-cols-3">
                    <div class="glass-card hcn-ultra-card rounded-3xl p-5">
                        <div class="relative z-10">
                            <h4 class="font-serif text-lg font-bold text-obsidian">🍽️ Kitchen &amp; Poolside Orders ({{ $portalOrders->count() }})</h4>
                            <div class="hcn-inner-scroll mt-3 max-h-60 space-y-2.5 overflow-y-auto pr-1 text-xs">
                                @forelse ($portalOrders as $po)
                                    <div class="rounded-2xl border border-sandstone/80 bg-white/90 p-3.5">
                                        <div class="flex items-center justify-between font-bold text-obsidian">
                                            <span class="font-mono">{{ $po->order_number }}</span>
                                            <span class="text-emerald-700">&#8377;{{ number_format((float) $po->total_amount, 2) }}</span>
                                        </div>
                                        <div class="mt-1 text-obsidian/70">{{ $po->delivery_location_label }} · <span class="font-semibold">{{ strtoupper($po->status) }}</span></div>
                                        <div class="mt-1 text-[10px] font-semibold uppercase tracking-wider text-obsidian/50">{{ str_replace('_', ' ', $po->payment_mode) }}</div>
                                    </div>
                                @empty
                                    <p class="text-obsidian/55">No food or poolside orders yet.</p>
                                @endforelse
                            </div>
                        </div>
                    </div>

                    <div class="glass-card hcn-ultra-card rounded-3xl p-5">
                        <div class="relative z-10">
                            <h4 class="font-serif text-lg font-bold text-obsidian">🥂 Dining Table Bookings ({{ $portalTableBookings->count() }})</h4>
                            <div class="hcn-inner-scroll mt-3 max-h-60 space-y-2.5 overflow-y-auto pr-1 text-xs">
                                @forelse ($portalTableBookings as $ptb)
                                    <div class="rounded-2xl border border-sandstone/80 bg-white/90 p-3.5">
                                        <div class="flex items-center justify-between font-bold text-obsidian">
                                            <span class="font-mono">{{ $ptb->booking_code }}</span>
                                            <span>{{ $ptb->party_size }} Guests</span>
                                        </div>
                                        <div class="mt-1 text-obsidian/70">{{ $ptb->reservation_date?->toDateString() }} at {{ $ptb->time_slot }}</div>
                                        <div class="mt-1 text-[10px] font-semibold uppercase tracking-wider text-obsidian/50">{{ str_replace('_', ' ', $ptb->seating_zone) }}</div>
                                    </div>
                                @empty
                                    <p class="text-obsidian/55">No table reservations yet.</p>
                                @endforelse
                            </div>
                        </div>
                    </div>

                    <div class="glass-card hcn-ultra-card rounded-3xl p-5">
                        <div class="relative z-10">
                            <h4 class="font-serif text-lg font-bold text-obsidian">🏊 Pool &amp; Activity Passes ({{ $portalActivityBookings->count() }})</h4>
                            <div class="hcn-inner-scroll mt-3 max-h-60 space-y-2.5 overflow-y-auto pr-1 text-xs">
                                @forelse ($portalActivityBookings as $pab)
                                    <div class="rounded-2xl border border-sandstone/80 bg-white/90 p-3.5">
                                        <div class="flex items-center justify-between font-bold text-obsidian">
                                            <span class="font-mono">{{ $pab->pass_number }}</span>
                                            <span class="text-emerald-700">&#8377;{{ number_format((float) $pab->total_amount, 2) }}</span>
                                        </div>
                                        <div class="mt-1 text-obsidian/70">{{ $cleanTerm($pab->activity?->name) }} · {{ $pab->activity_date?->toDateString() }} ({{ $pab->time_slot }})</div>
                                        <div class="mt-1 text-[10px] font-semibold uppercase tracking-wider text-emerald-800">{{ strtoupper($pab->status) }}</div>
                                    </div>
                                @empty
                                    <p class="text-obsidian/55">No pool or activity passes yet.</p>
                                @endforelse
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @endif
    </div>
</div>