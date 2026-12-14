<?php

namespace App\Services;

use App\Models\CmsSetting;
use App\Models\Organization;
use Illuminate\Support\Facades\Schema;

class ThemeManagerService
{
    public const SECTION_KEY = 'platform_theme';

    /**
     * Supported Google Font options for editorial headings, body UI, and numeric tables.
     *
     * @return array{heading: array<string, string>, body: array<string, string>, mono: array<string, string>}
     */
    public function fontCatalog(): array
    {
        return [
            'heading' => [
                'Cormorant Garamond' => "'Cormorant Garamond', Georgia, 'Times New Roman', serif",
                'Playfair Display' => "'Playfair Display', Georgia, serif",
                'Cinzel' => "'Cinzel', Georgia, serif",
                'Lora' => "'Lora', Georgia, serif",
                'Libre Baskerville' => "'Libre Baskerville', Georgia, serif",
            ],
            'body' => [
                'Plus Jakarta Sans' => "'Plus Jakarta Sans', ui-sans-serif, system-ui, sans-serif",
                'Inter' => "'Inter', ui-sans-serif, system-ui, sans-serif",
                'DM Sans' => "'DM Sans', ui-sans-serif, system-ui, sans-serif",
                'Outfit' => "'Outfit', ui-sans-serif, system-ui, sans-serif",
            ],
            'mono' => [
                'JetBrains Mono' => "'JetBrains Mono', ui-monospace, SFMono-Regular, monospace",
                'IBM Plex Mono' => "'IBM Plex Mono', ui-monospace, SFMono-Regular, monospace",
                'Space Mono' => "'Space Mono', ui-monospace, SFMono-Regular, monospace",
            ],
        ];
    }

    /**
     * Complete default multi-scope theme configuration covering Laravel Front Website,
     * Laravel Admin Control Centre Backend, and the Flutter Mobile/Web/Desktop App.
     *
     * @return array<string, mixed>
     */
    public function defaults(): array
    {
        return [
            'active_preset' => 'calcutta_aurora',
            'brand' => [
                'monogram' => 'HCN',
                'brand_title' => 'HCN PMS',
                'brand_subtitle' => 'Kolkata · Suites & Hostels',
                'admin_subtitle' => 'HCN PMS v1',
                'logo_url' => '',
                'favicon_url' => '',
                'splash_tagline' => 'MUKUNDAPUR SUITES · SALT LAKE PODS · BALLYGUNGE',
                'splash_loading_text' => 'PREPARING LIVE CONCIERGE',
                'heading_font' => 'Cormorant Garamond',
                'body_font' => 'Plus Jakarta Sans',
                'mono_font' => 'JetBrains Mono',
                'card_radius_px' => 24,
                'button_radius_px' => 999,
                'glass_blur_px' => 20,
                'enable_aurora_animations' => true,
                'enable_entry_curtain' => true,
            ],
            'web' => [
                'canvas_bg' => '#FAF7F2',
                'surface_linen' => '#F6F2E9',
                'stone_warm' => '#EFE8DA',
                'border_sandstone' => '#E2D7C3',
                'card_surface' => '#FFFFFF',
                'text_primary' => '#11161C',
                'text_secondary' => '#2B333C',
                'primary_brand' => '#0F5E4E',
                'accent_gold' => '#B89146',
                'accent_gold_light' => '#E8CA82',
                'amber_burnt' => '#C94A18',
                'hero_dark_bg' => '#090D18',
                'footer_dark_bg' => '#0B101E',
                'sanctuary_dark' => '#18232A',
                'aurora_emerald' => '#10B981',
                'aurora_teal' => '#14B8A6',
                'aurora_indigo' => '#6366F1',
                'aurora_violet' => '#8B5CF6',
                'aurora_rose' => '#F43F5E',
                'aurora_amber' => '#F59E0B',
                'button_grad_start' => '#0F5E4E',
                'button_grad_mid' => '#4338CA',
                'button_grad_end' => '#B89146',
                'button_text' => '#FAF7F2',
                'header_scrolled_bg' => '#FAF7F2',
                'announcement_start' => '#0B101E',
                'announcement_end' => '#0F5E4E',
            ],
            'admin' => [
                'workspace_bg' => '#FAF7F2',
                'surface_linen' => '#F6F2E9',
                'border_color' => '#E2D7C3',
                'card_bg' => '#FFFFFF',
                'header_bg' => '#FFFFFF',
                'text_primary' => '#11161C',
                'text_secondary' => '#2B333C',
                'sidebar_bg_start' => '#090D18',
                'sidebar_bg_mid' => '#0B101E',
                'sidebar_bg_end' => '#18232A',
                'sidebar_text' => '#FAF7F2',
                'sidebar_active_start' => '#10B981',
                'sidebar_active_end' => '#6366F1',
                'accent_primary' => '#0F5E4E',
                'accent_secondary' => '#6366F1',
                'accent_gold' => '#B89146',
                'accent_gold_light' => '#E8CA82',
                'accent_danger' => '#F43F5E',
                'banner_global_start' => '#0B101E',
                'banner_global_end' => '#1E1B4B',
                'banner_property_start' => '#0F5E4E',
                'banner_property_end' => '#0B101E',
            ],
            'app' => [
                'dark_mode_default' => false,
                'scaffold_bg' => '#F8FAFC',
                'surface_secondary' => '#EFF5FC',
                'card_bg' => '#FFFFFF',
                'border_color' => '#CBD8EA',
                'text_primary' => '#0F172A',
                'text_secondary' => '#334155',
                'text_muted' => '#64748B',
                'primary' => '#0052CC',
                'secondary' => '#F97316',
                'accent_gold' => '#FF8A00',
                'accent_gold_light' => '#FFB84D',
                'aurora_emerald' => '#0E7AFE',
                'aurora_teal' => '#00B4FF',
                'aurora_violet' => '#2563EB',
                'danger' => '#F43F5E',
                'midnight' => '#060D1C',
                'indigo_deep' => '#0B2559',
                'hero_grad_start' => '#061024',
                'hero_grad_mid' => '#0044AA',
                'hero_grad_end' => '#D95B00',
                'button_grad_start' => '#0052CC',
                'button_grad_mid' => '#0E7AFE',
                'button_grad_end' => '#FF8A00',
                'button_text' => '#FFFFFF',
                'bottom_nav_bg' => '#070E1E',
                'bottom_nav_selected' => '#0052CC',
                'splash_bg_start' => '#050A15',
                'splash_bg_mid' => '#09152E',
                'splash_bg_end' => '#0D2247',
                'splash_halo_color' => '#FFB84D',
                'splash_orb_primary' => '#0E7AFE',
                'splash_orb_secondary' => '#FF8A00',
                'card_radius' => 24,
                'button_radius' => 999,
                'splash_duration_ms' => 3800,
            ],
        ];
    }

