<div class="min-h-screen pt-28 pb-20">
    <div class="mx-auto grid max-w-5xl gap-10 px-4 sm:px-6 lg:grid-cols-12">
        <div class="lg:col-span-6">
            <div class="glass-card rounded-3xl p-8 shadow-xl sm:p-10">
                <span class="text-xs font-semibold uppercase tracking-[0.24em] text-brass">HCN Hospitality OS</span>
                <h1 class="mt-2 font-serif text-4xl font-semibold text-obsidian">Staff & Owner Control Centre</h1>
                <p class="mt-2 text-sm text-obsidian/65">Sign in with your property-scoped or organization account. Multi-property permissions and audit logs are enforced server-side.</p>

                <div class="mt-6">
                    <a href="<?php echo e(route('auth.google.redirect')); ?>" class="flex w-full items-center justify-center gap-3 rounded-full border border-sandstone bg-white px-5 py-2.5 text-xs font-semibold uppercase tracking-wider text-obsidian shadow-sm transition hover:border-aurora-indigo hover:bg-alabaster">
                        <svg class="h-4 w-4" viewBox="0 0 24 24" aria-hidden="true">
                            <path fill="#4285F4" d="M23.745 12.27c0-.7-.06-1.4-.19-2.07H12v4.51h6.6c-.29 1.52-1.14 2.82-2.4 3.68v3.05h3.88c2.27-2.09 3.665-5.17 3.665-9.17Z"/>
                            <path fill="#34A853" d="M12 24c3.24 0 5.95-1.08 7.93-2.91l-3.88-3.05c-1.08.72-2.45 1.16-4.05 1.16-3.12 0-5.77-2.11-6.72-4.96H1.29v3.14C3.26 21.3 7.37 24 12 24Z"/>
                            <path fill="#FBBC05" d="M5.28 14.24c-.24-.72-.38-1.49-.38-2.24s.14-1.52.38-2.24V6.62H1.29C.47 8.24 0 10.06 0 12s.47 3.76 1.29 5.38l3.99-3.14Z"/>
                            <path fill="#EA4335" d="M12 4.75c1.77 0 3.35.61 4.6 1.8l3.42-3.42C17.95 1.19 15.24 0 12 0 7.37 0 3.26 2.7 1.29 6.62l3.99 3.14c.95-2.85 3.6-4.96 6.72-4.96Z"/>
                        </svg>
                        <span>Continue with Google (Verified Staff Email)</span>
                    </a>
                </div>

                <form wire:submit="authenticate" class="mt-6 space-y-5">
                    <div>
                        <label for="email" class="block text-xs font-semibold uppercase tracking-wider text-obsidian/70">Work Email or Registered Phone</label>
                        <input id="email" type="text" wire:model="email" required autocomplete="username" placeholder="email@example.com or +919830010001" class="mt-1.5 w-full rounded-xl border border-sandstone bg-alabaster/50 px-4 py-3 text-sm focus:border-brass focus:outline-none focus:ring-2 focus:ring-brass/25">
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <p class="mt-1.5 text-xs font-medium text-rose-600"><?php echo e($message); ?></p> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </div>

                    <div>
                        <div class="flex items-center justify-between">
                            <label for="password" class="block text-xs font-semibold uppercase tracking-wider text-obsidian/70">Password</label>
                            <a href="<?php echo e(route('password.request')); ?>" wire:navigate class="text-xs font-medium text-brass hover:underline">Forgot password?</a>
                        </div>
                        <input id="password" type="password" wire:model="password" required autocomplete="current-password" class="mt-1.5 w-full rounded-xl border border-sandstone bg-alabaster/50 px-4 py-3 text-sm focus:border-brass focus:outline-none focus:ring-2 focus:ring-brass/25">
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['password'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <p class="mt-1.5 text-xs font-medium text-rose-600"><?php echo e($message); ?></p> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </div>

                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($requiresMfa): ?>
                        <div class="rounded-2xl border border-brass/40 bg-stone-warm/60 p-4">
                            <label for="mfaCode" class="block text-xs font-semibold uppercase tracking-wider text-obsidian">Two-Factor Authentication Code</label>
                            <input id="mfaCode" type="text" wire:model="mfaCode" placeholder="6-digit code or recovery token" class="mt-1.5 w-full rounded-xl border border-sandstone bg-white px-4 py-2.5 font-mono text-sm">
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['mfaCode'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <p class="mt-1 text-xs text-rose-600"><?php echo e($message); ?></p> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </div>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                    <label class="flex items-center gap-2.5 text-xs text-obsidian/75">
                        <input type="checkbox" wire:model="remember" class="rounded border-sandstone text-emerald-deep focus:ring-brass">
                        <span>Keep this device signed in securely</span>
                    </label>

                    <button type="submit" class="btn-aurora w-full rounded-full px-6 py-3.5 text-xs font-semibold uppercase tracking-[0.2em] text-alabaster">
                        <span wire:loading.remove wire:target="authenticate">Sign In to Control Centre</span>
                        <span wire:loading wire:target="authenticate">Verifying Scope & Credentials…</span>
                    </button>
                </form>

                <div class="mt-5 flex flex-wrap items-center justify-between gap-2 border-t border-sandstone/70 pt-4 text-xs">
                    <a href="<?php echo e(route('guest.login')); ?>" wire:navigate class="font-semibold text-emerald-deep hover:underline">Guest Portal Sign In / Google &rarr;</a>
                    <a href="<?php echo e(route('register')); ?>" wire:navigate class="font-semibold text-aurora-indigo hover:underline">Create Guest Account</a>
                </div>
            </div>
        </div>

        
        <div class="lg:col-span-6">
            <div class="aurora-hero-mesh rounded-3xl border border-white/15 p-8 text-alabaster shadow-2xl sm:p-10">
                <div class="flex items-center justify-between">
                    <span class="rounded-full border border-brass/40 bg-brass/15 px-3 py-1 text-[10px] font-semibold uppercase tracking-[0.22em] text-brass-light">
                        Seeded Evaluation Accounts (Non-Production)
                    </span>
                </div>
                <h2 class="mt-4 font-serif text-2xl font-semibold">Test Role-Based & Cross-Property Isolation</h2>
                <p class="mt-2 text-xs leading-relaxed text-alabaster/70">
                    Click any seeded role below to autofill credentials (password: <code class="rounded bg-white/10 px-1.5 py-0.5 font-mono text-brass-light">Password@123!</code>). Notice how managers only access their assigned property.
                </p>

                <div class="mt-6 grid gap-2.5 text-xs" data-js-list data-page-size="5" data-pager-key="login-demo-users">
                    <?php
                        $demoUsers = [
                            ['Super Admin / Owner', 'All 3 Properties (Global View)', 'owner@hcnguesthouse.com'],
                            ['Property Manager (Mukundapur)', 'HCN Guest House Mukundapur only', 'manager.mukundapur@hcnguesthouse.com'],
                            ['Kitchen Chef (Live KOT KDS)', 'Mukundapur Kitchen KOT Board only', 'kitchen.muk@hcnguesthouse.com'],
                            ['Restaurant & Room Steward (POS)', 'Running Table/Room Orders & Thermal Bill', 'steward.muk@hcnguesthouse.com'],
                            ['Security Guard (Gate & Parking)', 'Mukundapur Gatepass & Vehicle Desk only', 'guard.muk@hcnguesthouse.com'],
                            ['SEO & Digital Marketing Team', 'SEO, PageSpeed, Keyword Rank, Blog & Bulk Email', 'seo@hcnguesthouse.com'],
                            ['Hostel Manager (Salt Lake)', 'HCN Salt Lake Pods Hostel only', 'manager.saltlake@hcnguesthouse.com'],
                            ['Front Desk Reception', 'Mukundapur Check-in / Cash', 'frontdesk.muk@hcnguesthouse.com'],
                            ['Housekeeping Staff', 'Mukundapur (No Finance Access)', 'housekeeping.muk@hcnguesthouse.com'],
                            ['Group Accountant / Finance', 'All Properties Billing & GST', 'finance@hcnguesthouse.com'],
                            ['Maintenance Technician', 'Salt Lake Work Orders & OOO', 'maintenance.slk@hcnguesthouse.com'],
                            ['Read-Only Auditor', 'Audit Logs & Reports Only', 'auditor@hcnguesthouse.com'],
                        ];
                    ?>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $demoUsers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as [$roleName, $scopeDesc, $demoEmail]): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                        <button
                            type="button"
                            wire:click="fillDemo('<?php echo e($demoEmail); ?>')"
                            class="flex items-center justify-between rounded-xl border border-white/10 bg-white/5 px-4 py-2.5 text-left transition hover:border-brass/50 hover:bg-white/10"
                        >
                            <div>
                                <div class="font-semibold text-alabaster"><?php echo e($roleName); ?></div>
                                <div class="text-[11px] text-alabaster/60"><?php echo e($scopeDesc); ?></div>
                            </div>
                            <span class="font-mono text-[11px] text-brass-light">Autofill →</span>
                        </button>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>
<?php /**PATH C:\abhi_workspace\hcn_new1\hcn\resources\views/livewire/auth/login-page.blade.php ENDPATH**/ ?>