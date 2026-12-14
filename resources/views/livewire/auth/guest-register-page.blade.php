<div class="min-h-screen pt-28 pb-20">
    <div class="mx-auto max-w-xl px-4">
        <div class="glass-card rounded-3xl p-8 shadow-2xl sm:p-10">
            <span class="rounded-full bg-indigo-500/10 px-3 py-1 text-[10px] font-bold uppercase tracking-[0.22em] text-indigo-700">
                Mandatory Email Confirmation
            </span>
            <h1 class="mt-3 font-serif text-4xl font-semibold text-obsidian">Create Guest Account</h1>
            <p class="mt-2 text-sm text-obsidian/70">
                Sign up with Google for instant confirmation, or register manually below and verify your email via our 6-digit security code.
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
                <p class="mt-2 text-center text-[11px] text-obsidian/55">Instant sign-up &amp; verified account — no 6-digit email OTP required</p>
            </div>

            <div class="my-6 flex items-center gap-3 text-[11px] uppercase tracking-widest text-obsidian/45">
                <span class="h-px flex-1 bg-sandstone"></span>
                <span>Or Register Manually (Email Verification Required)</span>
                <span class="h-px flex-1 bg-sandstone"></span>
            </div>

            <form wire:submit="register" class="space-y-4">
                <div>
                    <label for="regName" class="block text-xs font-semibold uppercase tracking-wider text-obsidian/70">Full Name</label>
                    <input id="regName" type="text" wire:model="name" required class="mt-1.5 w-full rounded-xl border border-sandstone bg-alabaster/60 px-4 py-2.5 text-sm">
                    @error('name') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                </div>

                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <label for="regEmail" class="block text-xs font-semibold uppercase tracking-wider text-obsidian/70">Email Address</label>
                        <input id="regEmail" type="email" wire:model="email" required class="mt-1.5 w-full rounded-xl border border-sandstone bg-alabaster/60 px-4 py-2.5 text-sm">
                        @error('email') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label for="regPhone" class="block text-xs font-semibold uppercase tracking-wider text-obsidian/70">Mobile Phone (+91)</label>
                        <input id="regPhone" type="text" wire:model="phone" required placeholder="+91 98300 11223" class="mt-1.5 w-full rounded-xl border border-sandstone bg-alabaster/60 px-4 py-2.5 text-sm">
                        @error('phone') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                    </div>
                </div>

                <div>
                    <label for="regState" class="block text-xs font-semibold uppercase tracking-wider text-obsidian/70">Billing State (For GST CGST/SGST vs IGST)</label>
                    <input id="regState" type="text" wire:model="state" required class="mt-1.5 w-full rounded-xl border border-sandstone bg-alabaster/60 px-4 py-2.5 text-sm">
                    @error('state') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                </div>

                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <label for="regPassword" class="block text-xs font-semibold uppercase tracking-wider text-obsidian/70">Password (min 8 chars)</label>
                        <input id="regPassword" type="password" wire:model="password" required class="mt-1.5 w-full rounded-xl border border-sandstone bg-alabaster/60 px-4 py-2.5 text-sm">
                        @error('password') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label for="regPasswordConfirm" class="block text-xs font-semibold uppercase tracking-wider text-obsidian/70">Confirm Password</label>
                        <input id="regPasswordConfirm" type="password" wire:model="password_confirmation" required class="mt-1.5 w-full rounded-xl border border-sandstone bg-alabaster/60 px-4 py-2.5 text-sm">
                    </div>
                </div>

                <label class="flex items-center gap-2.5 rounded-2xl border border-sandstone bg-alabaster/50 p-3 text-xs text-obsidian/75">
                    <input type="checkbox" wire:model="whatsappConsent" class="rounded border-sandstone text-emerald-deep">
                    <span>Receive WhatsApp check-in guides, reservation alerts &amp; payment confirmations</span>
                </label>

                <button type="submit" class="btn-aurora w-full rounded-full px-6 py-3.5 text-xs font-semibold uppercase tracking-[0.2em]">
                    <span wire:loading.remove wire:target="register">Create Account &amp; Send Verification Email &rarr;</span>
                    <span wire:loading wire:target="register">Creating Account &amp; Sending Code…</span>
                </button>
            </form>

            <div class="mt-6 text-center text-xs text-obsidian/70">
                Already verified your account?
                <a href="{{ route('guest.login') }}" wire:navigate class="font-bold text-aurora-indigo hover:underline">Sign In Here &rarr;</a>
            </div>
        </div>
    </div>
</div>