    /**
     * Curated one-click luxury hospitality theme presets across Web, Admin & Flutter App.
     *
     * @return array<string, array{name: string, tagline: string, swatches: list<string>, patch: array<string, mixed>}>
     */
    public function presets(): array
    {
        return [
            'bookinghai_blue_orange' => [
                'name' => 'BookingHai Blue & Sunset Orange',
                'tagline' => 'Signature BookingHai logo palette — royal sapphire blue, electric cyan & warm sunset orange.',
                'swatches' => ['#F8FAFC', '#0052CC', '#0E7AFE', '#FF8A00', '#060D1C'],
                'patch' => $this->buildUnifiedPresetPatch(
                    presetKey: 'bookinghai_blue_orange',
                    canvas: '#F8FAFC',
                    linen: '#EFF5FC',
                    border: '#CBD8EA',
                    ink: '#0F172A',
                    secondaryInk: '#334155',
                    primary: '#0052CC',
                    secondary: '#F97316',
                    gold: '#FF8A00',
                    goldLight: '#FFB84D',
                    darkStart: '#050A15',
                    darkMid: '#09152E',
                    darkEnd: '#0D2247',
                    aurora1: '#0E7AFE',
                    aurora2: '#00B4FF',
                    aurora3: '#FF8A00',
                    headingFont: 'Cormorant Garamond'
                ),
            ],
            'calcutta_aurora' => [
                'name' => 'Calcutta Aurora (Default)',
                'tagline' => 'Alabaster silk, deep botanical emerald, midnight indigo & antique brass.',
                'swatches' => ['#FAF7F2', '#0F5E4E', '#6366F1', '#B89146', '#0B101E'],
                'patch' => $this->defaults(),
            ],
            'royal_ivory_gold' => [
                'name' => 'Royal Ivory & Champagne Gold',
                'tagline' => 'Warm imperial ivory, regal bronze-maroon, gilded gold & espresso night.',
                'swatches' => ['#FCF9F2', '#7C2D12', '#C59B27', '#F3D78A', '#170F0B'],
                'patch' => $this->buildUnifiedPresetPatch(
                    presetKey: 'royal_ivory_gold',
                    canvas: '#FCF9F2',
                    linen: '#F7F0E2',
                    border: '#E6D6B8',
                    ink: '#1C130E',
                    secondaryInk: '#433025',
                    primary: '#7C2D12',
                    secondary: '#B45309',
                    gold: '#C59B27',
                    goldLight: '#F3D78A',
                    darkStart: '#140C08',
                    darkMid: '#1C110C',
                    darkEnd: '#2E1910',
                    aurora1: '#D97706',
                    aurora2: '#EA580C',
                    aurora3: '#F59E0B',
                    headingFont: 'Playfair Display'
                ),
            ],
            'emerald_palace' => [
                'name' => 'Botanical Jade Sanctuary',
                'tagline' => 'Crisp mint-alabaster, imperial forest jade, seafoam teal & brushed brass.',
                'swatches' => ['#F4FAF7', '#064E3B', '#0D9488', '#C29B40', '#061914'],
                'patch' => $this->buildUnifiedPresetPatch(
                    presetKey: 'emerald_palace',
                    canvas: '#F4FAF7',
                    linen: '#E8F3EE',
                    border: '#C6DFD4',
                    ink: '#081C15',
                    secondaryInk: '#1B4332',
                    primary: '#064E3B',
                    secondary: '#0D9488',
                    gold: '#C29B40',
                    goldLight: '#EAD08A',
                    darkStart: '#04120E',
                    darkMid: '#061914',
                    darkEnd: '#0A2E24',
                    aurora1: '#10B981',
                    aurora2: '#14B8A6',
                    aurora3: '#34D399',
                    headingFont: 'Cormorant Garamond'
                ),
            ],
            'sapphire_regency' => [
                'name' => 'Sapphire & Platinum Regency',
                'tagline' => 'Porcelain pearl, royal sapphire blue, champagne silver-gold & navy.',
                'swatches' => ['#F8FAFC', '#1E3A8A', '#3B82F6', '#B4925A', '#090F1F'],
                'patch' => $this->buildUnifiedPresetPatch(
                    presetKey: 'sapphire_regency',
                    canvas: '#F8FAFC',
                    linen: '#EFF4FA',
                    border: '#CBD5E1',
                    ink: '#0F172A',
                    secondaryInk: '#334155',
                    primary: '#1E3A8A',
                    secondary: '#4F46E5',
                    gold: '#B4925A',
                    goldLight: '#E5CFA3',
                    darkStart: '#060B17',
                    darkMid: '#090F1F',
                    darkEnd: '#172554',
                    aurora1: '#3B82F6',
                    aurora2: '#6366F1',
                    aurora3: '#06B6D4',
                    headingFont: 'Cinzel'
                ),
            ],
            'terracotta_heritage' => [
                'name' => 'Ballygunge Terracotta Heritage',
                'tagline' => 'Sunlit colonial sandstone, South Kolkata terracotta, ochre & teak.',
                'swatches' => ['#FDF8F3', '#9A3412', '#E11D48', '#CA8A04', '#1C120E'],
                'patch' => $this->buildUnifiedPresetPatch(
                    presetKey: 'terracotta_heritage',
                    canvas: '#FDF8F3',
                    linen: '#F7EDE2',
                    border: '#E5CEB8',
                    ink: '#21130D',
                    secondaryInk: '#4A3126',
                    primary: '#9A3412',
                    secondary: '#BE123C',
                    gold: '#CA8A04',
                    goldLight: '#FDE047',
                    darkStart: '#160D0A',
                    darkMid: '#1C120E',
                    darkEnd: '#3B1810',
                    aurora1: '#F97316',
                    aurora2: '#E11D48',
                    aurora3: '#EAB308',
                    headingFont: 'Lora'
                ),
            ],
        ];
    }

