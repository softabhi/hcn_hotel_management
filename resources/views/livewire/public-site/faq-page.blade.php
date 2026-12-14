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
@endphp

<div class="relative overflow-x-clip" x-data="{ faqQuery: '' }"
    @mousemove.window="
        const target = $event.target.closest('.hcn-ultra-card');
        if (target) {
            const rect = target.getBoundingClientRect();
            target.style.setProperty('--mx', ($event.clientX - rect.left) + 'px');
            target.style.setProperty('--my', ($event.clientY - rect.top) + 'px');
        }
     ">

    {{-- BookingHai Livewire Category & Route Navigation Loader --}}
    @include('partials.bookinghai-loader', [
        'enableInitialPreloader' => false,
        'preloaderSubtitle' => 'Filtering BookingHai Knowledge Centre',
    ])

    {{-- ULTRA-PREMIUM MOTION, CONIC BORDERS & CURSOR SPOTLIGHT ENGINE --}}
    <style>
        @keyframes bhFaqKenBurns {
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

        @keyframes bhFaqSheen {
            0% {
                transform: translateX(-140%) skewX(-18deg);
            }

            100% {
                transform: translateX(240%) skewX(-18deg);
            }
        }

        @keyframes bhFaqGradientShift {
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

        @keyframes bhFaqBtnBeam {
            0% {
                transform: translateX(-160%) skewX(-22deg);
            }

            45%,
            100% {
                transform: translateX(260%) skewX(-22deg);
            }
        }

        @keyframes bhFaqFloat {

            0%,
            100% {
                transform: translateY(0px);
            }

            50% {
                transform: translateY(-6px);
            }
        }

        .hcn-kenburns {
            animation: bhFaqKenBurns 22s ease-in-out infinite;
            will-change: transform;
        }

        .hcn-levitate {
            animation: bhFaqFloat 5.8s ease-in-out infinite;
        }

        .bh-text-shimmer {
            background: linear-gradient(110deg, #ff9900 0%, #e2c777 28%, #10b981 58%, #38bdf8 82%, #ff9900 100%);
            background-size: 240% auto;
            -webkit-background-clip: text;
            background-clip: text;
            -webkit-text-fill-color: transparent;
            animation: bhFaqGradientShift 6.5s linear infinite;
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
            animation: bhFaqSheen 1.1s cubic-bezier(0.22, 1, 0.36, 1);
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
            animation: bhFaqGradientShift 7s ease infinite;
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
            animation: bhFaqBtnBeam 3.8s cubic-bezier(0.22, 1, 0.36, 1) infinite;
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

        .bh-faq-cover-img {
            position: absolute;
            inset: 0;
            width: 100% !important;
            height: 100% !important;
            object-fit: cover !important;
            display: block;
        }
    </style>

    {{-- ===================================================================== --}}
    {{-- 1. AURORA FAQ HERO WITH HARD INLINE TOP CLEARANCE & SPLIT TOPBAR      --}}
    {{-- ===================================================================== --}}
    <section class="aurora-hero-mesh relative overflow-hidden text-alabaster"
        style="padding-top: 9.75rem; padding-bottom: 5.25rem;">
        <img src="/images/hospitality/concierge-welcome.svg" alt=""
            class="hcn-kenburns pointer-events-none absolute inset-0 h-full w-full object-cover" style="opacity: 0.14;">
        <div class="pointer-events-none absolute inset-0 bg-gradient-to-b from-midnight/90 via-midnight/85 to-midnight">
        </div>
        <div
            class="aurora-orb pointer-events-none absolute -top-16 right-16 h-72 w-72 rounded-full bg-aurora-indigo/35 blur-3xl">
        </div>
        <div
            class="aurora-orb-slow pointer-events-none absolute -bottom-20 left-8 h-72 w-72 rounded-full bg-aurora-emerald/30 blur-3xl">
        </div>

        <div class="relative z-10 mx-auto max-w-6xl px-4 sm:px-6 lg:px-8">

            {{-- Hard Inline Side-by-Side Topbar: Breadcrumb Left + Eyebrow Pill Right --}}
            <div
                style="display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 1rem; margin-bottom: 2.5rem;">
                <nav aria-label="Breadcrumb"
                    style="display: inline-flex; align-items: center; gap: 0.55rem; padding: 0.5rem 1.1rem; border-radius: 9999px; background: rgba(255, 255, 255, 0.1); border: 1px solid rgba(255, 255, 255, 0.22); backdrop-filter: blur(12px); font-size: 0.75rem; color: rgba(248, 250, 252, 0.88);">
                    <a href="{{ route('home') }}" wire:navigate
                        style="display: inline-flex; align-items: center; gap: 0.45rem; font-weight: 600; color: #ffffff;">
                        <span class="bh-mini-icon-disc" style="width: 17px; height: 17px;">
                            <img src="{{ $bhLogoIcon }}" alt="BookingHai" class="h-full w-full object-contain">
                        </span>
                        <span>Home</span>
                    </a>
                    <span style="opacity: 0.4;">/</span>
                    <span class="font-bold text-brass-light">Knowledge Centre &amp; FAQs</span>
                </nav>

                <div
                    style="display: inline-flex; align-items: center; gap: 0.5rem; padding: 0.35rem 1rem 0.35rem 0.38rem; border-radius: 9999px; background: rgba(255, 255, 255, 0.12); border: 1px solid rgba(255, 255, 255, 0.24); backdrop-filter: blur(14px); font-size: 10px; font-weight: 800; letter-spacing: 0.18em; text-transform: uppercase;">
                    <span class="bh-mini-icon-disc" style="width: 18px; height: 18px;">
                        <img src="{{ $bhLogoIcon }}" alt="BookingHai" class="h-full w-full object-contain">
                    </span>
                    <span class="text-brass-light">BookingHai Knowledge Centre &amp; Policies</span>
                </div>
            </div>

            <div class="grid items-center gap-10 lg:grid-cols-12">
                <div class="lg:col-span-7" style="display: flex; flex-direction: column; gap: 1.25rem;">
                    <h1 class="font-serif text-3xl font-bold leading-tight text-white sm:text-5xl lg:text-6xl"
                        style="margin: 0;">
                        Frequently Asked <span class="bh-text-shimmer">Questions</span>
                    </h1>

                    <p class="max-w-2xl text-sm leading-relaxed text-alabaster/85 sm:text-base" style="margin: 0;">
                        Everything you need to know about live room &amp; pod holds on <strong>BookingHai</strong>,
                        WhatsApp desk enquiries, SAC 996311 GST tax slabs, Women-Only capsule wings, and medical stays
                        across Kolkata.
                    </p>

                    {{-- Instant Live Keyword Search Input --}}
                    <div class="max-w-xl" style="padding-top: 0.35rem;">
                        <div class="relative">
                            <span
                                class="pointer-events-none absolute inset-y-0 left-4 flex items-center text-brass-light">
                                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M21 21l-4.35-4.35m1.85-5.15a7 7 0 11-14 0 7 7 0 0114 0z" />
                                </svg>
                            </span>
                            <input type="text" x-model="faqQuery"
                                placeholder="Instant search: GST invoice, early check-in, female pod, refund…"
                                style="background-color: #0b1326; padding: 0.9rem 2.5rem 0.9rem 2.75rem; color: #ffffff;"
                                class="w-full rounded-2xl border border-white/25 text-xs font-medium placeholder-alabaster/60 shadow-xl focus:border-[#ff9900] focus:outline-none">
                            <button type="button" x-show="faqQuery !== ''" @click="faqQuery = ''"
                                style="display: none;"
                                class="absolute inset-y-0 right-3.5 flex items-center text-xs font-bold text-alabaster/70 hover:text-white">
                                ✕
                            </button>
                        </div>
                    </div>
                </div>

                {{-- Right Visual Concierge Knowledge Card --}}
                <div class="lg:col-span-5">
                    <div
                        class="glass-card-dark hcn-conic-frame hcn-ultra-card hcn-levitate group overflow-hidden rounded-3xl p-3 shadow-2xl">
                        <div class="relative overflow-hidden rounded-2xl bg-obsidian" style="height: 224px;">
                            <img src="/images/hospitality/concierge-welcome.svg"
                                alt="BookingHai 24x7 Concierge Knowledge Desk"
                                onerror="this.onerror=null;this.src='/images/hospitality/kolkata-heritage-lounge.svg';"
                                class="bh-faq-cover-img hcn-kenburns hcn-img-zoom">
                            <div
                                class="pointer-events-none absolute inset-0 bg-gradient-to-t from-midnight/95 via-midnight/30 to-transparent">
                            </div>

                            <span class="bh-wordmark-badge absolute top-3.5 left-3.5">
                                <img src="{{ $bhLogoFull }}" alt="BookingHai"
                                    style="height: 19px; width: auto; object-fit: contain;">
                            </span>

                            <span
                                class="absolute top-3.5 right-3.5 inline-flex items-center gap-1.5 rounded-full border border-emerald-400/35 bg-midnight/85 px-3 py-1 font-mono text-[10px] font-bold text-emerald-300 backdrop-blur-md">
                                <span class="h-2 w-2 animate-ping rounded-full bg-aurora-emerald"></span>
                                SAC 996311
                            </span>

                            <div
                                class="absolute bottom-4 left-4 right-4 flex items-end justify-between gap-2 text-white">
                                <div>
                                    <span
                                        class="block text-[10px] font-bold uppercase tracking-wider text-brass-light">Instant
                                        Clarity Before Arrival</span>
                                    <span class="font-serif text-lg font-bold">24×7 BookingHai Kolkata Desk</span>
                                </div>
                                <span
                                    class="rounded-xl border border-white/15 bg-white/10 px-3 py-1 font-mono text-xs font-bold text-alabaster backdrop-blur-md">
                                    {{ $totalFaqsCount }} Answers
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- ===================================================================== --}}
    {{-- 2. VISUAL QUICK-TOPIC CARDS, CATEGORY PILLS & ACCORDION WORKSPACE     --}}
    {{-- ===================================================================== --}}
    <section class="relative" style="padding-top: 4.25rem; padding-bottom: 5.5rem;">
        <div
            class="aurora-orb pointer-events-none absolute top-28 -left-24 h-80 w-80 rounded-full bg-aurora-emerald/10 blur-3xl">
        </div>
        <div
            class="aurora-orb-slow pointer-events-none absolute bottom-20 -right-24 h-80 w-80 rounded-full bg-aurora-indigo/10 blur-3xl">
        </div>

        <div class="relative mx-auto max-w-6xl px-4 sm:px-6 lg:px-8"
            style="display: flex; flex-direction: column; gap: 2.75rem;">

            {{-- 3 Visual Quick-Topic Highlight Cards --}}
            <div class="grid gap-5 sm:grid-cols-3">
                @foreach ([['img' => '/images/hospitality/mukundapur-suite.svg', 'tag' => '30m Inventory Lock', 'title' => 'Real-Time Room & Pod Holds', 'sub' => 'Database-verified availability with zero double-booking'], ['img' => '/images/hospitality/kolkata-heritage-lounge.svg', 'tag' => 'SAC 996311 Slabs', 'title' => 'Automated B2B GST Folios', 'sub' => 'Instant CGST/SGST or IGST tax invoices with company GSTIN'], ['img' => '/images/hospitality/rooftop-infinity-pool.svg', 'tag' => 'Safe & Restorative', 'title' => 'Medical & Female-Only Wings', 'sub' => 'Dedicated acoustic capsule wings & hospital corridor suites']] as $topic)
                    <div class="glass-card hcn-ultra-card group overflow-hidden rounded-3xl">
                        <div class="relative overflow-hidden bg-obsidian" style="height: 136px;">
                            <img src="{{ $topic['img'] }}" alt="{{ $topic['title'] }}"
                                onerror="this.onerror=null;this.src='/images/hospitality/hero-sanctuary.svg';"
                                class="bh-faq-cover-img hcn-img-zoom opacity-85">
                            <div
                                class="pointer-events-none absolute inset-0 bg-gradient-to-t from-midnight/90 via-midnight/30 to-transparent">
                            </div>
                            <span
                                class="absolute top-3 left-3 rounded-full bg-midnight/85 px-2.5 py-0.5 text-[9px] font-bold uppercase tracking-widest text-brass-light backdrop-blur-md">
                                {{ $topic['tag'] }}
                            </span>
                            <span
                                class="absolute top-3 right-3 flex h-6 w-6 items-center justify-center rounded-full bg-white p-0.5 shadow-sm">
                                <img src="{{ $bhLogoIcon }}" alt="BookingHai" class="h-full w-full object-contain">
                            </span>
                        </div>
                        <div class="relative z-10 p-5">
                            <h3 class="font-serif text-base font-bold text-obsidian">{{ $topic['title'] }}</h3>
                            <p class="mt-1 text-xs leading-relaxed text-charcoal/75">{{ $topic['sub'] }}</p>
                        </div>
                    </div>
                @endforeach
            </div>

            {{-- Category Filter Bar --}}
            <div class="glass-card hcn-conic-frame hcn-ultra-card rounded-3xl p-4 sm:p-5">
                <div class="relative z-10 flex flex-wrap items-center justify-between gap-3">
                    <div class="flex flex-wrap items-center gap-2">
                        <button type="button" wire:click="selectCategory('all')"
                            class="inline-flex items-center gap-2 rounded-full px-4 py-2 text-xs font-bold transition duration-300 {{ $selectedCategory === 'all' ? 'btn-aurora bh-btn-shine text-white shadow-md scale-[1.03]' : 'border border-sandstone bg-white text-charcoal hover:border-aurora-indigo hover:text-aurora-indigo' }}">
                            <img src="{{ $bhLogoIcon }}" alt=""
                                style="width: 14px; height: 14px; object-fit: contain;"
                                class="rounded-full bg-white p-[1px]">
                            <span>All Questions ({{ $totalFaqsCount }})</span>
                        </button>

                        @foreach ($categories as $cat)
                            <button type="button" wire:click="selectCategory('{{ $cat }}')"
                                class="rounded-full px-4 py-2 text-xs font-semibold transition duration-300 {{ $selectedCategory === $cat ? 'btn-aurora bh-btn-shine text-white shadow-md scale-[1.03]' : 'border border-sandstone bg-white text-charcoal hover:border-aurora-indigo hover:text-aurora-indigo' }}">
                                {{ $cleanTerm($cat) }}
                            </button>
                        @endforeach
                    </div>

                    <a href="{{ route('contact') }}" wire:navigate
                        class="inline-flex items-center gap-1.5 rounded-full border border-aurora-indigo/25 bg-aurora-indigo/[0.06] px-4 py-2 text-xs font-bold text-aurora-indigo transition hover:bg-aurora-indigo hover:text-white">
                        <span>Ask BookingHai Desk</span>
                        <span>&rarr;</span>
                    </a>
                </div>
            </div>

            {{-- Interactive Searchable & JS-Paginated FAQ Accordion Stack --}}
            <div data-js-list data-page-size="6" data-pager-key="faq-items-list"
                style="display: flex; flex-direction: column; gap: 0.9rem;">
                @forelse ($faqs as $idx => $faq)
                    @php
                        $cleanCat = $cleanTerm($faq['category'] ?? 'General');
                        $cleanQ = $cleanTerm($faq['q'] ?? '');
                        $cleanA = $cleanTerm($faq['a'] ?? '');
                        $searchBlob = mb_strtolower($cleanCat . ' ' . $cleanQ . ' ' . $cleanA);
                        $isOpen = $openIndex === $idx;
                    @endphp
                    <article wire:key="faq-item-{{ $selectedCategory }}-{{ $idx }}"
                        x-show="!faqQuery.trim() || @js($searchBlob).includes(faqQuery.toLowerCase().trim())"
                        x-transition
                        class="glass-card hcn-ultra-card overflow-hidden rounded-3xl transition {{ $isOpen ? 'ring-1 ring-aurora-indigo/40' : '' }}">
                        <button type="button" wire:click="toggleItem({{ $idx }})"
                            class="relative z-10 flex w-full items-center justify-between gap-4 px-6 py-5 text-left">
                            <div class="min-w-0 flex-1">
                                <div class="flex flex-wrap items-center gap-2">
                                    <span
                                        class="rounded-full border border-emerald-500/25 bg-emerald-500/12 px-3 py-0.5 text-[10px] font-bold uppercase tracking-wider text-emerald-800">
                                        {{ $cleanCat }}
                                    </span>
                                    <span
                                        class="font-mono text-[10px] font-bold text-obsidian/40">Q{{ sprintf('%02d', $idx + 1) }}</span>
                                </div>
                                <h2 class="mt-2 font-serif text-lg font-bold text-obsidian sm:text-xl">
                                    {{ $cleanQ }}
                                </h2>
                            </div>

                            <span
                                class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full border shadow-2xs transition duration-300 {{ $isOpen ? 'rotate-180 border-aurora-indigo bg-aurora-indigo text-white' : 'border-sandstone bg-white text-aurora-indigo' }}">
                                @if ($isOpen)
                                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                                        stroke-width="2.5" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14" />
                                    </svg>
                                @else
                                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                                        stroke-width="2.5" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 5v14m-7-7h14" />
                                    </svg>
                                @endif
                            </span>
                        </button>

                        @if ($isOpen)
                            <div
                                class="relative z-10 border-t border-sandstone/70 bg-gradient-to-b from-white/95 to-linen/75 px-6 py-5 text-sm leading-relaxed text-charcoal/85">
                                <div class="flex items-start gap-3.5">
                                    <span
                                        class="mt-0.5 hidden h-7 w-7 shrink-0 items-center justify-center rounded-full border border-sandstone bg-white p-1 shadow-2xs sm:flex">
                                        <img src="{{ $bhLogoIcon }}" alt="BookingHai"
                                            class="h-full w-full object-contain">
                                    </span>
                                    <div class="flex-1">
                                        <p>{{ $cleanA }}</p>
                                    </div>
                                </div>
                            </div>
                        @endif
                    </article>
                @empty
                    <div class="glass-card hcn-conic-frame hcn-ultra-card rounded-3xl p-10 text-center"
                        data-empty-placeholder>
                        <div class="relative z-10 mx-auto max-w-md">
                            <div
                                class="mx-auto mb-3 flex h-14 w-14 items-center justify-center rounded-2xl border border-sandstone bg-white p-2.5 shadow-md">
                                <img src="{{ $bhLogoIcon }}" alt="BookingHai"
                                    class="h-full w-full object-contain">
                            </div>
                            <h3 class="font-serif text-2xl font-bold text-obsidian">No FAQs in This Category Yet</h3>
                            <p class="mt-1.5 text-xs text-charcoal/75 sm:text-sm">
                                Switch back to All Questions or message our 24×7 Kolkata Concierge Desk directly for
                                personalized stay guidance.
                            </p>
                            <button type="button" wire:click="selectCategory('all')"
                                class="btn-aurora bh-btn-shine mt-5 inline-flex rounded-full px-6 py-2.5 text-xs font-bold uppercase tracking-widest text-white">
                                View All Questions &rarr;
                            </button>
                        </div>
                    </div>
                @endforelse
            </div>

            {{-- Bottom Dual-Path BookingHai Concierge & Governance Strip --}}
            <div
                class="aurora-hero-mesh hcn-conic-frame hcn-ultra-card relative overflow-hidden rounded-3xl p-7 text-alabaster shadow-2xl sm:p-10">
                <img src="/images/hospitality/kolkata-heritage-lounge.svg" alt=""
                    class="hcn-kenburns pointer-events-none absolute inset-0 h-full w-full object-cover"
                    style="opacity: 0.15;">
                <div
                    class="pointer-events-none absolute inset-0 bg-gradient-to-r from-midnight via-midnight/90 to-midnight/75">
                </div>

                <div class="relative z-10 flex flex-col items-start justify-between gap-6 lg:flex-row lg:items-center">
                    <div class="max-w-xl">
                        <div class="inline-flex items-center gap-3" style="margin-bottom: 0.75rem;">
                            <span class="bh-wordmark-badge">
                                <img src="{{ $bhLogoFull }}" alt="BookingHai"
                                    style="height: 20px; width: auto; object-fit: contain;">
                            </span>
                            <span class="text-[11px] font-bold uppercase tracking-[0.22em] text-brass-light">24×7 Guest
                                Support</span>
                        </div>
                        <h3 class="font-serif text-2xl font-bold text-white sm:text-3xl">
                            Still Have a Question About Your Stay or GST Invoice?
                        </h3>
                        <p class="mt-1.5 text-sm text-alabaster/80">
                            Our Kolkata front desk responds within minutes for medical family coordination, corporate
                            GST billing, and group room holds.
                        </p>
                    </div>

                    <div class="flex flex-wrap gap-3">
                        <a href="{{ route('contact') }}" wire:navigate data-magnetic
                            class="btn-aurora-gold bh-btn-shine rounded-full px-7 py-3.5 text-xs font-bold uppercase tracking-widest shadow-xl">
                            Message 24×7 Desk &rarr;
                        </a>
                        <a href="{{ route('book') }}" wire:navigate
                            class="rounded-full border border-white/25 bg-white/10 px-6 py-3.5 text-xs font-bold uppercase tracking-widest text-white transition hover:bg-white/20">
                            Reserve Live Stay
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>
