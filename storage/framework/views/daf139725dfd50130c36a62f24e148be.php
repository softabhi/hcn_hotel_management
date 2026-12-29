<?php
    $themeService = app(\App\Services\ThemeManagerService::class);
    $user = auth()->user();
    $adminOrgId = $user?->organization_id;
    $orgRecord = $adminOrgId
        ? \App\Models\Organization::query()->find($adminOrgId)
        : \App\Models\Organization::query()->first();
    $adminTheme = $themeService->getTheme($adminOrgId ?? $orgRecord?->id);
    $adminBrand = $adminTheme['brand'];
    $adminBrandTitle = trim((string) ($adminBrand['brand_title'] ?? ($orgRecord?->name ?? 'HCN PMS')));
    $adminSubtitle = trim((string) ($adminBrand['admin_subtitle'] ?? 'HCN PMS V1'));
    $bhLogoIcon = file_exists(public_path('images/logo_without_name_light.png'))
        ? asset('images/logo_without_name_light.png')
        : asset('images/logo_without_name_light.PNG');
    $adminLogoUrl = $bhLogoIcon;
    $adminFaviconUrl = $bhLogoIcon;
    $rawPageTitle = $title ?? "Control Centre | {$adminBrandTitle}";
    $resolvedPageTitle = str_replace(
        ['HCN Control Centre', 'HCN PMS'],
        [$adminBrandTitle . ' Control Centre', $adminBrandTitle],
        $rawPageTitle,
    );

    $context = app(\App\Services\PropertyContext::class);
    $activeProp = $user ? $context->activeProperty($user) : null;
    $isGlobalMode = $user && $activeProp === null && $user->hasGlobalPropertyScope();
    $isAdminOnly = (bool) $user?->isAdminOnly();
    $scopeCheckId = $activeProp?->id;
    $primaryRole = $user?->primaryRoleSlug($scopeCheckId);

    $failedNotifs =
        $user && $isAdminOnly
            ? \App\Models\NotificationLog::query()
                ->whereIn('property_id', $user->accessiblePropertyIds() ?: [0])
                ->where('status', 'failed')
                ->count()
            : 0;

    $modManager = app(\App\Services\ModuleManagerService::class);
    $diningModuleActive = $modManager->isActive(
        \App\Services\ModuleManagerService::MODULE_DINING_ACTIVITIES,
        $adminOrgId,
    );
    $parkingModuleActive = $modManager->isActive(
        \App\Services\ModuleManagerService::MODULE_PARKING_GATEPASS,
        $adminOrgId,
    );
    $hrmsModuleActive = $modManager->isActive(\App\Services\ModuleManagerService::MODULE_HRMS_PAYROLL, $adminOrgId);
    $indianPaymentsModuleActive = $modManager->isActive(
        \App\Services\ModuleManagerService::MODULE_INDIAN_PAYMENTS,
        $adminOrgId,
    );
    $smsWhatsappModuleActive = $modManager->isActive(
        \App\Services\ModuleManagerService::MODULE_SMS_WHATSAPP,
        $adminOrgId,
    );
    $seoBlogModuleActive = $modManager->isActive(\App\Services\ModuleManagerService::MODULE_SEO_BLOG, $adminOrgId);
    $bulkEmailModuleActive = $modManager->isActive(\App\Services\ModuleManagerService::MODULE_BULK_EMAIL, $adminOrgId);

    $canSeeOverview =
        $isAdminOnly ||
        in_array(
            $primaryRole,
            [
                \App\Enums\RoleSlug::PropertyManager->value,
                \App\Enums\RoleSlug::Auditor->value,
                \App\Enums\RoleSlug::FrontDesk->value,
                \App\Enums\RoleSlug::Accountant->value,
            ],
            true,
        );

    $canKitchenKot =
        $diningModuleActive &&
        ($isAdminOnly ||
            $user?->hasPermission('dining.kot', $scopeCheckId) ||
            $primaryRole === \App\Enums\RoleSlug::PropertyManager->value);
    $canStewardPos =
        $diningModuleActive &&
        ($isAdminOnly ||
            $user?->hasPermission('dining.pos', $scopeCheckId) ||
            in_array(
                $primaryRole,
                [\App\Enums\RoleSlug::PropertyManager->value, \App\Enums\RoleSlug::FrontDesk->value],
                true,
            ));
    $canDiningConsole =
        $diningModuleActive &&
        ($isAdminOnly ||
            $user?->hasPermission('dining.manage', $scopeCheckId) ||
            $primaryRole === \App\Enums\RoleSlug::PropertyManager->value);
    $canGuardDesk =
        $parkingModuleActive &&
        ($isAdminOnly ||
            $user?->hasPermission('security.gatepass', $scopeCheckId) ||
            in_array(
                $primaryRole,
                [\App\Enums\RoleSlug::PropertyManager->value, \App\Enums\RoleSlug::FrontDesk->value],
                true,
            ));
    $canHrms =
        $hrmsModuleActive &&
        ($isAdminOnly ||
            $user?->hasPermission('staff.view', $scopeCheckId) ||
            $primaryRole === \App\Enums\RoleSlug::Accountant->value);
    $canSeoMarketing = $seoBlogModuleActive && ($isAdminOnly || $user?->hasPermission('seo.manage', $scopeCheckId));
    $canBulkEmail =
        $bulkEmailModuleActive &&
        ($isAdminOnly ||
            $user?->hasPermission('marketing.bulk_email', $scopeCheckId) ||
            $user?->hasPermission('seo.manage', $scopeCheckId));
    $showPropertySwitcher = $isAdminOnly;
?>
<!DOCTYPE html>
<html lang="<?php echo e(str_replace('_', '-', app()->getLocale())); ?>">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($adminFaviconUrl !== ''): ?>
        <link rel="icon" href="<?php echo e($adminFaviconUrl); ?>">
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
    <title><?php echo e($resolvedPageTitle); ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link id="hcn-dynamic-fonts" href="<?php echo e($themeService->googleFontsUrl($adminOrgId)); ?>" rel="stylesheet">
    <?php echo \Livewire\Mechanisms\FrontendAssets\FrontendAssets::styles(); ?>

    <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/js/app.js']); ?>
    <style id="hcn-dynamic-admin-theme">
        <?php echo $themeService->renderAdminCssVariables($adminOrgId); ?>

    </style>