    /**
     * Retrieve the merged, sanitized theme configuration for an organization.
     *
     * @return array<string, mixed>
     */
    public function getTheme(?int $organizationId = null): array
    {
        $base = $this->defaults();

        if (! Schema::hasTable('cms_settings')) {
            return $base;
        }

        $orgId = $organizationId ?? Organization::query()->value('id');
        if (! $orgId) {
            return $base;
        }

        $row = CmsSetting::query()
            ->where('organization_id', $orgId)
            ->where('section_key', self::SECTION_KEY)
            ->first();

        if (! $row || ! is_array($row->content_json) || $row->content_json === []) {
            return $base;
        }

        return $this->sanitizeTheme(array_replace_recursive($base, $row->content_json));
    }

    /**
     * Persist customized theme settings for an organization.
     *
     * @param  array<string, mixed>  $theme
     */
    public function saveTheme(array $theme, ?int $organizationId = null, ?int $userId = null): CmsSetting
    {
        $orgId = $organizationId ?? Organization::query()->value('id');
        $sanitized = $this->sanitizeTheme(array_replace_recursive($this->defaults(), $theme));

        return CmsSetting::query()->updateOrCreate(
            [
                'organization_id' => $orgId,
                'section_key' => self::SECTION_KEY,
            ],
            [
                'content_json' => $sanitized,
                'updated_by_user_id' => $userId,
            ]
        );
    }

