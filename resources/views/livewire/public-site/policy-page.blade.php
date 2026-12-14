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

    $policyVisualMap = [
        'terms' => [
            'img' => '/images/hospitality/kolkata-heritage-lounge.svg',
            'badge' => 'Resident Charter & House Standards',
            'code' => 'BH-GOV-TERMS',
        ],
        'privacy' => [
            'img' => '/images/hospitality/concierge-welcome.svg',
            'badge' => 'Encrypted KYC & Data Sovereignty',
            'code' => 'BH-GOV-PRIVACY',
        ],
        'cancellation' => [
            'img' => '/images/hospitality/mukundapur-suite.svg',
            'badge' => '30m Lock Protection & Fair Refunds',
            'code' => 'BH-GOV-REFUND',
        ],
        'accessibility' => [
            'img' => '/images/hospitality/rooftop-infinity-pool.svg',
            'badge' => 'Step-Free & Medical Corridor Access',
            'code' => 'BH-GOV-ACCESS',
        ],
    ];

    $activePolicyVisual = $policyVisualMap[$type ?? 'terms'] ?? $policyVisualMap['terms'];
    $paragraphs = array_values($policyDoc['paragraphs'] ?? []);
@endphp

<div class="relative overflow-x-clip" x-data="{ clauseQuery: '' }"
    @mousemove.window="
        const target = $event.target.closest('.hcn-ultra-card');
        if (target) {
            const rect = target.getBoundingClientRect();
            target.style.setProperty('--mx', ($event.clientX - rect.left) + 'px');
            target.style.setProperty('--my', ($event.clientY - rect.top) + 'px');
        }
     ">

    {{-- BookingHai Route & Tab Switch Loader --}}
    @include('partials.bookinghai-loader', [
        'enableInitialPreloader' => false,
        'preloaderSubtitle' => 'Loading BookingHai Governance Charter',
    ])

    {{-- ULTRA-PREMIUM MOTION, CONIC BORDERS & PRINT-READY CHARTER ENGINE --}}
    <style>
        @keyframes bhPolKenBurns {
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

        @keyframes bhPolSheen {
            0% {
                transform: translateX(-140%) skewX(-18deg);
            }

            100% {
                transform: translateX(240%) skewX(-18deg);
            }
        }

        @keyframes bhPolGradientShift {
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

        @keyframes bhPolBtnBeam {
            0% {
                transform: translateX(-160%) skewX(-22deg);
            }

            45%,
            100% {
                transform: translateX(260%) skewX(-22deg);
            }
        }

        @keyframes bhPolFloat {

            0%,
            100% {
                transform: translateY(0px);
            }

            50% {
                transform: translateY(-6px);
            }
        }

        .hcn-kenburns {
            animation: bhPolKenBurns 22s ease-in-out infinite;
            will-change: transform;
        }

        .hcn-levitate {
            animation: bhPolFloat 5.8s ease-in-out infinite;
        }

        .bh-text-shimmer {
            background: linear-gradient(110deg, #ff9900 0%, #e2c777 28%, #10b981 58%, #38bdf8 82%, #ff9900 100%);
            background-size: 240% auto;
            -webkit-background-clip: text;
            background-clip: text;
            -webkit-text-fill-color: transparent;
            animation: bhPolGradientShift 6.5s linear infinite;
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
            animation: bhPolSheen 1.1s cubic-bezier(0.22, 1, 0.36, 1);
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
            animation: bhPolGradientShift 7s ease infinite;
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
            animation: bhPolBtnBeam 3.8s cubic-bezier(0.22, 1, 0.36, 1) infinite;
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

        @media print {

            header,
            footer,
            #bh-loader-system,
            .bh-no-print {
                display: none !important;
            }

            .glass-card {
                box-shadow: none !important;
                border: 1px solid #cbd5e1 !important;
            }
        }
    </style>

    {{-- ===================================================================== --}}
    {{-- 1. AURORA GOVERNANCE HERO WITH BOOKINGHAI SEAL & VISUAL STAGE         --}}
    {{-- ===================================================================== --}}
    <section class="aurora-hero-mesh relative overflow-hidden pt-32 pb-18 text-alabaster sm:pt-36 sm:pb-20">
        {{-- Ambient Architectural Mirror Background --}}
        <img src="{{ $activePolicyVisual['img'] }}" alt=""
            class="hcn-kenburns pointer-events-none absolute inset-0 h-full w-full object-cover" style="opacity: 0.14;">
        <div class="pointer-events-none absolute inset-0 bg-gradient-to-b from-midnight/90 via-midnight/85 to-midnight">
        </div>
        <div
            class="aurora-orb pointer-events-none absolute -top-20 -right-12 h-72 w-72 rounded-full bg-aurora-emerald/30 blur-3xl">
        </div>
        <div
            class="aurora-orb-slow pointer-events-none absolute -bottom-20 left-10 h-72 w-72 rounded-full bg-aurora-indigo/30 blur-3xl">
        </div>

        <div class="relative z-10 mx-auto max-w-6xl px-4 sm:px-6 lg:px-8">
            {{-- Breadcrumb Strip --}}
            <nav aria-label="Breadcrumb"
                class="bh-no-print mb-6 inline-flex items-center gap-2 rounded-full border border-white/15 bg-white/[0.07] px-4 py-1.5 text-xs text-alabaster/80 backdrop-blur-md">
                <a href="{{ route('home') }}" wire:navigate
                    class="inline-flex items-center gap-1.5 font-semibold text-white transition hover:text-brass-light">
                    <span class="bh-mini-icon-disc" style="width: 16px; height: 16px;">
                        <img src="{{ $bhLogoIcon }}" alt="BookingHai" class="h-full w-full object-contain">
                    </span>
                    <span>Home</span>
                </a>
                <span class="text-white/35">/</span>
                <span class="text-alabaster/70">Policies &amp; Governance</span>
                <span class="text-white/35">/</span>
                <span class="font-bold text-brass-light">{{ $cleanTerm($pageTitle) }}</span>
            </nav>

            <div class="grid items-center gap-8 lg:grid-cols-12">
                <div class="lg:col-span-8">
                    <div class="bh-brand-chip-dark">
                        <span class="bh-mini-icon-disc">
                            <img src="{{ $bhLogoIcon }}" alt="BookingHai" class="h-full w-full object-contain">
                        </span>
                        <span class="text-brass-light">BookingHai Legal &amp; Operational Governance</span>
                    </div>

                    <h1 class="mt-3 font-serif text-3xl font-bold leading-tight text-white sm:text-5xl">
                        <span class="bh-text-shimmer">{{ $cleanTerm($pageTitle) }}</span>
                    </h1>

                    @if (!empty($policyDoc['subtitle']))
                        <p class="mt-3 max-w-2xl text-sm leading-relaxed text-alabaster/85 sm:text-base">
                            {{ $cleanTerm($policyDoc['subtitle']) }}
                        </p>
                    @endif

                    {{-- Policy Switcher Pills --}}
                    <div class="bh-no-print mt-6 flex flex-wrap gap-2.5">
                        @foreach ([
        'terms' => 'Terms of Stay',
        'privacy' => 'Privacy & KYC',
        'cancellation' => 'Cancellation & Holds',
        'accessibility' => 'Accessibility',
    ] as $pSlug => $pName)
                            <a href="{{ route('policies.show', $pSlug) }}" wire:navigate
                                class="rounded-full px-4 py-2 text-xs font-bold uppercase tracking-wider transition duration-300 {{ $type === $pSlug ? 'btn-aurora-gold bh-btn-shine shadow-lg scale-105' : 'border border-white/20 bg-white/10 text-white hover:border-brass-light/50 hover:bg-white/20' }}">
                                {{ $pName }}
                            </a>
                        @endforeach
                    </div>
                </div>

                {{-- Right Visual Governance Card --}}
                <div class="lg:col-span-4">
                    <div
                        class="glass-card-dark hcn-conic-frame hcn-ultra-card hcn-levitate group overflow-hidden rounded-3xl p-3 shadow-2xl">
                        <div class="relative h-48 overflow-hidden rounded-2xl bg-obsidian">
                            <img src="{{ $activePolicyVisual['img'] }}" alt="BookingHai Governance & Guest Trust"
                                onerror="this.onerror=null;this.src='/images/hospitality/concierge-welcome.svg';"
                                class="hcn-kenburns hcn-img-zoom h-full w-full object-cover">
                            <div
                                class="absolute inset-0 bg-gradient-to-t from-midnight/95 via-midnight/30 to-transparent">
                            </div>

                            <span class="bh-wordmark-badge absolute top-3.5 left-3.5">
                                <img src="{{ $bhLogoFull }}" alt="BookingHai"
                                    style="height: 18px; width: auto; object-fit: contain;">
                            </span>

                            <span
                                class="absolute top-3.5 right-3.5 rounded-full border border-emerald-400/35 bg-midnight/85 px-2.5 py-0.5 font-mono text-[10px] font-bold text-emerald-300 backdrop-blur-md">
                                {{ $activePolicyVisual['code'] }}
                            </span>

                            <div class="absolute inset-x-4 bottom-3.5 text-white">
                                <span class="block text-[10px] font-bold uppercase tracking-wider text-brass-light">
                                    {{ $activePolicyVisual['badge'] }}
                                </span>
                                <p class="mt-0.5 font-serif text-base font-bold">
                                    {{ count($paragraphs) }} Verified Governance Clauses
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- ===================================================================== --}}
    {{-- 2. GOVERNANCE CHARTER WORKSPACE: CLAUSE NAV + SEARCHABLE DOCUMENT     --}}
    {{-- ===================================================================== --}}
    <section class="relative py-16 pb-24">
        <div
            class="aurora-orb pointer-events-none absolute top-24 -left-24 h-72 w-72 rounded-full bg-aurora-emerald/10 blur-3xl">
        </div>

        <div class="relative mx-auto max-w-6xl px-4 sm:px-6 lg:px-8">
            <div class="grid items-start gap-8 lg:grid-cols-12">

                {{-- Left Sticky Governance Sidebar (Clause Jump + Print + Desk CTA) --}}
                <aside class="bh-no-print space-y-5 lg:col-span-4 lg:sticky lg:top-28">
                    <div class="glass-card hcn-conic-frame hcn-ultra-card rounded-3xl p-6 shadow-xl">
                        <div class="relative z-10">
                            <div class="flex items-center justify-between border-b border-sandstone/70 pb-4">
                                <div class="flex items-center gap-2.5">
                                    <span class="bh-mini-icon-disc">
                                        <img src="{{ $bhLogoIcon }}" alt="BookingHai"
                                            class="h-full w-full object-contain">
                                    </span>
                                    <div>
                                        <p class="text-[10px] font-bold uppercase tracking-widest text-obsidian/55">
                                            Official Charter</p>
                                        <h2 class="font-serif text-lg font-bold text-obsidian">Clause Directory</h2>
                                    </div>
                                </div>
                                <button type="button" @click="window.print()" title="Print Official Policy"
                                    class="rounded-full border border-sandstone bg-white px-3 py-1.5 text-[11px] font-bold text-obsidian transition hover:border-aurora-indigo hover:text-aurora-indigo">
                                    🖨️ Print
                                </button>
                            </div>

                            {{-- Instant Clause Search --}}
                            <div class="mt-4">
                                <label
                                    class="block text-[10px] font-bold uppercase tracking-wider text-obsidian/60">Filter
                                    Clauses</label>
                                <div class="relative mt-1.5">
                                    <input type="text" x-model="clauseQuery"
                                        placeholder="Search GST, ID, refund, check-in…"
                                        class="w-full rounded-xl border border-sandstone bg-white py-2 pr-8 pl-3 text-xs font-medium text-obsidian focus:border-aurora-indigo focus:outline-none">
                                    <button type="button" x-show="clauseQuery !== ''" @click="clauseQuery = ''"
                                        class="absolute inset-y-0 right-2.5 flex items-center text-xs text-obsidian/50 hover:text-obsidian">
                                        ✕
                                    </button>
                                </div>
                            </div>

                            {{-- Quick Jump Links --}}
                            @if (count($paragraphs) > 0)
                                <div class="hcn-inner-scroll mt-4 max-h-56 space-y-1.5 overflow-y-auto pr-1">
                                    @foreach ($paragraphs as $idx => $paragraph)
                                        <a href="#bh-clause-{{ $idx + 1 }}"
                                            class="flex items-center justify-between rounded-xl border border-transparent bg-linen/65 px-3 py-2 text-xs font-medium text-obsidian/80 transition hover:border-aurora-indigo/35 hover:bg-white hover:text-aurora-indigo">
                                            <span
                                                class="truncate pr-2">{{ \Illuminate\Support\Str::limit($cleanTerm($paragraph), 34) }}</span>
                                            <span
                                                class="shrink-0 font-mono text-[10px] font-bold text-aurora-emerald">#{{ sprintf('%02d', $idx + 1) }}</span>
                                        </a>
                                    @endforeach
                                </div>
                            @endif

                            {{-- Visual Concierge Support Card --}}
                            <div class="mt-5 overflow-hidden rounded-2xl border border-sandstone/80 bg-obsidian">
                                <div class="relative h-28 overflow-hidden">
                                    <img src="/images/hospitality/concierge-welcome.svg" alt="BookingHai Desk"
                                        class="hcn-kenburns h-full w-full object-cover opacity-80">
                                    <div
                                        class="absolute inset-0 bg-gradient-to-t from-midnight/95 via-midnight/40 to-transparent">
                                    </div>
                                    <div class="absolute inset-x-3.5 bottom-3 text-white">
                                        <span
                                            class="block text-[9px] font-bold uppercase tracking-wider text-brass-light">Need
                                            Policy Clarification?</span>
                                        <div class="mt-1 flex items-center justify-between gap-2">
                                            <a href="{{ route('contact') }}" wire:navigate
                                                class="text-xs font-bold text-white hover:underline">
                                                Contact 24×7 Desk &rarr;
                                            </a>
                                            <a href="{{ route('faq') }}" wire:navigate
                                                class="rounded-full bg-white/15 px-2.5 py-0.5 text-[10px] font-semibold text-alabaster hover:bg-white/25">
                                                FAQs
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </aside>

                {{-- Right Official Policy Charter Document --}}
                <div class="lg:col-span-8">
                    <div class="glass-card hcn-ultra-card overflow-hidden rounded-3xl">
                        {{-- Official Letterhead Header --}}
                        <div
                            class="border-b border-sandstone/80 bg-gradient-to-r from-linen via-white to-linen px-7 py-6 sm:px-10">
                            <div class="flex flex-wrap items-center justify-between gap-4">
                                <div>
                                    <p class="text-[11px] font-bold uppercase tracking-[0.22em] text-aurora-indigo">
                                        {{ $cleanTerm($organization?->legal_name ?? null, 'BookingHai Hospitality') }}
                                        &middot; Kolkata
                                    </p>
                                    <h2 class="mt-1 font-serif text-2xl font-bold text-obsidian sm:text-3xl">
                                        {{ $cleanTerm($pageTitle) }} — Official Guest Charter
                                    </h2>
                                </div>
                                <span class="bh-wordmark-badge">
                                    <img src="{{ $bhLogoFull }}" alt="BookingHai"
                                        style="height: 22px; width: auto; object-fit: contain;">
                                </span>
                            </div>

                            <div class="mt-4 flex flex-wrap gap-2 text-[11px]">
                                <span
                                    class="rounded-full border border-emerald-500/25 bg-emerald-500/10 px-3 py-0.5 font-semibold text-emerald-800">
                                    ✓ SAC 996311 GST Compliant
                                </span>
                                <span
                                    class="rounded-full border border-sandstone bg-white px-3 py-0.5 font-medium text-obsidian/75">
                                    Applies Across All BookingHai Kolkata Properties
                                </span>
                            </div>
                        </div>

                        {{-- Numbered Governance Clauses --}}
                        <div
                            class="relative z-10 space-y-4 p-7 text-sm leading-relaxed text-charcoal/85 sm:p-10 sm:text-base">
                            @foreach ($paragraphs as $idx => $paragraph)
                                @php $cleanedClause = $cleanTerm($paragraph); @endphp
                                <article id="bh-clause-{{ $idx + 1 }}"
                                    x-show="!clauseQuery.trim() || @js(mb_strtolower($cleanedClause)).includes(clauseQuery.toLowerCase().trim())"
                                    x-transition
                                    class="group scroll-mt-32 rounded-2xl border border-sandstone/85 bg-white/85 p-5 shadow-2xs transition duration-300 hover:border-aurora-indigo/45 hover:bg-white sm:p-6">
                                    <div class="flex items-center justify-between gap-3">
                                        <span
                                            class="inline-flex items-center gap-2 rounded-full border border-emerald-500/25 bg-emerald-500/10 px-3 py-1 font-mono text-[11px] font-bold uppercase tracking-wider text-emerald-800">
                                            <span class="h-1.5 w-1.5 rounded-full bg-aurora-emerald"></span>
                                            Clause {{ sprintf('%02d', $idx + 1) }}
                                        </span>
                                        <img src="{{ $bhLogoIcon }}" alt="BookingHai"
                                            style="width: 18px; height: 18px; object-fit: contain;"
                                            class="opacity-50 transition group-hover:opacity-100">
                                    </div>
                                    <p class="mt-3 text-sm leading-relaxed text-obsidian/85 sm:text-[15px]">
                                        {{ $cleanedClause }}
                                    </p>
                                </article>
                            @endforeach

                            {{-- Bottom Direct Reservation Assurance Footer --}}
                            <div
                                class="bh-no-print mt-8 flex flex-col items-start justify-between gap-4 rounded-2xl border border-sandstone bg-linen/80 p-5 sm:flex-row sm:items-center">
                                <div class="flex items-center gap-3">
                                    <span
                                        class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-white p-1.5 shadow-sm">
                                        <img src="{{ $bhLogoIcon }}" alt="BookingHai"
                                            class="h-full w-full object-contain">
                                    </span>
                                    <div>
                                        <p class="font-serif text-base font-bold text-obsidian">Ready to Reserve Under
                                            Transparent Terms?</p>
                                        <p class="text-xs text-obsidian/65">Instant 30-minute inventory lock &amp;
                                            automated GST billing on BookingHai.</p>
                                    </div>
                                </div>
                                <a href="{{ route('book') }}" wire:navigate
                                    class="btn-aurora bh-btn-shine shrink-0 rounded-full px-6 py-2.5 text-xs font-bold uppercase tracking-widest text-white shadow-md">
                                    Book Direct &rarr;
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>