</head>

<?php
    $quickJumpItems = [];
    if ($canSeeOverview) {
        $quickJumpItems[] = ['label' => 'Overview Dashboard', 'hint' => 'KPIs, arrivals, occupancy & dock', 'badge' => 'Core', 'url' => route('admin.dashboard')];
    }
    if ($user?->hasPermission('bookings.view', $scopeCheckId)) {
        $quickJumpItems[] = ['label' => 'Room & Bed Calendar (Tape Chart)', 'hint' => 'Interactive date matrix & quick lock', 'badge' => 'Desk', 'url' => route('admin.calendar')];
        $quickJumpItems[] = ['label' => 'Booking & Front Desk', 'hint' => 'Walk-ins, check-ins, check-outs & folios', 'badge' => 'Desk', 'url' => route('admin.bookings')];
    }
    if ($user?->hasPermission('crm.view', $scopeCheckId)) {
        $quickJumpItems[] = ['label' => 'Guest CRM & Merges', 'hint' => 'Guest profiles, KYC & duplicate merge', 'badge' => 'CRM', 'url' => route('admin.guests')];
    }
    if ($user?->hasPermission('inventory.view', $scopeCheckId)) {
        $quickJumpItems[] = ['label' => 'Rooms, Beds & Blocks', 'hint' => 'Physical inventory, room types & blocks', 'badge' => 'Units', 'url' => route('admin.inventory')];
    }
    if ($user?->hasPermission('rates.view', $scopeCheckId)) {
        $quickJumpItems[] = ['label' => 'Rates, Coupons & Taxes', 'hint' => 'Tariff plans, GST slabs & promo codes', 'badge' => 'Tariff', 'url' => route('admin.rates')];
    }
    if ($user?->hasPermission('finance.view', $scopeCheckId)) {
        $quickJumpItems[] = ['label' => 'Folios, GST Invoices & Cash', 'hint' => 'Invoices, credit notes, expenses & shifts', 'badge' => 'GST', 'url' => route('admin.finance')];
    }
    if ($user?->hasPermission('ops.view', $scopeCheckId)) {
        $quickJumpItems[] = ['label' => 'Housekeeping & Maintenance', 'hint' => 'Room cleaning queue & work orders', 'badge' => 'Ops', 'url' => route('admin.operations')];
    }
    if ($user?->hasPermission('reports.view', $scopeCheckId) || $user?->hasRoleSlug([\App\Enums\RoleSlug::PropertyManager->value])) {
        $quickJumpItems[] = ['label' => 'Owner Intelligence & Reports', 'hint' => 'Print PDF & export CSV registers', 'badge' => 'Reports', 'url' => route('admin.reports')];
    }
    if ($canStewardPos && \Illuminate\Support\Facades\Route::has('admin.steward-pos')) {
        $quickJumpItems[] = ['label' => 'Table & Room Order POS', 'hint' => 'Restaurant & room service billing', 'badge' => 'POS', 'url' => route('admin.steward-pos')];
    }
    if ($canKitchenKot && \Illuminate\Support\Facades\Route::has('admin.kitchen-kot')) {
        $quickJumpItems[] = ['label' => 'Live Kitchen KOT Display', 'hint' => 'Real-time kitchen order tickets', 'badge' => 'KDS', 'url' => route('admin.kitchen-kot')];
    }
    if ($canDiningConsole && \Illuminate\Support\Facades\Route::has('admin.dining-activities')) {
        $quickJumpItems[] = ['label' => 'Menu, Pool & Activities', 'hint' => 'F&B items, dining tables & pool passes', 'badge' => 'F&B', 'url' => route('admin.dining-activities')];
    }
    if ($canGuardDesk && \Illuminate\Support\Facades\Route::has('admin.guard-desk')) {
        $quickJumpItems[] = ['label' => 'Security & Gate Desk', 'hint' => 'Visitor entry, vehicles & gatepasses', 'badge' => 'Gate', 'url' => route('admin.guard-desk')];
    }
    if ($canHrms && \Illuminate\Support\Facades\Route::has('admin.hrms')) {
        $quickJumpItems[] = ['label' => 'Attendance & Payroll (HRMS)', 'hint' => 'Shifts, attendance & printable payslips', 'badge' => 'HRMS', 'url' => route('admin.hrms')];
    }
    if ($canSeoMarketing && \Illuminate\Support\Facades\Route::has('admin.seo-marketing')) {
        $quickJumpItems[] = ['label' => 'SEO, Blog & PageSpeed', 'hint' => 'Blog articles, meta tags & sitemap', 'badge' => 'SEO', 'url' => route('admin.seo-marketing')];
    }
    if ($canBulkEmail && \Illuminate\Support\Facades\Route::has('admin.bulk-email')) {
        $quickJumpItems[] = ['label' => 'Bulk Email & CSV Mailer', 'hint' => 'Guest campaigns & SMTP blasts', 'badge' => 'Mail', 'url' => route('admin.bulk-email')];
    }
    if ($isAdminOnly) {
        $quickJumpItems[] = ['label' => 'Properties & Gallery', 'hint' => 'Locations, amenities & photos', 'badge' => 'Admin', 'url' => route('admin.properties')];
        $quickJumpItems[] = ['label' => 'Staff, Roles & Access', 'hint' => 'RBAC permissions & team accounts', 'badge' => 'Admin', 'url' => route('admin.staff')];
        $quickJumpItems[] = ['label' => 'Website Content CMS', 'hint' => 'Hero banners, FAQs, pages & enquiries', 'badge' => 'CMS', 'url' => route('admin.cms')];
        $quickJumpItems[] = ['label' => 'Brand, Web & Flutter App Theme', 'hint' => 'Colors, logo & Flutter splash sync', 'badge' => 'Theme', 'url' => route('admin.theme')];
        $quickJumpItems[] = ['label' => 'System Modules & Google Reviews', 'hint' => 'Toggle add-ons & live Google Reviews API', 'badge' => 'Modules', 'url' => route('admin.modules')];
        $quickJumpItems[] = ['label' => 'Email Templates & Settings', 'hint' => 'SMTP, templates & delivery logs', 'badge' => 'System', 'url' => route('admin.notifications')];
        $quickJumpItems[] = ['label' => 'Audit Trail', 'hint' => 'Immutable security & operational log', 'badge' => 'Audit', 'url' => route('admin.audit')];
    }
    $quickJumpItems[] = ['label' => 'My Profile & Security', 'hint' => 'Avatar, password & active sessions', 'badge' => 'Account', 'url' => route('admin.profile')];