    /**
     * Apply one of the curated presets and save immediately.
     */
    public function applyPreset(string $presetKey, ?int $organizationId = null, ?int $userId = null): array
    {
        $presets = $this->presets();
        $selected = $presets[$presetKey]['patch'] ?? $this->defaults();

        $current = $this->getTheme($organizationId);
        $merged = array_replace_recursive($this->defaults(), $selected);

        // Preserve organization's custom brand titles & logos when switching color presets
        $merged['brand']['monogram'] = $current['brand']['monogram'] ?? 'HCN';
        $merged['brand']['brand_title'] = $current['brand']['brand_title'] ?? 'HCN PMS';
        $merged['brand']['brand_subtitle'] = $current['brand']['brand_subtitle'] ?? 'Kolkata · Suites & Hostels';
        $merged['brand']['admin_subtitle'] = $current['brand']['admin_subtitle'] ?? 'PMS v2';
        $merged['brand']['logo_url'] = $current['brand']['logo_url'] ?? '';
        $merged['brand']['favicon_url'] = $current['brand']['favicon_url'] ?? '';
        $merged['active_preset'] = isset($presets[$presetKey]) ? $presetKey : 'calcutta_aurora';

        $this->saveTheme($merged, $organizationId, $userId);

        return $this->getTheme($organizationId);
    }

    /**
     * Update global project name, monogram, subtitle, logo, and favicon across Website, Admin, Documents & Flutter App.
     *
     * @param  array<string, mixed>  $patch
     * @return array<string, mixed>
     */
    public function updateBrandIdentity(array $patch, ?int $organizationId = null, ?int $userId = null): array
    {
        $orgId = $organizationId ?: (Schema::hasTable('organizations') ? Organization::query()->value('id') : null);
        $current = $this->getTheme($orgId);
        $current['brand'] = array_merge($current['brand'] ?? [], $patch);
        $this->saveTheme($current, $orgId, $userId);

        if ($orgId && Schema::hasTable('organizations')) {
            $orgPatch = [];
            if (! empty($patch['brand_title'])) {
                $orgPatch['name'] = trim((string) $patch['brand_title']);
            }
            if (array_key_exists('logo_url', $patch) && Schema::hasColumn('organizations', 'logo_path')) {
                $orgPatch['logo_path'] = trim((string) $patch['logo_url']) ?: null;
            }
            if (array_key_exists('favicon_url', $patch) && Schema::hasColumn('organizations', 'favicon_path')) {
                $orgPatch['favicon_path'] = trim((string) $patch['favicon_url']) ?: null;
            }
            if (! empty($orgPatch)) {
                Organization::query()->whereKey($orgId)->update($orgPatch);
            }
        }

        return $this->getTheme($orgId);
    }

    /**
     * Reset all scopes back to the default Calcutta Aurora theme.
     *
     * @return array<string, mixed>
     */
    public function resetToDefaults(?int $organizationId = null, ?int $userId = null): array
    {
        $defaults = $this->defaults();
        $this->saveTheme($defaults, $organizationId, $userId);

        return $defaults;
    }

