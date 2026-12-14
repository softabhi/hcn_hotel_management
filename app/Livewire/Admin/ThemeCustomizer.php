<?php

namespace App\Livewire\Admin;

use App\Services\AuditService;
use App\Services\ThemeManagerService;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithFileUploads;

#[Layout('layouts.admin')]
#[Title('Theme & Brand Studio | HCN Control Centre')]
class ThemeCustomizer extends Component
{
    use WithFileUploads;

    #[Url(as: 'tab')]
    public string $activeTab = 'presets_brand';

    public string $activePreset = 'calcutta_aurora';

    /** @var array<string, mixed> */
    public array $brand = [];

    public $brandLogoUpload = null;

    public $faviconUpload = null;

    /** @var array<string, string> */
    public array $web = [];

    /** @var array<string, string> */
    public array $admin = [];

    /** @var array<string, mixed> */
    public array $app = [];

    public ?string $flashMessage = null;

    public function mount(ThemeManagerService $themes): void
    {
        $user = auth()->user();
        abort_unless($user && $user->isAdminOnly(), 403);

        $allowedTabs = ['presets_brand', 'web_theme', 'admin_theme', 'flutter_app_theme'];
        if (! in_array($this->activeTab, $allowedTabs, true)) {
            $this->activeTab = 'presets_brand';
        }

        $this->hydrateFromService($themes);
    }

    public function switchTab(string $tab): void
    {
        $allowed = ['presets_brand', 'web_theme', 'admin_theme', 'flutter_app_theme'];
        if (in_array($tab, $allowed, true)) {
            $this->activeTab = $tab;
        }
    }

    public function applyPreset(string $presetKey, ThemeManagerService $themes, AuditService $audit): void
    {
        $user = auth()->user();
        $presets = $themes->presets();
        if (! isset($presets[$presetKey])) {
            return;
        }

        $themes->applyPreset($presetKey, $user?->organization_id, $user?->id);
        $this->hydrateFromService($themes);

        if ($user) {
            $audit->record(
                action: 'theme.preset_applied',
                actor: $user,
                organizationId: $user->organization_id,
                auditable: $user,
                after: ['preset' => $presetKey]
            );
        }

        $this->flashMessage = "Applied '{$presets[$presetKey]['name']}' across Public Website, Admin Control Centre, and Flutter App.";
        $this->dispatchLiveAdminCss($themes);
    }

    public function saveTheme(ThemeManagerService $themes, AuditService $audit): void
    {
        $user = auth()->user();
        abort_unless($user && $user->isAdminOnly(), 403);

        if ($this->brandLogoUpload) {
            $this->validate(['brandLogoUpload' => ['image', 'max:4096']]);
            $storedLogo = $this->brandLogoUpload->store('branding/logos', 'public');
            $this->brand['logo_url'] = '/storage/'.ltrim($storedLogo, '/');
            $this->brandLogoUpload = null;
        }

        if ($this->faviconUpload) {
            $this->validate(['faviconUpload' => ['image', 'max:2048']]);
            $storedFavicon = $this->faviconUpload->store('branding/favicons', 'public');
            $this->brand['favicon_url'] = '/storage/'.ltrim($storedFavicon, '/');
            $this->faviconUpload = null;
        }

        $payload = [
            'active_preset' => 'custom',
            'brand' => $this->brand,
            'web' => $this->web,
            'admin' => $this->admin,
            'app' => $this->app,
        ];

        $themes->saveTheme($payload, $user?->organization_id, $user?->id);
        $themes->updateBrandIdentity($this->brand, $user?->organization_id, $user?->id);
        $this->hydrateFromService($themes);

        if ($user) {
            $audit->record(
                action: 'theme.customized',
                actor: $user,
                organizationId: $user->organization_id,
                auditable: $user,
                after: ['tab' => $this->activeTab, 'monogram' => $this->brand['monogram'] ?? 'HCN', 'brand_title' => $this->brand['brand_title'] ?? '']
            );
        }

        $this->flashMessage = 'Global Brand Name, Logo & Custom Theme saved — live immediately across Front Website, Admin Control Centre, Invoices, and Flutter App.';
        $this->dispatchLiveAdminCss($themes);
    }

    public function removeBrandLogo(ThemeManagerService $themes): void
    {
        $user = auth()->user();
        abort_unless($user && $user->isAdminOnly(), 403);
        $this->brand['logo_url'] = '';
        $themes->updateBrandIdentity(['logo_url' => ''], $user->organization_id, $user->id);
        $this->hydrateFromService($themes);
        $this->flashMessage = 'Global brand logo removed — crest monogram restored.';
    }

