@component('layouts.public', ['title' => 'Google Sign-In Complete | HCN Hospitality'])
    <div class="min-h-[78vh] pt-32 pb-20">
        <div class="mx-auto max-w-lg px-4">
            <div class="glass-card rounded-3xl p-8 text-center shadow-2xl sm:p-10">
                <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-full bg-gradient-to-br from-aurora-emerald via-aurora-indigo to-brass text-white shadow-lg">
                    <svg class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M5 13l4 4L19 7" />
                    </svg>
                </div>

                <span class="mt-5 inline-block rounded-full bg-emerald-500/10 px-3 py-1 text-[10px] font-bold uppercase tracking-[0.22em] text-emerald-deep">
                    Google Sign-In Verified
                </span>
                <h1 class="mt-3 font-serif text-3xl font-semibold text-obsidian">Welcome, {{ $userName }}</h1>
                <p class="mt-2 text-sm leading-relaxed text-obsidian/70">
                    Your Google account (<span class="font-medium text-obsidian">{{ $userEmail }}</span>) is authenticated for the HCN Hospitality Mobile App. You may return to the app now.
                </p>

                <div class="mt-7 space-y-3">
                    <a href="hcnhospitality://auth/google-complete?ticket={{ urlencode($ticket) }}" class="btn-aurora inline-flex w-full items-center justify-center rounded-full px-6 py-3.5 text-xs font-semibold uppercase tracking-[0.2em]">
                        Open HCN Hospitality App &rarr;
                    </a>
                    <a href="{{ route('guest.portal') }}" wire:navigate class="inline-flex w-full items-center justify-center rounded-full border border-sandstone bg-white/80 px-6 py-3 text-xs font-semibold uppercase tracking-wider text-obsidian transition hover:border-aurora-indigo">
                        Continue on Web Guest Portal
                    </a>
                </div>
            </div>
        </div>
    </div>
@endcomponent