?>
<body class="aurora-canvas text-obsidian antialiased lg:flex lg:h-screen lg:flex-col lg:overflow-hidden"
    x-data="{
        sidebarOpen: false,
        cmdOpen: false,
        cmdQuery: '',
        isFullscreen: false,
        jumpItems: <?php echo \Illuminate\Support\Js::from($quickJumpItems)->toHtml() ?>,
        get filteredJumpItems() {
            const q = this.cmdQuery.trim().toLowerCase();
            if (!q) return this.jumpItems;
            return this.jumpItems.filter(i =>
                i.label.toLowerCase().includes(q) ||
                i.hint.toLowerCase().includes(q) ||
                i.badge.toLowerCase().includes(q)
            );
        },
        toggleFullscreen() {
            if (!document.fullscreenElement) {
                document.documentElement.requestFullscreen?.().then(() => {
                    this.isFullscreen = true;
                    window.hcnToast?.({ type: 'info', title: 'Workspace Expanded', message: 'Entered fullscreen command mode (press Esc to exit).' });
                }).catch(() => {});
            } else {
                document.exitFullscreen?.().then(() => {
                    this.isFullscreen = false;
                }).catch(() => {});
            }
        }
    }"
    @keydown.window.ctrl.k.prevent="cmdOpen = !cmdOpen; if (cmdOpen) $nextTick(() => $refs.cmdInput?.focus())"
    @keydown.window.meta.k.prevent="cmdOpen = !cmdOpen; if (cmdOpen) $nextTick(() => $refs.cmdInput?.focus())"
    @keydown.window.escape="cmdOpen = false">

    
    <?php echo $__env->make('partials.toast-notifications', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

    
    <div id="hcn-cmd-modal" x-show="cmdOpen" x-cloak style="display: none;"
        class="no-print print:hidden fixed inset-0 z-[9990] flex items-start justify-center bg-midnight/65 p-4 pt-16 backdrop-blur-md sm:pt-24"
        @click.self="cmdOpen = false">
        <div class="w-full max-w-xl overflow-hidden rounded-3xl border border-white/20 bg-[#0B1222]/95 text-alabaster shadow-2xl ring-1 ring-sky-400/20"
            @click.stop>
            <div class="flex items-center gap-3 border-b border-white/10 px-4 py-3.5">
                <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-xl bg-gradient-to-br from-[#0052CC] to-[#FF8A00] text-xs font-bold text-white shadow-sm">⚡</span>
                <input x-ref="cmdInput" x-model="cmdQuery" type="search"
                    placeholder="Type any module, tool, report, POS, theme, guest..."
                    class="w-full bg-transparent text-sm text-white placeholder:text-slate-400 focus:outline-none">
                <button type="button" @click="cmdOpen = false"
                    class="rounded-lg border border-white/15 bg-white/5 px-2 py-1 font-mono text-[10px] text-slate-300 hover:bg-white/15">ESC</button>
            </div>
            <div class="max-h-[60vh] divide-y divide-white/[0.06] overflow-y-auto p-2">
                <template x-for="item in filteredJumpItems" :key="item.url">
                    <a :href="item.url" wire:navigate @click="cmdOpen = false"
                        class="group flex items-center justify-between gap-3 rounded-2xl px-3.5 py-2.5 transition hover:bg-white/[0.09]">
                        <div class="min-w-0">
                            <p class="truncate text-xs font-bold text-white group-hover:text-sky-300" x-text="item.label"></p>
                            <p class="truncate text-[11px] text-slate-400" x-text="item.hint"></p>
                        </div>
                        <span class="shrink-0 rounded-full border border-sky-400/30 bg-sky-500/15 px-2.5 py-0.5 font-mono text-[10px] font-bold uppercase text-sky-300" x-text="item.badge"></span>
                    </a>
                </template>
                <div x-show="filteredJumpItems.length === 0" class="px-4 py-8 text-center text-xs text-slate-400">
                    No matching workspace module found.
                </div>
            </div>
            <div class="flex items-center justify-between border-t border-white/10 bg-black/30 px-4 py-2 text-[10px] text-slate-400">
                <span>Tip: Press <strong class="font-mono text-slate-200">Ctrl + K</strong> anywhere to launch Quick Jump</span>
                <button type="button" @click="cmdOpen = false; window.hcnPrintPage ? window.hcnPrintPage() : window.print()"
                    class="font-semibold text-amber-300 hover:underline">🖨 Print Active Page</button>
            </div>
        </div>
    </div>

    
    <div class="no-print print:hidden pointer-events-none fixed inset-x-0 top-0 z-[70] h-[3px] bg-transparent">
        <div id="hcn-scroll-progress"
            class="h-full w-0 bg-gradient-to-r from-[#0052CC] via-aurora-emerald to-[#FF8A00] transition-[width] duration-150">
        </div>
    </div>

    
    <div
        class="no-print print:hidden shrink-0 <?php echo e($isGlobalMode ? 'admin-scope-banner-global border-b border-brass/30' : 'admin-scope-banner-property border-b border-white/15'); ?> px-4 py-1.5 text-xs font-medium">
        <div class="mx-auto flex max-w-[1680px] items-center justify-between gap-3">
            <div class="flex min-w-0 items-center gap-2.5">
                <span class="relative flex h-2 w-2 shrink-0">
                    <span
                        class="absolute inline-flex h-full w-full animate-ping rounded-full <?php echo e($isGlobalMode ? 'bg-brass-light' : 'bg-aurora-emerald'); ?> opacity-75"></span>
                    <span
                        class="relative inline-flex h-2 w-2 rounded-full <?php echo e($isGlobalMode ? 'bg-brass-light' : 'bg-aurora-emerald'); ?>"></span>
                </span>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($isGlobalMode): ?>
                    <span
                        class="truncate font-semibold uppercase tracking-[0.14em] sm:tracking-[0.18em]"><?php echo e(strtoupper($adminBrandTitle)); ?>

                        · ALL PROPERTIES CONSOLIDATED</span>
                <?php elseif($activeProp): ?>
                    <span class="truncate font-semibold uppercase tracking-[0.14em] sm:tracking-[0.18em]">PROPERTY SCOPE
                        · <?php echo e($activeProp->code); ?> — <?php echo e($activeProp->name); ?></span>
                <?php else: ?>
                    <span
                        class="truncate font-semibold uppercase tracking-[0.14em] sm:tracking-[0.18em]"><?php echo e(strtoupper($adminBrandTitle)); ?>

                        WORKSPACE</span>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </div>
            <div class="hidden items-center gap-4 text-[11px] opacity-90 sm:flex">
                <span>Role: <strong class="uppercase text-brass-light"><?php echo e($primaryRole); ?></strong></span>
                <a href="<?php echo e(route('home')); ?>" target="_blank"
                    class="rounded-full border border-white/20 bg-white/10 px-2.5 py-0.5 text-[10px] font-semibold uppercase tracking-wider transition hover:bg-white/20">
                    Live Public Website ↗
                </a>
            </div>
        </div>
    </div>

    
    <div class="admin-shell-wrap flex min-h-0 flex-1 lg:overflow-hidden">
        
        <div x-show="sidebarOpen" x-cloak style="display: none;" @click="sidebarOpen = false"
            class="no-print print:hidden fixed inset-0 z-40 bg-midnight/70 backdrop-blur-sm lg:hidden"></div>

        
        <aside :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full lg:translate-x-0'"
            class="admin-sidebar-shell fixed inset-y-0 left-0 z-50 flex w-72 flex-col border-r border-white/10 shadow-2xl transition-transform duration-300 lg:static lg:z-auto lg:h-full lg:shrink-0">
            
            <div class="flex shrink-0 items-center justify-between border-b border-white/10 px-5 py-4">
                <a href="<?php echo e(route($user ? $user->defaultLandingRouteName() : 'admin.dashboard')); ?>" wire:navigate
                    class="group flex items-center gap-3">
                    <span
                        class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-white p-1.5 shadow-lg ring-1 ring-white/25 transition-transform duration-300 group-hover:scale-105">
                        <img src="<?php echo e($adminLogoUrl); ?>" alt="<?php echo e($adminBrandTitle); ?>"
                            class="h-full w-full object-contain">
                    </span>
                    <div class="min-w-0">
                        <span
                            class="block truncate font-serif text-lg font-semibold leading-none"><?php echo e($adminBrandTitle); ?></span>
                        <span
                            class="mt-1 block truncate text-[10px] uppercase tracking-[0.22em] text-brass-light/80"><?php echo e($adminSubtitle); ?></span>
                    </div>
                </a>
                <button type="button" @click="sidebarOpen = false"
                    class="rounded-lg p-1.5 opacity-70 hover:bg-white/10 lg:hidden">✕</button>
            </div>

            
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($showPropertySwitcher): ?>
                <div class="shrink-0 border-b border-white/10 bg-white/[0.03] p-3.5">
                    <?php
$__split = function ($name, $params = []) {
    return [$name, $params];
};
[$__name, $__params] = $__split('admin.property-switcher');

$__keyOuter = $__key ?? null;

$__key = null;
$__componentSlots = [];

$__key ??= \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::generateKey('lw-2168437990-0', $__key);

$__html = app('livewire')->mount($__name, $__params, $__key, $__componentSlots);

echo $__html;

unset($__html);
unset($__key);
$__key = $__keyOuter;
unset($__keyOuter);
unset($__name);
unset($__params);
unset($__componentSlots);
unset($__split);
?>
                </div>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

            
            <nav aria-label="Control Centre Menu"
                class="custom-menu-slider min-h-0 flex-1 space-y-1 overflow-y-auto px-3 py-4 text-[13px] font-medium">
                <?php
                    $navLink = fn(bool $active): string => $active
                        ? 'admin-nav-link admin-nav-active'
                        : 'admin-nav-link opacity-80 border border-transparent hover:bg-white/[0.08] hover:opacity-100';
                ?>

                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($canSeeOverview): ?>
                    <a href="<?php echo e(route('admin.dashboard')); ?>" wire:navigate
                        class="flex items-center gap-3 rounded-xl px-3.5 py-2.5 transition <?php echo e($navLink(request()->routeIs('admin.dashboard'))); ?>">
                        <span
                            class="h-1.5 w-1.5 rounded-full <?php echo e(request()->routeIs('admin.dashboard') ? 'bg-aurora-emerald' : 'bg-white/30'); ?>"></span>
                        <span>Overview Dashboard</span>
                    </a>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($user?->hasPermission('bookings.view', $scopeCheckId)): ?>
                    <a href="<?php echo e(route('admin.calendar')); ?>" wire:navigate
                        class="flex items-center gap-3 rounded-xl px-3.5 py-2.5 transition <?php echo e($navLink(request()->routeIs('admin.calendar'))); ?>">
                        <span
                            class="h-1.5 w-1.5 rounded-full <?php echo e(request()->routeIs('admin.calendar') ? 'bg-aurora-indigo' : 'bg-white/30'); ?>"></span>
                        <span>Room Calendar</span>
                    </a>
                    <a href="<?php echo e(route('admin.bookings')); ?>" wire:navigate
                        class="flex items-center gap-3 rounded-xl px-3.5 py-2.5 transition <?php echo e($navLink(request()->routeIs('admin.bookings*'))); ?>">
                        <span
                            class="h-1.5 w-1.5 rounded-full <?php echo e(request()->routeIs('admin.bookings*') ? 'bg-brass-light' : 'bg-white/30'); ?>"></span>
                        <span>Booking &amp; Front Desk</span>
                    </a>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($user?->hasPermission('crm.view', $scopeCheckId)): ?>
                    <a href="<?php echo e(route('admin.guests')); ?>" wire:navigate
                        class="flex items-center gap-3 rounded-xl px-3.5 py-2.5 transition <?php echo e($navLink(request()->routeIs('admin.guests'))); ?>">
                        <span
                            class="h-1.5 w-1.5 rounded-full <?php echo e(request()->routeIs('admin.guests') ? 'bg-aurora-rose' : 'bg-white/30'); ?>"></span>
                        <span>Guest CRM &amp; Merges</span>
                    </a>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(
                    $user?->hasPermission('inventory.view', $scopeCheckId) &&
                        !in_array(
                            $primaryRole,
                            [
                                \App\Enums\RoleSlug::KitchenChef->value,
                                \App\Enums\RoleSlug::ServiceSteward->value,
                                \App\Enums\RoleSlug::SecurityGuard->value,
                                \App\Enums\RoleSlug::SeoMarketer->value,
                            ],
                            true)): ?>
                    <a href="<?php echo e(route('admin.inventory')); ?>" wire:navigate
                        class="flex items-center gap-3 rounded-xl px-3.5 py-2.5 transition <?php echo e($navLink(request()->routeIs('admin.inventory'))); ?>">
                        <span
                            class="h-1.5 w-1.5 rounded-full <?php echo e(request()->routeIs('admin.inventory') ? 'bg-aurora-teal' : 'bg-white/30'); ?>"></span>
                        <span>Rooms, Beds &amp; Blocks</span>
                    </a>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($user?->hasPermission('rates.view', $scopeCheckId)): ?>
                    <a href="<?php echo e(route('admin.rates')); ?>" wire:navigate
                        class="flex items-center gap-3 rounded-xl px-3.5 py-2.5 transition <?php echo e($navLink(request()->routeIs('admin.rates'))); ?>">
                        <span
                            class="h-1.5 w-1.5 rounded-full <?php echo e(request()->routeIs('admin.rates') ? 'bg-brass-light' : 'bg-white/30'); ?>"></span>
                        <span>Rates, Coupons &amp; Taxes</span>
                    </a>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($user?->hasPermission('finance.view', $scopeCheckId)): ?>
                    <a href="<?php echo e(route('admin.finance')); ?>" wire:navigate
                        class="flex items-center gap-3 rounded-xl px-3.5 py-2.5 transition <?php echo e($navLink(request()->routeIs('admin.finance'))); ?>">
                        <span
                            class="h-1.5 w-1.5 rounded-full <?php echo e(request()->routeIs('admin.finance') ? 'bg-aurora-emerald' : 'bg-white/30'); ?>"></span>
                        <span>Folios, GST Invoices &amp; Cash</span>
                    </a>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($user?->hasPermission('ops.view', $scopeCheckId)): ?>
                    <a href="<?php echo e(route('admin.operations')); ?>" wire:navigate
                        class="flex items-center gap-3 rounded-xl px-3.5 py-2.5 transition <?php echo e($navLink(request()->routeIs('admin.operations'))); ?>">
                        <span
                            class="h-1.5 w-1.5 rounded-full <?php echo e(request()->routeIs('admin.operations') ? 'bg-aurora-amber' : 'bg-white/30'); ?>"></span>
                        <span>Housekeeping &amp; Maintenance</span>
                    </a>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(
                    $user?->hasPermission('reports.view', $scopeCheckId) ||
                        $user?->hasRoleSlug([\App\Enums\RoleSlug::PropertyManager->value])): ?>
                    <a href="<?php echo e(route('admin.reports')); ?>" wire:navigate
                        class="flex items-center gap-3 rounded-xl px-3.5 py-2.5 transition <?php echo e($navLink(request()->routeIs('admin.reports'))); ?>">
                        <span
                            class="h-1.5 w-1.5 rounded-full <?php echo e(request()->routeIs('admin.reports') ? 'bg-aurora-indigo' : 'bg-white/30'); ?>"></span>
                        <span>Owner Intelligence &amp; KPIs</span>
                    </a>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($canStewardPos || $canKitchenKot || $canDiningConsole): ?>
                    <div class="my-3 border-t border-white/10 pt-3">
                        <p
                            class="px-3.5 pb-1.5 text-[10px] font-semibold uppercase tracking-[0.22em] text-emerald-300/80">
                            F&amp;B, POS &amp; Kitchen KOT</p>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($canStewardPos && \Illuminate\Support\Facades\Route::has('admin.steward-pos')): ?>
                            <a href="<?php echo e(route('admin.steward-pos')); ?>" wire:navigate
                                class="flex items-center justify-between rounded-xl px-3.5 py-2.5 transition <?php echo e($navLink(request()->routeIs('admin.steward-pos'))); ?>">
                                <span class="flex items-center gap-3">
                                    <span
                                        class="h-1.5 w-1.5 rounded-full <?php echo e(request()->routeIs('admin.steward-pos') ? 'bg-aurora-emerald' : 'bg-aurora-emerald/60'); ?>"></span>
                                    <span>Table &amp; Room Order POS</span>
                                </span>
                                <span
                                    class="rounded bg-emerald-500/20 px-1.5 py-0.5 text-[9px] font-bold uppercase text-emerald-300">POS</span>
                            </a>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($canKitchenKot && \Illuminate\Support\Facades\Route::has('admin.kitchen-kot')): ?>
                            <a href="<?php echo e(route('admin.kitchen-kot')); ?>" wire:navigate
                                class="flex items-center justify-between rounded-xl px-3.5 py-2.5 transition <?php echo e($navLink(request()->routeIs('admin.kitchen-kot'))); ?>">
                                <span class="flex items-center gap-3">
                                    <span
                                        class="h-1.5 w-1.5 rounded-full <?php echo e(request()->routeIs('admin.kitchen-kot') ? 'bg-aurora-amber' : 'bg-aurora-amber/70'); ?>"></span>
                                    <span>Live Kitchen KOT Display</span>
                                </span>
                                <span
                                    class="rounded bg-amber-500/25 px-1.5 py-0.5 text-[9px] font-bold uppercase text-amber-200">KDS</span>
                            </a>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($canDiningConsole && \Illuminate\Support\Facades\Route::has('admin.dining-activities')): ?>
                            <a href="<?php echo e(route('admin.dining-activities')); ?>" wire:navigate
                                class="flex items-center justify-between rounded-xl px-3.5 py-2.5 transition <?php echo e($navLink(request()->routeIs('admin.dining-activities'))); ?>">
                                <span class="flex items-center gap-3">
                                    <span
                                        class="h-1.5 w-1.5 rounded-full <?php echo e(request()->routeIs('admin.dining-activities') ? 'bg-aurora-teal' : 'bg-aurora-teal/60'); ?>"></span>
                                    <span>Menu, Pool &amp; Activities</span>
                                </span>
                                <span
                                    class="rounded bg-teal-500/20 px-1.5 py-0.5 text-[9px] font-bold uppercase text-teal-200">F&amp;B</span>
                            </a>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </div>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                
                

                
                

                
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($isAdminOnly): ?>
                    <div class="my-3 border-t border-white/10 pt-3">
                        <p
                            class="px-3.5 pb-1.5 text-[10px] font-semibold uppercase tracking-[0.22em] text-brass-light/70">
                            Administration (Admin Only)</p>
                        <a href="<?php echo e(route('admin.properties')); ?>" wire:navigate
                            class="flex items-center gap-3 rounded-xl px-3.5 py-2.5 transition <?php echo e($navLink(request()->routeIs('admin.properties'))); ?>">
                            <span class="h-1.5 w-1.5 rounded-full bg-white/30"></span>
                            <span>Properties &amp; Gallery</span>
                        </a>
                        <a href="<?php echo e(route('admin.staff')); ?>" wire:navigate
                            class="flex items-center gap-3 rounded-xl px-3.5 py-2.5 transition <?php echo e($navLink(request()->routeIs('admin.staff'))); ?>">
                            <span class="h-1.5 w-1.5 rounded-full bg-white/30"></span>
                            <span>Staff, Roles &amp; Access</span>
                        </a>
                        <a href="<?php echo e(route('admin.cms')); ?>" wire:navigate
                            class="flex items-center justify-between rounded-xl px-3.5 py-2.5 transition <?php echo e($navLink(request()->routeIs('admin.cms'))); ?>">
                            <span class="flex items-center gap-3">
                                <span
                                    class="h-1.5 w-1.5 rounded-full <?php echo e(request()->routeIs('admin.cms') ? 'bg-aurora-rose' : 'bg-aurora-rose/60'); ?>"></span>
                                <span>Website Content CMS</span>
                            </span>
                            <span
                                class="rounded bg-white/10 px-1.5 py-0.5 text-[9px] font-bold uppercase text-brass-light">Live</span>
                        </a>
                        <a href="<?php echo e(route('admin.theme')); ?>" wire:navigate
                            class="flex items-center justify-between rounded-xl px-3.5 py-2.5 transition <?php echo e($navLink(request()->routeIs('admin.theme'))); ?>">
                            <span class="flex items-center gap-3">
                                <span
                                    class="h-1.5 w-1.5 rounded-full <?php echo e(request()->routeIs('admin.theme') ? 'bg-brass-light' : 'bg-brass-light/70'); ?>"></span>
                                <span>Brand &amp; Theme</span>
                            </span>
                            <span
                                class="rounded bg-brass/25 px-1.5 py-0.5 text-[9px] font-bold uppercase text-brass-light">Web
                                + App</span>
                        </a>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($indianPaymentsModuleActive): ?>
                            <a href="<?php echo e(route('admin.payment-gateways')); ?>" wire:navigate
                                class="flex items-center justify-between rounded-xl px-3.5 py-2.5 transition <?php echo e($navLink(request()->routeIs('admin.payment-gateways'))); ?>">
                                <span class="flex items-center gap-3">
                                    <span
                                        class="h-1.5 w-1.5 rounded-full <?php echo e(request()->routeIs('admin.payment-gateways') ? 'bg-aurora-emerald' : 'bg-aurora-emerald/60'); ?>"></span>
                                    <span>Payment Gateways</span>
                                </span>
                                <span
                                    class="rounded bg-emerald-500/20 px-1.5 py-0.5 text-[9px] font-bold uppercase text-emerald-300">UPI
                                    / PG</span>
                            </a>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($smsWhatsappModuleActive): ?>
                            <a href="<?php echo e(route('admin.sms-whatsapp')); ?>" wire:navigate
                                class="flex items-center justify-between rounded-xl px-3.5 py-2.5 transition <?php echo e($navLink(request()->routeIs('admin.sms-whatsapp'))); ?>">
                                <span class="flex items-center gap-3">
                                    <span
                                        class="h-1.5 w-1.5 rounded-full <?php echo e(request()->routeIs('admin.sms-whatsapp') ? 'bg-aurora-teal' : 'bg-aurora-teal/60'); ?>"></span>
                                    <span>SMS &amp; WhatsApp Hub</span>
                                </span>
                                <span
                                    class="rounded bg-teal-500/20 px-1.5 py-0.5 text-[9px] font-bold uppercase text-teal-200">15
                                    APIs</span>
                            </a>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        <a href="<?php echo e(route('admin.modules')); ?>" wire:navigate
                            class="flex items-center justify-between rounded-xl px-3.5 py-2.5 transition <?php echo e($navLink(request()->routeIs('admin.modules'))); ?>">
                            <span class="flex items-center gap-3">
                                <span
                                    class="h-1.5 w-1.5 rounded-full <?php echo e(request()->routeIs('admin.modules') ? 'bg-brass-light' : 'bg-brass-light/60'); ?>"></span>
                                <span>Modules</span>
                            </span>
                            <span
                                class="rounded bg-brass/25 px-1.5 py-0.5 text-[9px] font-bold uppercase text-brass-light">Add-Ons</span>
                        </a>
                        <a href="<?php echo e(route('admin.notifications')); ?>" wire:navigate
                            class="flex items-center justify-between rounded-xl px-3.5 py-2.5 transition <?php echo e($navLink(request()->routeIs('admin.notifications'))); ?>">
                            <span class="flex items-center gap-3">
                                <span class="h-1.5 w-1.5 rounded-full bg-white/30"></span>
                                <span>Email Templates &amp; Settings</span>
                            </span>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($failedNotifs > 0): ?>
                                <span
                                    class="rounded-full bg-rose-500 px-2 py-0.5 text-[10px] font-bold text-white"><?php echo e($failedNotifs); ?></span>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </a>
                        <a href="<?php echo e(route('admin.audit')); ?>" wire:navigate
                            class="flex items-center gap-3 rounded-xl px-3.5 py-2.5 transition <?php echo e($navLink(request()->routeIs('admin.audit'))); ?>">
                            <span class="h-1.5 w-1.5 rounded-full bg-white/30"></span>
                            <span>Audit Trail</span>
                        </a>
                    </div>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                <div class="my-2 border-t border-white/10 pt-2">
                    <a href="<?php echo e(route('admin.profile')); ?>" wire:navigate
                        class="flex items-center gap-3 rounded-xl px-3.5 py-2.5 transition <?php echo e($navLink(request()->routeIs('admin.profile'))); ?>">
                        <span class="h-1.5 w-1.5 rounded-full bg-white/30"></span>
                        <span>My Profile</span>
                    </a>
                </div>
            </nav>

            
            <div class="shrink-0 border-t border-white/10 bg-black/25 p-3.5">
                <?php echo $__env->make('partials.ata-credit', ['compact' => true], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
            </div>
        </aside>

        
        <div class="admin-main-col flex min-h-0 min-w-0 flex-1 flex-col lg:overflow-hidden">
            
            <header
                class="admin-top-header sticky top-0 z-30 flex shrink-0 items-center justify-between gap-2.5 border-b border-sandstone/70 px-4 py-2.5 sm:px-6 lg:static">
                <div class="flex min-w-0 flex-1 items-center gap-2.5">
                    <button type="button" @click="sidebarOpen = true"
                        class="rounded-xl border border-sandstone bg-white p-2 text-obsidian shadow-sm lg:hidden"
                        aria-label="Open Navigation">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M4 6h16M4 12h16M4 18h16" />
                        </svg>
                    </button>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($isAdminOnly || $user?->hasPermission('bookings.view', $scopeCheckId)): ?>
                        <div class="w-full max-w-sm xl:max-w-md">
                            <?php
$__split = function ($name, $params = []) {
    return [$name, $params];
};
[$__name, $__params] = $__split('admin.global-search');

$__keyOuter = $__key ?? null;

$__key = null;
$__componentSlots = [];

$__key ??= \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::generateKey('lw-2168437990-1', $__key);

$__html = app('livewire')->mount($__name, $__params, $__key, $__componentSlots);

echo $__html;

unset($__html);
unset($__key);
$__key = $__keyOuter;
unset($__keyOuter);
unset($__name);
unset($__params);
unset($__componentSlots);
unset($__split);
?>
                        </div>
                    <?php else: ?>
                        <div class="truncate font-serif text-base font-semibold text-obsidian">
                            <?php echo e($adminBrandTitle); ?> · <span
                                class="text-xs font-sans uppercase tracking-wider text-obsidian/60"><?php echo e(str_replace('_', ' ', (string) $primaryRole)); ?></span>
                        </div>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                    
                    <button type="button"
                        @click="cmdOpen = true; $nextTick(() => $refs.cmdInput?.focus())"
                        title="Quick Jump to any module (Ctrl + K)"
                        class="hcn-btn-lift hidden shrink-0 items-center gap-1.5 rounded-xl border border-sandstone/90 bg-white/90 px-3 py-1.5 text-xs font-semibold text-obsidian shadow-xs hover:border-[#0E7AFE] md:inline-flex">
                        <span class="text-[#0E7AFE]">⚡</span>
                        <span>Quick Jump</span>
                        <kbd class="ml-0.5 rounded border border-sandstone bg-linen px-1.5 py-0.5 font-mono text-[9px] font-bold text-obsidian/70">Ctrl K</kbd>
                    </button>
                </div>

                <div class="flex shrink-0 items-center gap-1.5 text-xs sm:gap-2">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($user?->hasPermission('bookings.view', $scopeCheckId)): ?>
                        <a href="<?php echo e(route('admin.bookings')); ?>" wire:navigate
                            title="Open Reservations & Walk-In Front Desk"
                            class="hcn-btn-lift hidden items-center gap-1 rounded-xl bg-gradient-to-r from-[#0052CC] to-[#0E7AFE] px-3 py-1.5 text-[11px] font-bold text-white shadow-sm hover:from-[#0E7AFE] hover:to-[#FF8A00] lg:inline-flex">
                            <span>+ Desk</span>
                        </a>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($isAdminOnly): ?>
                        <a href="<?php echo e(route('admin.theme')); ?>" wire:navigate
                            class="hcn-btn-lift hidden rounded-xl border border-brass/35 bg-brass/15 px-3 py-1.5 font-semibold text-obsidian 2xl:inline-flex">
                            Brand &amp; Theme
                        </a>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                    
                    <button type="button"
                        onclick="window.hcnPrintPage ? window.hcnPrintPage() : window.print()"
                        title="Print or Save Active View as A4 PDF"
                        class="hcn-btn-lift inline-flex items-center gap-1.5 rounded-xl border border-sandstone bg-white/95 px-2.5 py-1.5 text-[11px] font-semibold text-obsidian shadow-xs hover:border-obsidian hover:bg-linen sm:px-3">
                        <span>🖨</span>
                        <span class="hidden sm:inline">Print</span>
                    </button>

                    
                    <button type="button"
                        @click="toggleFullscreen()"
                        title="Toggle Fullscreen Command Mode"
                        class="hcn-btn-lift hidden items-center justify-center rounded-xl border border-sandstone bg-white/95 p-1.5 text-obsidian/80 shadow-xs hover:border-obsidian hover:text-obsidian sm:inline-flex">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 8V4m0 0h4M4 4l5 5m11-1V4m0 0h-4m4 0l-5 5M4 16v4m0 0h4m-4 0l5-5m11 5l-5-5m5 5v-4m0 4h-4" />
                        </svg>
                    </button>

                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($failedNotifs > 0 && $isAdminOnly): ?>
                        <a href="<?php echo e(route('admin.notifications')); ?>" wire:navigate
                            class="hidden items-center gap-1.5 rounded-full border border-rose-200 bg-rose-50 px-3 py-1.5 font-semibold text-rose-700 xl:inline-flex">
                            <span>⚠ <?php echo e($failedNotifs); ?> Retry</span>
                        </a>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    <span
                        class="hidden rounded-xl border border-sandstone bg-white/85 px-2.5 py-1.5 font-mono text-[11px] font-medium text-obsidian/80 shadow-xs xl:inline-block">
                        <?php echo e(now()->timezone($activeProp?->timezone ?? 'Asia/Kolkata')->format('d M Y · H:i')); ?> IST
                    </span>

                    
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($user): ?>
                        <?php
                            $userInitials = $user->initials();
                            $userAvatarUrl = $user->resolvedAvatarUrl();
                        ?>
                        <div
                            class="flex items-center gap-1.5 rounded-2xl border border-sandstone/85 bg-white/90 py-1 pr-1.5 pl-1.5 shadow-sm backdrop-blur-md sm:gap-2">
                            <a href="<?php echo e(route('admin.profile')); ?>" wire:navigate
                                class="group flex items-center gap-2 rounded-xl px-1.5 py-0.5 transition hover:bg-linen sm:gap-2.5"
                                title="Account & Security Settings">
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($userAvatarUrl): ?>
                                    <img src="<?php echo e($userAvatarUrl); ?>" alt="<?php echo e($user->name); ?>"
                                        class="h-8 w-8 shrink-0 rounded-xl object-cover shadow-sm ring-1 ring-sandstone">
                                <?php else: ?>
                                    <span
                                        class="flex h-8 w-8 shrink-0 items-center justify-center rounded-xl bg-gradient-to-br from-[#0052CC] via-aurora-indigo to-[#FF8A00] font-serif text-xs font-bold tracking-wider text-white shadow-sm">
                                        <?php echo e($userInitials); ?>

                                    </span>
                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                <span class="hidden max-w-[125px] text-left md:block xl:max-w-[155px]">
                                    <span
                                        class="block truncate text-xs font-bold leading-tight text-obsidian group-hover:text-aurora-indigo"><?php echo e($user->name); ?></span>
                                    <span
                                        class="block truncate font-mono text-[10px] leading-tight text-obsidian/60"><?php echo e($user->email); ?></span>
                                </span>
                            </a>
                            <form method="POST" action="<?php echo e(route('logout')); ?>" class="shrink-0">
                                <?php echo csrf_field(); ?>
                                <button type="submit"
                                    class="inline-flex items-center gap-1.5 rounded-xl bg-obsidian px-2.5 py-1.5 text-[11px] font-semibold tracking-wide text-alabaster shadow-xs transition hover:bg-rose-600 hover:text-white sm:px-3">
                                    <svg class="h-3.5 w-3.5 opacity-85" fill="none" viewBox="0 0 24 24"
                                        stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a2 2 0 01-2 2H6a2 2 0 01-2-2V7a2 2 0 012-2h5a2 2 0 012 2v1" />
                                    </svg>
                                    <span class="hidden xs:inline sm:inline">Sign out</span>
                                </button>
                            </form>
                        </div>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </div>
            </header>

            
            <main class="admin-workspace min-h-0 flex-1 overflow-y-auto p-4 sm:p-6 lg:p-8">
                
                <div class="hidden print:mb-5 print:flex print:items-center print:justify-between print:border-b-2 print:border-obsidian print:pb-3">
                    <div class="flex items-center gap-3">
                        <img src="<?php echo e($adminLogoUrl); ?>" alt="<?php echo e($adminBrandTitle); ?>" class="h-10 w-10 rounded-lg border border-sandstone bg-white p-1 object-contain">
                        <div>
                            <p class="font-serif text-lg font-bold leading-tight text-obsidian">
                                <?php echo e($isGlobalMode ? ($adminBrandTitle . ' · Consolidated Portfolio') : ($activeProp ? ($activeProp->name . ' (' . $activeProp->code . ')') : $adminBrandTitle)); ?>

                            </p>
                            <p class="text-[10px] font-semibold uppercase tracking-[0.16em] text-obsidian/65">
                                <?php echo e($resolvedPageTitle); ?>

                            </p>
                        </div>
                    </div>
                    <div class="text-right font-mono text-[9.5px] text-obsidian/75">
                        <p class="font-bold text-obsidian">Generated: <?php echo e(now()->timezone($activeProp?->timezone ?? 'Asia/Kolkata')->format('d M Y · h:i A')); ?> IST</p>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($user): ?>
                            <p>Prepared by: <?php echo e($user->name); ?> (<?php echo e(strtoupper((string) $primaryRole)); ?>)</p>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </div>
                </div>

                <div class="admin-stagger-in mx-auto max-w-[1440px]">
                    <?php echo e($slot); ?>

                </div>

                <footer
                    class="no-print print:hidden mx-auto mt-12 flex max-w-[1440px] flex-col items-center justify-between gap-4 border-t border-indigo-500/15 pt-6 text-xs text-obsidian/60 sm:flex-row">
                    <span><?php echo e($adminBrandTitle); ?> · <?php echo e($adminSubtitle); ?></span>
                    <?php echo $__env->make('partials.ata-credit', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                </footer>
            </main>
        </div>
    </div>
    <?php echo \Livewire\Mechanisms\FrontendAssets\FrontendAssets::scripts(); ?>

</body>

</html>
<?php /**PATH C:\abhi_workspace\hcn_new1\hcn\resources\views/layouts/admin.blade.php ENDPATH**/ ?>