    public function syncScopesFromWebsite(ThemeManagerService $themes, AuditService $audit): void
    {
        $user = auth()->user();

        $synced = $themes->syncAdminAndAppFromWeb([
            'active_preset' => 'custom',
            'brand' => $this->brand,
            'web' => $this->web,
            'admin' => $this->admin,
            'app' => $this->app,
        ]);

        $themes->saveTheme($synced, $user?->organization_id, $user?->id);
        $this->hydrateFromService($themes);

        if ($user) {
            $audit->record(
                action: 'theme.synced_scopes_from_web',
                actor: $user,
                organizationId: $user->organization_id,
                auditable: $user,
                after: ['primary_brand' => $this->web['primary_brand'] ?? '']
            );
        }

        $this->flashMessage = 'Synced Admin Backend and Flutter App palettes from your Front Website colors.';
        $this->dispatchLiveAdminCss($themes);
    }

    public function applyFlutterBlueOrangeDefaults(ThemeManagerService $themes, AuditService $audit): void
    {
        $user = auth()->user();
        abort_unless($user && $user->isAdminOnly(), 403);

        $defaults = $themes->defaults();
        $this->app = $defaults['app'];
        $this->brand['splash_tagline'] = 'MUKUNDAPUR SUITES · SALT LAKE PODS · BALLYGUNGE';
        $this->brand['splash_loading_text'] = 'PREPARING LIVE CONCIERGE';

        $themes->saveTheme([
            'active_preset' => $this->activePreset,
            'brand' => $this->brand,
            'web' => $this->web,
            'admin' => $this->admin,
            'app' => $this->app,
        ], $user->organization_id, $user->id);

        $audit->record(
            action: 'theme.flutter_blue_orange_synced',
            actor: $user,
            organizationId: $user->organization_id,
            auditable: $user,
            after: ['primary' => '#0052CC', 'secondary' => '#F97316']
        );

        $this->flashMessage = 'Synced Flutter App & Animated Splash preview to BookingHai Royal Blue & Sunset Orange defaults.';
    }

    public function resetToDefault(ThemeManagerService $themes, AuditService $audit): void
    {
        $user = auth()->user();
        $themes->resetToDefaults($user?->organization_id, $user?->id);
        $this->hydrateFromService($themes);

        if ($user) {
            $audit->record(
                action: 'theme.reset_defaults',
                actor: $user,
                organizationId: $user->organization_id,
                auditable: $user,
                after: ['preset' => 'calcutta_aurora']
            );
        }

        $this->flashMessage = 'Restored Calcutta Aurora default colors & typography across Website, Admin Backend, and Flutter App.';
        $this->dispatchLiveAdminCss($themes);
    }

    public function render(ThemeManagerService $themes): View
    {
        return view('livewire.admin.theme-customizer', [
            'presets' => $themes->presets(),
            'fontCatalog' => $themes->fontCatalog(),
            'webColorGroups' => $this->webColorGroups(),
            'adminColorGroups' => $this->adminColorGroups(),
            'appColorGroups' => $this->appColorGroups(),
        ]);
    }

    private function hydrateFromService(ThemeManagerService $themes): void
    {
        $theme = $themes->getTheme(auth()->user()?->organization_id);
        $this->activePreset = (string) ($theme['active_preset'] ?? 'calcutta_aurora');
        $this->brand = $theme['brand'];
        $this->web = $theme['web'];
        $this->admin = $theme['admin'];
        $this->app = $theme['app'];
    }

    private function dispatchLiveAdminCss(ThemeManagerService $themes): void
    {
        $orgId = auth()->user()?->organization_id;
        $this->dispatch(
            'hcn-admin-theme-updated',
            css: $themes->renderAdminCssVariables($orgId),
            fontsUrl: $themes->googleFontsUrl($orgId)
        );
    }

    /**
     * @return array<string, array<string, string>>
     */
    private function webColorGroups(): array
    {
        return [
            'Surfaces & Editorial Ink' => [
                'canvas_bg' => 'Page Canvas Background (Alabaster)',
                'surface_linen' => 'Secondary Section Surface (Linen)',
                'stone_warm' => 'Warm Accent Surface',
                'card_surface' => 'Glass Card Surface Base',
                'border_sandstone' => 'Card & Input Borders (Sandstone)',
                'header_scrolled_bg' => 'Scrolled Sticky Navbar Surface',
                'text_primary' => 'Primary Heading & Body Ink',
                'text_secondary' => 'Secondary Editorial Copy',
            ],
            'Brand Identity & Luxury Metals' => [
                'primary_brand' => 'Primary Brand Accent (Deep Emerald)',
                'accent_gold' => 'Luxury Metallic Accent (Brass / Gold)',
                'accent_gold_light' => 'Champagne Highlight Gold',
                'amber_burnt' => 'Warm Editorial Highlight',
                'hero_dark_bg' => 'Hero Dark Mesh Base',
                'footer_dark_bg' => 'Footer Dark Sanctuary Base',
                'sanctuary_dark' => 'Dark Glass Card Base',
            ],
            'Aurora Mesh & Action Gradients' => [
                'aurora_emerald' => 'Aurora Orb 1 (Emerald)',
                'aurora_indigo' => 'Aurora Orb 2 (Indigo)',
                'aurora_teal' => 'Aurora Orb 3 (Teal)',
                'aurora_violet' => 'Aurora Orb 4 (Violet)',
                'aurora_rose' => 'Aurora Alert / Rose Glow',
                'aurora_amber' => 'Aurora Warm Amber',
                'button_grad_start' => 'Primary CTA Gradient Start',
                'button_grad_mid' => 'Primary CTA Gradient Middle',
                'button_grad_end' => 'Primary CTA Gradient End',
                'button_text' => 'Primary CTA Label Text',
                'announcement_start' => 'Top Privilege Bar Start',
                'announcement_end' => 'Top Privilege Bar End',
            ],
        ];
    }

