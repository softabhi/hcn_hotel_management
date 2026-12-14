<div class="min-h-screen pt-28 pb-20">
    <div class="mx-auto grid max-w-5xl gap-10 px-4 sm:px-6 lg:grid-cols-12">
        <div class="lg:col-span-6">
            <div class="glass-card rounded-3xl p-8 shadow-xl sm:p-10">
                <span class="rounded-full bg-emerald-500/10 px-3 py-1 text-[10px] font-bold uppercase tracking-[0.22em] text-emerald-deep">
                    HCN Guest Sanctuary Portal
                </span>
                <h1 class="mt-3 font-serif text-4xl font-semibold text-obsidian">Sign In to Your Stays</h1>
                <p class="mt-2 text-sm text-obsidian/70">
                    View upcoming reservations, settle folio bills online, and download itemized GST tax invoices.
                </p>

                @if($statusNotice)
                    <div class="mt-4 rounded-2xl border border-rose-500/25 bg-rose-50 px-4 py-3 text-xs font-medium text-rose-700">
                        {{ $statusNotice }}
                    </div>
                @endif

                <div class="mt-6">
                    <a href="{{ route('auth.google.redirect') }}" class="flex w-full items-center justify-center gap-3 rounded-full border border-sandstone bg-white px-5 py-3 text-xs font-semibold uppercase tracking-wider text-obsidian shadow-sm transition hover:border-aurora-indigo hover:bg-alabaster">
                        <svg class="h-4 w-4" viewBox="0 0 24 24" aria-hidden="true">
                            <path fill="#4285F4" d="M23.745 12.27c0-.7-.06-1.4-.19-2.07H12v4.51h6.6c-.29 1.52-1.14 2.82-2.4 3.68v3.05h3.88c2.27-2.09 3.665-5.17 3.665-9.17Z"/>
                            <path fill="#34A853" d="M12 24c3.24 0 5.95-1.08 7.93-2.91l-3.88-3.05c-1.08.72-2.45 1.16-4.05 1.16-3.12 0-5.77-2.11-6.72-4.96H1.29v3.14C3.26 21.3 7.37 24 12 24Z"/>
                            <path fill="#FBBC05" d="M5.28 14.24c-.24-.72-.38-1.49-.38-2.24s.14-1.52.38-2.24V6.62H1.29C.47 8.24 0 10.06 0 12s.47 3.76 1.29 5.38l3.99-3.14Z"/>
                            <path fill="#EA4335" d="M12 4.75c1.77 0 3.35.61 4.6 1.8l3.42-3.42C17.95 1.19 15.24 0 12 0 7.37 0 3.26 2.7 1.29 6.62l3.99 3.14c.95-2.85 3.6-4.96 6.72-4.96Z"/>
                        </svg>
                        <span>Continue with Google</span>
                    </a>
                </div>

                <div class="my-6 flex items-center gap-3 text-[11px] uppercase tracking-widest text-obsidian/45">
                    <span class="h-px flex-1 bg-sandstone"></span>
                    <span>Or Email / Phone + Password</span>
                    <span class="h-px flex-1 bg-sandstone"></span>
                </div>

                <form wire:submit="authenticate" class="space-y-4">
                    <div>
                        <label for="guestIdentifier" class="block text-xs font-semibold uppercase tracking-wider text-obsidian/70">Email Address or Phone Number</label>
                        <input id="guestIdentifier" type="text" wire:model="identifier" required placeholder="e.g. indranil.m@example.com or +919830199001" class="mt-1.5 w-full rounded-xl border border-sandstone bg-alabaster/50 px-4 py-3 text-sm focus:border-aurora-indigo focus:outline-none">
                        @error('identifier') <p class="mt-1.5 text-xs font-medium text-rose-600">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <div class="flex items-center justify-between">
                            <label for="guestPassword" class="block text-xs font-semibold uppercase tracking-wider text-obsidian/70">Password</label>
                            <a href="{{ route('password.request') }}" wire:navigate class="text-xs font-medium text-aurora-indigo hover:underline">Forgot password?</a>
                        </div>
                        <input id="guestPassword" type="password" wire:model="password" required class="mt-1.5 w-full rounded-xl border border-sandstone bg-alabaster/50 px-4 py-3 text-sm focus:border-aurora-indigo focus:outline-none">
                        @error('password') <p class="mt-1.5 text-xs font-medium text-rose-600">{{ $message }}</p> @enderror
                    </div>

                    <label class="flex items-center gap-2.5 text-xs text-obsidian/75">
                        <input type="checkbox" wire:model="remember" class="rounded border-sandstone text-emerald-deep focus:ring-aurora-indigo">
                        <span>Keep me signed in on this browser</span>
                    </label>

                    <button type="submit" class="btn-aurora w-full rounded-full px-6 py-3.5 text-xs font-semibold uppercase tracking-[0.2em]">
                        <span wire:loading.remove wire:target="authenticate">Sign In to My Stays &rarr;</span>
                        <span wire:loading wire:target="authenticate">Verifying Account…</span>
                    </button>
                </form>

                <div class="mt-6 flex flex-wrap items-center justify-between gap-2 border-t border-sandstone/70 pt-5 text-xs">
                    <span class="text-obsidian/65">New to HCN Kolkata?</span>
                    <a href="{{ route('register') }}" wire:navigate class="font-bold text-emerald-deep hover:underline">Create Verified Guest Account &rarr;</a>
                </div>
            </div>
        </div>

        <div class="lg:col-span-6">
            <div class="aurora-hero-mesh rounded-3xl border border-white/15 p-8 text-alabaster shadow-2xl sm:p-10">
                <span class="rounded-full border border-brass/40 bg-brass/15 px-3 py-1 text-[10px] font-semibold uppercase tracking-[0.22em] text-brass-light">
                    Guest Portal Highlights &amp; Demo Sign In
                </span>
                <h2 class="mt-4 font-serif text-3xl font-semibold">Instant Stays, Folios &amp; Online Bill Settlement</h2>
                <p class="mt-2 text-xs leading-relaxed text-alabaster/75">
                    Every guest account synchronizes automatically across our Web Portal and the HCN Hospitality Flutter App — including pre-verified email security, GSTIN corporate billing, and one-tap bill payment.
                </p>

                <div class="mt-6 space-y-3">
                    <button type="button" wire:click="fillDemoGuest('indranil.m@example.com')" class="flex w-full items-center justify-between rounded-2xl border border-white/15 bg-white/5 px-4 py-3 text-left transition hover:border-brass/50 hover:bg-white/10">
                        <div>
                            <div class="text-sm font-semibold text-alabaster">Dr. Indranil Mukherjee (Email Login)</div>
                            <div class="text-[11px] text-alabaster/65">indranil.m@example.com · Checked-In Booking &amp; GST Invoice</div>
                        </div>
                        <span class="font-mono text-xs text-brass-light">Autofill &rarr;</span>
                    </button>

                    <button type="button" wire:click="fillDemoGuest('+919903155443')" class="flex w-full items-center justify-between rounded-2xl border border-white/15 bg-white/5 px-4 py-3 text-left transition hover:border-emerald-400/50 hover:bg-white/10">
                        <div>
                            <div class="text-sm font-semibold text-alabaster">Kabir Sengupta (Phone Login)</div>
                            <div class="text-[11px] text-alabaster/65">+919903155443 · Salt Lake Hostel Pod with Balance Due</div>
                        </div>
                        <span class="font-mono text-xs text-emerald-300">Autofill &rarr;</span>
                    </button>
                </div>

                <div class="mt-6 rounded-2xl border border-white/10 bg-white/5 p-4 text-xs text-alabaster/75">
                    Demo guest password: <code class="rounded bg-white/10 px-2 py-0.5 font-mono text-brass-light">Password@123!</code>
                    <div class="mt-2">
                        Property staff or admin? <a href="{{ route('login') }}" wire:navigate class="font-semibold text-brass-light underline">Go to Staff Control Centre &rarr;</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