    /**
     * Copy colors from the Public Website palette into both Admin Backend and Flutter App palettes.
     *
     * @param  array<string, mixed>  $theme
     * @return array<string, mixed>
     */
    public function syncAdminAndAppFromWeb(array $theme): array
    {
        $web = $theme['web'] ?? $this->defaults()['web'];

        $theme['admin'] = array_merge($theme['admin'] ?? [], [
            'workspace_bg' => $web['canvas_bg'],
            'surface_linen' => $web['surface_linen'],
            'border_color' => $web['border_sandstone'],
            'card_bg' => $web['card_surface'],
            'header_bg' => $web['card_surface'],
            'text_primary' => $web['text_primary'],
            'text_secondary' => $web['text_secondary'],
            'sidebar_bg_start' => $web['hero_dark_bg'],
            'sidebar_bg_mid' => $web['footer_dark_bg'],
            'sidebar_bg_end' => $web['sanctuary_dark'],
            'sidebar_text' => $web['canvas_bg'],
            'sidebar_active_start' => $web['aurora_emerald'],
            'sidebar_active_end' => $web['aurora_indigo'],
            'accent_primary' => $web['primary_brand'],
            'accent_secondary' => $web['aurora_indigo'],
            'accent_gold' => $web['accent_gold'],
            'accent_gold_light' => $web['accent_gold_light'],
            'accent_danger' => $web['aurora_rose'],
            'banner_global_start' => $web['footer_dark_bg'],
            'banner_global_end' => $web['sanctuary_dark'],
            'banner_property_start' => $web['primary_brand'],
            'banner_property_end' => $web['footer_dark_bg'],
        ]);

        $theme['app'] = array_merge($theme['app'] ?? [], [
            'scaffold_bg' => $web['canvas_bg'],
            'surface_secondary' => $web['surface_linen'],
            'card_bg' => $web['card_surface'],
            'border_color' => $web['border_sandstone'],
            'text_primary' => $web['text_primary'],
            'text_secondary' => $web['text_secondary'],
            'primary' => $web['primary_brand'],
            'secondary' => $web['aurora_indigo'],
            'accent_gold' => $web['accent_gold'],
            'accent_gold_light' => $web['accent_gold_light'],
            'aurora_emerald' => $web['aurora_emerald'],
            'aurora_teal' => $web['aurora_teal'],
            'aurora_violet' => $web['aurora_violet'],
            'danger' => $web['aurora_rose'],
            'midnight' => $web['footer_dark_bg'],
            'hero_grad_start' => $web['hero_dark_bg'],
            'hero_grad_mid' => $web['sanctuary_dark'],
            'hero_grad_end' => $web['primary_brand'],
            'button_grad_start' => $web['button_grad_start'],
            'button_grad_mid' => $web['aurora_emerald'],
            'button_grad_end' => $web['button_grad_mid'],
            'button_text' => $web['button_text'],
            'bottom_nav_bg' => $web['footer_dark_bg'],
            'bottom_nav_selected' => $web['aurora_emerald'],
            'splash_bg_start' => $web['hero_dark_bg'],
            'splash_bg_mid' => $web['footer_dark_bg'],
            'splash_bg_end' => $web['sanctuary_dark'],
            'splash_halo_color' => $web['accent_gold_light'],
            'splash_orb_primary' => $web['aurora_emerald'],
            'splash_orb_secondary' => $web['aurora_indigo'],
            'card_radius' => (int) ($theme['brand']['card_radius_px'] ?? 24),
            'button_radius' => (int) ($theme['brand']['button_radius_px'] ?? 999),
        ]);

        return $this->sanitizeTheme($theme);
    }

    /**
     * Build dynamic Google Fonts stylesheet URL covering selected heading, body, and mono fonts.
     */
    public function googleFontsUrl(?int $organizationId = null): string
    {
        $theme = $this->getTheme($organizationId);
        $brand = $theme['brand'];

        $families = [
            match ($brand['heading_font'] ?? 'Cormorant Garamond') {
                'Playfair Display' => 'Playfair+Display:ital,wght@0,500;0,600;0,700;1,500',
                'Cinzel' => 'Cinzel:wght@500;600;700',
                'Lora' => 'Lora:ital,wght@0,500;0,600;0,700;1,500',
                'Libre Baskerville' => 'Libre+Baskerville:ital,wght@0,400;0,700;1,400',
                default => 'Cormorant+Garamond:ital,wght@0,500;0,600;0,700;1,500',
            },
            match ($brand['body_font'] ?? 'Plus Jakarta Sans') {
                'Inter' => 'Inter:wght@400;500;600;700',
                'DM Sans' => 'DM+Sans:wght@400;500;600;700',
                'Outfit' => 'Outfit:wght@400;500;600;700',
                default => 'Plus+Jakarta+Sans:wght@400;500;600;700',
            },
            match ($brand['mono_font'] ?? 'JetBrains Mono') {
                'IBM Plex Mono' => 'IBM+Plex+Mono:wght@400;500;600',
                'Space Mono' => 'Space+Mono:wght@400;700',
                default => 'JetBrains+Mono:wght@400;500;600',
            },
        ];

        return 'https://fonts.googleapis.com/css2?family='.implode('&family=', $families).'&display=swap';
    }