    /**
     * @return array<string, array<string, string>>
     */
    private function adminColorGroups(): array
    {
        return [
            'Control Centre Workspace & Cards' => [
                'workspace_bg' => 'Workspace Canvas Background',
                'surface_linen' => 'Secondary Panel Surface',
                'card_bg' => 'Glass Card & Table Surface',
                'header_bg' => 'Sticky Top Search Bar Surface',
                'border_color' => 'Borders & Dividers',
                'text_primary' => 'Primary Workspace Ink',
                'text_secondary' => 'Secondary Muted Copy',
            ],
            'Sidebar Navigation Shell' => [
                'sidebar_bg_start' => 'Sidebar Mesh Top',
                'sidebar_bg_mid' => 'Sidebar Mesh Center',
                'sidebar_bg_end' => 'Sidebar Mesh Bottom',
                'sidebar_text' => 'Sidebar Menu Text',
                'sidebar_active_start' => 'Active Menu Pill Start',
                'sidebar_active_end' => 'Active Menu Pill End',
            ],
            'Admin Accents & Scope Banners' => [
                'accent_primary' => 'Primary Action & KPI Color',
                'accent_secondary' => 'Secondary Indigo Highlight',
                'accent_gold' => 'Luxury Brass Badge Color',
                'accent_gold_light' => 'Gold Text Highlight',
                'accent_danger' => 'Alert / Retry Badge Color',
                'banner_global_start' => 'Global Scope Top Strip Start',
                'banner_global_end' => 'Global Scope Top Strip End',
                'banner_property_start' => 'Property Scope Top Strip Start',
                'banner_property_end' => 'Property Scope Top Strip End',
            ],
        ];
    }

    /**
     * @return array<string, array<string, string>>
     */
    private function appColorGroups(): array
    {
        return [
            'App Scaffold, Cards & Typography' => [
                'scaffold_bg' => 'App Scaffold Canvas',
                'surface_secondary' => 'Secondary Chip & Strip Surface',
                'card_bg' => 'Glass Card Surface',
                'border_color' => 'Card & Input Field Border',
                'text_primary' => 'Primary Title & Heading Ink',
                'text_secondary' => 'Body Copy Ink',
                'text_muted' => 'Muted Captions & Subtitles',
            ],
            'App Brand, Aurora & Navigation Bar' => [
                'primary' => 'Primary Brand Blue (#0052CC)',
                'secondary' => 'Sunset Orange Accent (#F97316)',
                'accent_gold' => 'Amber Gold Highlight (#FF8A00)',
                'accent_gold_light' => 'Warm Sunbeam Highlight (#FFB84D)',
                'aurora_emerald' => 'Electric Blue Orb (#0E7AFE)',
                'aurora_teal' => 'Sky Cyan Accent (#00B4FF)',
                'aurora_violet' => 'Cobalt Accent (#2563EB)',
                'danger' => 'Error / Due Balance Alert',
                'bottom_nav_bg' => 'Floating Bottom Pill Background',
                'bottom_nav_selected' => 'Selected Tab Glow Color',
            ],
            'App Hero Mesh, Buttons & Ultra-Premium Splash' => [
                'midnight' => 'Dark Mode Base (#060D1C)',
                'indigo_deep' => 'Deep Sapphire Base (#0B2559)',
                'hero_grad_start' => 'Hero Banner Gradient Start',
                'hero_grad_mid' => 'Hero Banner Gradient Mid',
                'hero_grad_end' => 'Hero Banner Gradient End',
                'button_grad_start' => 'Primary Button Gradient Start',
                'button_grad_mid' => 'Primary Button Gradient Mid',
                'button_grad_end' => 'Primary Button Gradient End',
                'button_text' => 'Primary Button Label Color',
                'splash_bg_start' => 'Splash Screen Mesh Top-Left',
                'splash_bg_mid' => 'Splash Screen Mesh Center',
                'splash_bg_end' => 'Splash Screen Mesh Bottom-Right',
                'splash_halo_color' => 'Splash Orbit Ring & Shimmer Amber',
                'splash_orb_primary' => 'Splash Electric Blue Orb',
                'splash_orb_secondary' => 'Splash Sunset Orange Orb',
            ],
        ];
    }
}
