<div class="min-h-[80vh] pt-32 pb-20">
    <div class="mx-auto max-w-md px-4">
        <div class="glass-card rounded-3xl p-8 shadow-2xl">
            <span class="rounded-full bg-emerald-500/10 px-3 py-1 text-[10px] font-bold uppercase tracking-[0.22em] text-emerald-deep">
                Email Confirmation Required
            </span>
            <h1 class="mt-3 font-serif text-3xl font-semibold text-obsidian">Verify Your Email</h1>
            <p class="mt-2 text-sm text-obsidian/70">
                Enter the 6-digit verification code sent to your inbox, or click the confirmation button inside that email to activate your HCN account.
            </p>

            @if($statusMessage)
                <div class="mt-5 rounded-2xl border border-emerald-deep/25 bg-emerald-50 p-4 text-xs font-medium text-emerald-deep">
                    {{ $statusMessage }}
                </div>
            @endif

            <form wire:submit="verifyCode" class="mt-6 space-y-4">
                <div>
                    <label for="verifyEmail" class="block text-xs font-semibold uppercase tracking-wider text-obsidian/70">Registered Email</label>
                    <input id="verifyEmail" type="email" wire:model="email" required class="mt-1.5 w-full rounded-xl border border-sandstone bg-alabaster/60 px-4 py-2.5 text-sm">
                    @error('email') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="verifyOtp" class="block text-xs font-semibold uppercase tracking-wider text-obsidian/70">6-Digit Verification Code</label>
                    <input id="verifyOtp" type="text" wire:model="otp" maxlength="6" inputmode="numeric" required placeholder="000000" class="mt-1.5 w-full rounded-xl border border-sandstone bg-alabaster/60 px-4 py-3 text-center font-mono text-xl font-bold tracking-[0.4em]">
                    @error('otp') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                </div>

                <button type="submit" class="btn-aurora w-full rounded-full px-6 py-3.5 text-xs font-semibold uppercase tracking-[0.2em]">
                    Confirm Account &amp; Sign In &rarr;
                </button>
            </form>

            <div class="mt-5 flex items-center justify-between text-xs">
                <button type="button" wire:click="resendOtp" class="font-semibold text-aurora-indigo hover:underline">
                    Resend 6-digit code
                </button>
                <a href="{{ route('guest.login') }}" wire:navigate class="text-obsidian/65 hover:text-obsidian">
                    Back to Sign In
                </a>
            </div>
        </div>
    </div>
</div>