    /**
     * Render CSS custom properties for the Laravel Public Website layout.
     */
    public function renderPublicCssVariables(?int $organizationId = null): string
    {
        $theme = $this->getTheme($organizationId);
        $brand = $theme['brand'];
        $web = $theme['web'];
        $fonts = $this->fontCatalog();

        $serifStack = $fonts['heading'][$brand['heading_font']] ?? $fonts['heading']['Cormorant Garamond'];
        $sansStack = $fonts['body'][$brand['body_font']] ?? $fonts['body']['Plus Jakarta Sans'];
        $monoStack = $fonts['mono'][$brand['mono_font']] ?? $fonts['mono']['JetBrains Mono'];

        $vars = [
            '--font-serif' => $serifStack,
            '--font-sans' => $sansStack,
            '--font-mono' => $monoStack,
            '--color-alabaster' => $web['canvas_bg'],
            '--color-ivory' => '#FAF7F2',
            '--color-linen' => $web['surface_linen'],
            '--color-stone' => $web['surface_linen'],
            '--color-stone-warm' => $web['stone_warm'],
            '--color-stone-dark' => $web['border_sandstone'],
            '--color-sandstone' => $web['border_sandstone'],
            '--color-obsidian' => $web['text_primary'],
            '--color-charcoal' => $web['text_secondary'],
            '--color-sanctuary' => $web['sanctuary_dark'],
            '--color-midnight' => $web['footer_dark_bg'],
            '--color-emerald-deep' => $web['primary_brand'],
            '--color-forest' => $web['primary_brand'],
            '--color-brass' => $web['accent_gold'],
            '--color-brass-light' => $web['accent_gold_light'],
            '--color-amber-burnt' => $web['amber_burnt'],
            '--color-aurora-emerald' => $web['aurora_emerald'],
            '--color-aurora-teal' => $web['aurora_teal'],
            '--color-aurora-indigo' => $web['aurora_indigo'],
            '--color-aurora-violet' => $web['aurora_violet'],
            '--color-aurora-rose' => $web['aurora_rose'],
            '--color-aurora-amber' => $web['aurora_amber'],
            '--hcn-canvas-bg' => $web['canvas_bg'],
            '--hcn-card-surface' => $web['card_surface'],
            '--hcn-hero-dark-bg' => $web['hero_dark_bg'],
            '--hcn-footer-dark-bg' => $web['footer_dark_bg'],
            '--hcn-header-scrolled-bg' => $web['header_scrolled_bg'],
            '--hcn-btn-start' => $web['button_grad_start'],
            '--hcn-btn-mid' => $web['button_grad_mid'],
            '--hcn-btn-end' => $web['button_grad_end'],
            '--hcn-btn-text' => $web['button_text'],
            '--hcn-announcement-start' => $web['announcement_start'],
            '--hcn-announcement-end' => $web['announcement_end'],
            '--hcn-card-radius' => ((int) $brand['card_radius_px']).'px',
            '--hcn-btn-radius' => ((int) $brand['button_radius_px']).'px',
            '--hcn-glass-blur' => ((int) $brand['glass_blur_px']).'px',
        ];

        $css = ':root { '.$this->compileVarDeclarations($vars).' }';
        if (empty($brand['enable_aurora_animations'])) {
            $css .= ' .aurora-orb, .aurora-orb-slow, .gradient-text-luxury, .gradient-text-vivid, .marquee-track, .ken-burns-bg { animation: none !important; }';
        }

        return $css;
    }

