@component('layouts.public', ['title' => 'Continue with Google | HCN Hospitality'])
    @php
        $ticket = $mobileTicket ?? request()->query('mobile_ticket', '');
    @endphp
    <div class="min-h-[78vh] pt-32 pb-20">
        <div class="mx-auto max-w-lg px-4">
            <div class="glass-card rounded-3xl p-8 shadow-2xl">
                <span class="rounded-full bg-indigo-500/10 px-3 py-1 text-[10px] font-bold uppercase tracking-[0.22em] text-indigo-700">
                    Google Identity Bridge (Local Sandbox Mode)
                </span>
                <h1 class="mt-3 font-serif text-3xl font-semibold text-obsidian">Continue with Google</h1>
                <p class="mt-2 text-xs leading-relaxed text-obsidian/70">
                    Live Google OAuth client keys (<code class="font-mono">GOOGLE_CLIENT_ID</code> &amp; <code class="font-mono">GOOGLE_CLIENT_SECRET</code>) are not configured yet. Choose a verified test profile below, or enter your live keys in Admin Control Centre &rarr; Notifications &amp; Settings.
                </p>

                <div class="mt-6 space-y-3">
                    <form method="POST" action="{{ route('auth.google.sandbox') }}">
                        @csrf
                        @if($ticket !== '')
                            <input type="hidden" name="mobile_ticket" value="{{ $ticket }}">
                        @endif
                        <input type="hidden" name="name" value="Rohan Chatterjee">
                        <input type="hidden" name="email" value="rohan.google@example.com">
                        <input type="hidden" name="sub" value="google-oauth2-rohan-1001">
                        <button type="submit" class="flex w-full items-center justify-between rounded-2xl border border-sandstone bg-alabaster/70 px-4 py-3 text-left transition hover:border-aurora-indigo hover:bg-white">
                            <div>
                                <div class="text-sm font-semibold text-obsidian">Rohan Chatterjee</div>
                                <div class="text-xs text-obsidian/60">rohan.google@example.com · New Google Guest</div>
                            </div>
                            <span class="text-xs font-bold text-aurora-indigo">Continue &rarr;</span>
                        </button>
                    </form>

                    <form method="POST" action="{{ route('auth.google.sandbox') }}">
                        @csrf
                        @if($ticket !== '')
                            <input type="hidden" name="mobile_ticket" value="{{ $ticket }}">
                        @endif
                        <input type="hidden" name="name" value="Dr. Indranil Mukherjee">
                        <input type="hidden" name="email" value="indranil.m@example.com">
                        <input type="hidden" name="sub" value="google-oauth2-indranil-1002">
                        <button type="submit" class="flex w-full items-center justify-between rounded-2xl border border-sandstone bg-alabaster/70 px-4 py-3 text-left transition hover:border-emerald-deep hover:bg-white">
                            <div>
                                <div class="text-sm font-semibold text-obsidian">Dr. Indranil Mukherjee</div>
                                <div class="text-xs text-obsidian/60">indranil.m@example.com · Linked Seeded Guest Bookings</div>
                            </div>
                            <span class="text-xs font-bold text-emerald-deep">Continue &rarr;</span>
                        </button>
                    </form>
                </div>

                <form method="POST" action="{{ route('auth.google.sandbox') }}" class="mt-6 space-y-3 border-t border-sandstone pt-5">
                    @csrf
                    @if($ticket !== '')
                        <input type="hidden" name="mobile_ticket" value="{{ $ticket }}">
                    @endif
                    <div class="text-xs font-semibold uppercase tracking-wider text-obsidian/65">Or Sign In With Custom Google Email</div>
                    <input type="text" name="name" placeholder="Full Name" required class="w-full rounded-xl border border-sandstone bg-white px-4 py-2.5 text-sm">
                    <input type="email" name="email" placeholder="you@gmail.com" required class="w-full rounded-xl border border-sandstone bg-white px-4 py-2.5 text-sm">
                    <button type="submit" class="btn-aurora w-full rounded-full px-6 py-3 text-xs font-semibold uppercase tracking-widest">
                        Authorize &amp; Continue with Google
                    </button>
                </form>

                <details class="mt-5 rounded-2xl border border-sandstone/80 bg-linen/70 p-3.5 text-xs text-obsidian/75">
                    <summary class="cursor-pointer font-semibold text-obsidian">Ready to go live with real Google OAuth?</summary>
                    <p class="mt-2 leading-relaxed">
                        Add this exact Authorized Redirect URI in Google Cloud Console:
                    </p>
                    <code class="mt-1.5 block break-all rounded-lg bg-white px-2.5 py-1.5 font-mono text-[11px] text-indigo-800">{{ request()->getSchemeAndHttpHost() }}/auth/google/callback</code>
                    <p class="mt-2">
                        Then configure keys in <a href="{{ route('admin.notifications') }}" wire:navigate class="font-semibold text-emerald-deep underline">Admin &rarr; Notifications &amp; Settings</a> or in <code class="font-mono">.env</code>.
                    </p>
                </details>

                <div class="mt-5 text-center text-xs">
                    <a href="{{ route('guest.login') }}" wire:navigate class="font-semibold text-obsidian/70 hover:text-brass">&larr; Back to Guest Sign In</a>
                </div>
            </div>
        </div>
    </div>
@endcomponent
