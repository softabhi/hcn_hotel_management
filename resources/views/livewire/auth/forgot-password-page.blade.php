<div class="min-h-[80vh] pt-32 pb-20">
    <div class="mx-auto max-w-md px-4">
        <div class="glass-card rounded-3xl p-8 shadow-2xl">
            <span class="rounded-full bg-indigo-500/10 px-3 py-1 text-[10px] font-bold uppercase tracking-[0.22em] text-indigo-700">Account Recovery</span>
            <h1 class="mt-3 font-serif text-3xl font-semibold text-obsidian">Reset Password</h1>
            <p class="mt-2 text-sm text-obsidian/70">
                @if($step === 1)
                    Enter your registered email or phone number to receive a 6-digit password reset security code.
                @else
                    Enter the 6-digit code from your email and choose your new password.
                @endif
            </p>

            @if($statusMessage)
                <div class="mt-5 rounded-2xl border border-emerald-deep/20 bg-emerald-50 p-4 text-xs font-medium text-emerald-deep">
                    {{ $statusMessage }}
                </div>
            @endif

            @if($step === 1)
                <form wire:submit="sendResetLink" class="mt-6 space-y-4">
                    <div>
                        <label for="resetEmail" class="block text-xs font-semibold uppercase tracking-wider text-obsidian/70">Email or Phone Number</label>
                        <input id="resetEmail" type="text" wire:model="email" required class="mt-1.5 w-full rounded-xl border border-sandstone bg-alabaster/60 px-4 py-3 text-sm">
                        @error('email') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                    </div>
                    <button type="submit" class="btn-aurora w-full rounded-full px-6 py-3 text-xs font-semibold uppercase tracking-widest">
                        Send 6-Digit Reset Code &rarr;
                    </button>
                </form>
            @else
                <form wire:submit="completeReset" class="mt-6 space-y-4">
                    <div>
                        <label for="resetConfirmEmail" class="block text-xs font-semibold uppercase tracking-wider text-obsidian/70">Email Address</label>
                        <input id="resetConfirmEmail" type="email" wire:model="email" required class="mt-1.5 w-full rounded-xl border border-sandstone bg-alabaster/60 px-4 py-2.5 text-sm">
                        @error('email') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label for="resetOtp" class="block text-xs font-semibold uppercase tracking-wider text-obsidian/70">6-Digit OTP Code</label>
                        <input id="resetOtp" type="text" wire:model="otp" maxlength="6" required placeholder="000000" class="mt-1.5 w-full rounded-xl border border-sandstone bg-alabaster/60 px-4 py-2.5 text-center font-mono text-lg font-bold tracking-[0.35em]">
                        @error('otp') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label for="newPass" class="block text-xs font-semibold uppercase tracking-wider text-obsidian/70">New Password</label>
                        <input id="newPass" type="password" wire:model="password" required class="mt-1.5 w-full rounded-xl border border-sandstone bg-alabaster/60 px-4 py-2.5 text-sm">
                        @error('password') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label for="newPassConfirm" class="block text-xs font-semibold uppercase tracking-wider text-obsidian/70">Confirm New Password</label>
                        <input id="newPassConfirm" type="password" wire:model="password_confirmation" required class="mt-1.5 w-full rounded-xl border border-sandstone bg-alabaster/60 px-4 py-2.5 text-sm">
                    </div>
                    <button type="submit" class="btn-aurora w-full rounded-full px-6 py-3 text-xs font-semibold uppercase tracking-widest">
                        Update Password &rarr;
                    </button>
                </form>
            @endif

            <div class="mt-6 flex items-center justify-between text-xs">
                <a href="{{ route('guest.login') }}" wire:navigate class="font-semibold text-brass hover:underline">&larr; Guest Sign In</a>
                <a href="{{ route('login') }}" wire:navigate class="font-semibold text-obsidian/65 hover:text-obsidian">Staff Sign In</a>
            </div>
        </div>
    </div>
</div>