    /**
     * Render CSS custom properties for the Laravel Admin Control Centre Backend layout.
     */
    public function renderAdminCssVariables(?int $organizationId = null): string
    {
        $theme = $this->getTheme($organizationId);
        $brand = $theme['brand'];
        $admin = $theme['admin'];
        $fonts = $this->fontCatalog();

        $serifStack = $fonts['heading'][$brand['heading_font']] ?? $fonts['heading']['Cormorant Garamond'];
        $sansStack = $fonts['body'][$brand['body_font']] ?? $fonts['body']['Plus Jakarta Sans'];
        $monoStack = $fonts['mono'][$brand['mono_font']] ?? $fonts['mono']['JetBrains Mono'];

        $vars = [
            '--font-serif' => $serifStack,
            '--font-sans' => $sansStack,
            '--font-mono' => $monoStack,
            '--color-alabaster' => $admin['workspace_bg'],
            '--color-ivory' => '#FAF7F2',
            '--color-linen' => $admin['surface_linen'],
            '--color-stone' => $admin['surface_linen'],
            '--color-stone-dark' => $admin['border_color'],
            '--color-sandstone' => $admin['border_color'],
            '--color-obsidian' => $admin['text_primary'],
            '--color-charcoal' => $admin['text_secondary'],
            '--color-midnight' => $admin['sidebar_bg_mid'],
            '--color-sanctuary' => $admin['sidebar_bg_end'],
            '--color-emerald-deep' => $admin['accent_primary'],
            '--color-forest' => $admin['accent_primary'],
            '--color-brass' => $admin['accent_gold'],
            '--color-brass-light' => $admin['accent_gold_light'],
            '--color-aurora-emerald' => $admin['sidebar_active_start'],
            '--color-aurora-indigo' => $admin['accent_secondary'],
            '--color-aurora-rose' => $admin['accent_danger'],
            '--hcn-canvas-bg' => $admin['workspace_bg'],
            '--hcn-card-surface' => $admin['card_bg'],
            '--hcn-admin-header-bg' => $admin['header_bg'],
            '--hcn-admin-sidebar-start' => $admin['sidebar_bg_start'],
            '--hcn-admin-sidebar-mid' => $admin['sidebar_bg_mid'],
            '--hcn-admin-sidebar-end' => $admin['sidebar_bg_end'],
            '--hcn-admin-sidebar-text' => $admin['sidebar_text'],
            '--hcn-admin-active-start' => $admin['sidebar_active_start'],
            '--hcn-admin-active-end' => $admin['sidebar_active_end'],
            '--hcn-admin-banner-global-start' => $admin['banner_global_start'],
            '--hcn-admin-banner-global-end' => $admin['banner_global_end'],
            '--hcn-admin-banner-prop-start' => $admin['banner_property_start'],
            '--hcn-admin-banner-prop-end' => $admin['banner_property_end'],
            '--hcn-btn-start' => $admin['accent_primary'],
            '--hcn-btn-mid' => $admin['accent_secondary'],
            '--hcn-btn-end' => $admin['accent_gold'],
            '--hcn-btn-text' => '#FFFFFF',
            '--hcn-card-radius' => ((int) $brand['card_radius_px']).'px',
            '--hcn-btn-radius' => ((int) $brand['button_radius_px']).'px',
            '--hcn-glass-blur' => ((int) $brand['glass_blur_px']).'px',
        ];

        return ':root { '.$this->compileVarDeclarations($vars).' }';
    }

    /**
     * Build the public API payload consumed by the Flutter app & external frontends.
     *
     * @return array<string, mixed>
     */
    public function publicThemePayload(?int $organizationId = null): array
    {
        $theme = $this->getTheme($organizationId);

        return [
            'active_preset' => $theme['active_preset'],
            'brand' => $theme['brand'],
            'app' => $theme['app'],
            'web' => $theme['web'],
        ];
    }

    public function sanitizeHex(mixed $value, string $fallback): string
    {
        if (! is_string($value)) {
            return strtoupper($fallback);
        }

        $trimmed = trim($value);
        if (preg_match('/^#?([0-9A-Fa-f]{6})$/', $trimmed, $m)) {
            return '#'.strtoupper($m[1]);
        }
        if (preg_match('/^#?([0-9A-Fa-f]{3})$/', $trimmed, $m)) {
            $c = strtoupper($m[1]);

            return '#'.$c[0].$c[0].$c[1].$c[1].$c[2].$c[2];
        }

        return strtoupper($fallback);
    }

    /**
     * @param  array<string, mixed>  $theme
     * @return array<string, mixed>
     */
    public function sanitizeTheme(array $theme): array
    {
        $defaults = $this->defaults();
        $fonts = $this->fontCatalog();

        $brandDefaults = $defaults['brand'];
        $brandIn = is_array($theme['brand'] ?? null) ? $theme['brand'] : [];

        $headingFont = (string) ($brandIn['heading_font'] ?? $brandDefaults['heading_font']);
        if (! isset($fonts['heading'][$headingFont])) {
            $headingFont = $brandDefaults['heading_font'];
        }

        $bodyFont = (string) ($brandIn['body_font'] ?? $brandDefaults['body_font']);
        if (! isset($fonts['body'][$bodyFont])) {
            $bodyFont = $brandDefaults['body_font'];
        }

        $monoFont = (string) ($brandIn['mono_font'] ?? $brandDefaults['mono_font']);
        if (! isset($fonts['mono'][$monoFont])) {
            $monoFont = $brandDefaults['mono_font'];
        }

        $clean = [
            'active_preset' => is_string($theme['active_preset'] ?? null) ? trim($theme['active_preset']) : 'custom',
            'brand' => [
                'monogram' => mb_substr(trim((string) ($brandIn['monogram'] ?? $brandDefaults['monogram'])) ?: 'HCN', 0, 6),
                'brand_title' => mb_substr(trim((string) ($brandIn['brand_title'] ?? $brandDefaults['brand_title'])) ?: 'HCN Hospitality', 0, 60),
                'brand_subtitle' => mb_substr(trim((string) ($brandIn['brand_subtitle'] ?? $brandDefaults['brand_subtitle'])), 0, 80),
                'admin_subtitle' => mb_substr(trim((string) ($brandIn['admin_subtitle'] ?? $brandDefaults['admin_subtitle'])), 0, 60),
                'logo_url' => mb_substr(trim((string) ($brandIn['logo_url'] ?? '')), 0, 500),
                'favicon_url' => mb_substr(trim((string) ($brandIn['favicon_url'] ?? '')), 0, 500),
                'splash_tagline' => mb_substr(trim((string) ($brandIn['splash_tagline'] ?? $brandDefaults['splash_tagline'])), 0, 90),
                'splash_loading_text' => mb_substr(trim((string) ($brandIn['splash_loading_text'] ?? $brandDefaults['splash_loading_text'])), 0, 80),
                'heading_font' => $headingFont,
                'body_font' => $bodyFont,
                'mono_font' => $monoFont,
                'card_radius_px' => max(8, min(36, (int) ($brandIn['card_radius_px'] ?? $brandDefaults['card_radius_px']))),
                'button_radius_px' => max(8, min(999, (int) ($brandIn['button_radius_px'] ?? $brandDefaults['button_radius_px']))),
                'glass_blur_px' => max(0, min(36, (int) ($brandIn['glass_blur_px'] ?? $brandDefaults['glass_blur_px']))),
                'enable_aurora_animations' => (bool) ($brandIn['enable_aurora_animations'] ?? true),
                'enable_entry_curtain' => (bool) ($brandIn['enable_entry_curtain'] ?? true),
            ],
            'web' => [],
            'admin' => [],
            'app' => [],
        ];

        foreach ($defaults['web'] as $key => $defaultHex) {
            $clean['web'][$key] = $this->sanitizeHex($theme['web'][$key] ?? null, $defaultHex);
        }

        foreach ($defaults['admin'] as $key => $defaultHex) {
            $clean['admin'][$key] = $this->sanitizeHex($theme['admin'][$key] ?? null, $defaultHex);
        }

        $appIn = is_array($theme['app'] ?? null) ? $theme['app'] : [];
        foreach ($defaults['app'] as $key => $defaultVal) {
            if (is_bool($defaultVal)) {
                $clean['app'][$key] = (bool) ($appIn[$key] ?? $defaultVal);
            } elseif (is_int($defaultVal)) {
                $rawInt = (int) ($appIn[$key] ?? $defaultVal);
                $clean['app'][$key] = match ($key) {
                    'card_radius' => max(8, min(36, $rawInt)),
                    'button_radius' => max(8, min(999, $rawInt)),
                    'splash_duration_ms' => max(800, min(6000, $rawInt)),
                    default => $rawInt,
                };
            } else {
                $clean['app'][$key] = $this->sanitizeHex($appIn[$key] ?? null, (string) $defaultVal);
            }
        }

        return $clean;
    }

    /**
     * @param  array<string, string>  $vars
     */
    private function compileVarDeclarations(array $vars): string
    {
        $parts = [];
        foreach ($vars as $name => $val) {
            $parts[] = "{$name}: {$val};";
        }

        return implode(' ', $parts);
    }

    /**
     * @return array<string, mixed>
     */
    private function buildUnifiedPresetPatch(
        string $presetKey,
        string $canvas,
        string $linen,
        string $border,
        string $ink,
        string $secondaryInk,
        string $primary,
        string $secondary,
        string $gold,
        string $goldLight,
        string $darkStart,
        string $darkMid,
        string $darkEnd,
        string $aurora1,
        string $aurora2,
        string $aurora3,
        string $headingFont
    ): array {
        $base = $this->defaults();
        $base['active_preset'] = $presetKey;
        $base['brand']['heading_font'] = $headingFont;

        $base['web'] = array_merge($base['web'], [
            'canvas_bg' => $canvas,
            'surface_linen' => $linen,
            'stone_warm' => $linen,
            'border_sandstone' => $border,
            'text_primary' => $ink,
            'text_secondary' => $secondaryInk,
            'primary_brand' => $primary,
            'accent_gold' => $gold,
            'accent_gold_light' => $goldLight,
            'hero_dark_bg' => $darkStart,
            'footer_dark_bg' => $darkMid,
            'sanctuary_dark' => $darkEnd,
            'aurora_emerald' => $aurora1,
            'aurora_indigo' => $aurora2,
            'aurora_teal' => $aurora3,
            'button_grad_start' => $primary,
            'button_grad_mid' => $secondary,
            'button_grad_end' => $gold,
            'button_text' => $canvas,
            'header_scrolled_bg' => $canvas,
            'announcement_start' => $darkMid,
            'announcement_end' => $primary,
        ]);

        return $this->syncAdminAndAppFromWeb($base);
    }
}
