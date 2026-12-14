<?php

namespace Tests\Feature;

use App\Livewire\Admin\ThemeCustomizer;
use App\Models\User;
use App\Services\ModuleManagerService;
use App\Services\ThemeManagerService;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class ThemeSystemAndBootstrapTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $modules = app(ModuleManagerService::class);
        foreach ([ModuleManagerService::MODULE_DINING_ACTIVITIES, ModuleManagerService::MODULE_GOOGLE_REVIEWS] as $key) {
            if (! $modules->isDirectoryPresent($key) && ($pkg = $modules->findPackageArchivePath($key))) {
                $modules->installFromArchive($pkg, true);
            }
        }
        $this->seed(DatabaseSeeder::class);
    }

    protected function tearDown(): void
    {
        $modules = app(ModuleManagerService::class);
        foreach ([ModuleManagerService::MODULE_DINING_ACTIVITIES, ModuleManagerService::MODULE_GOOGLE_REVIEWS] as $key) {
            if (! $modules->isDirectoryPresent($key) && ($pkg = $modules->findPackageArchivePath($key))) {
                $modules->installFromArchive($pkg, true);
            }
        }
        parent::tearDown();
    }

    public function test_theme_manager_service_sanitizes_tokens_applies_presets_and_syncs_scopes(): void
    {
        $themes = app(ThemeManagerService::class);

        $defaults = $themes->getTheme();
        $this->assertSame('calcutta_aurora', $defaults['active_preset']);
        $this->assertSame('#FAF7F2', $defaults['web']['canvas_bg']);
        $this->assertSame('#0F5E4E', $defaults['app']['primary']);

        // Shorthand & invalid hex sanitization
        $this->assertSame('#AABBCC', $themes->sanitizeHex('#abc', '#000000'));
        $this->assertSame('#123456', $themes->sanitizeHex('123456', '#000000'));
        $this->assertSame('#FAF7F2', $themes->sanitizeHex('not-a-hex', '#faf7f2'));

        // Apply Royal Ivory & Gold preset
        $themes->applyPreset('royal_ivory_gold');
        $applied = $themes->getTheme();
        $this->assertSame('royal_ivory_gold', $applied['active_preset']);
        $this->assertSame('#7C2D12', $applied['web']['primary_brand']);
        $this->assertSame('#7C2D12', $applied['admin']['accent_primary']);
        $this->assertSame('#7C2D12', $applied['app']['primary']);
        $this->assertSame('Playfair Display', $applied['brand']['heading_font']);

        // Sync Admin & Flutter App from custom Website colors
        $applied['web']['primary_brand'] = '#1E3A8A';
        $applied['web']['accent_gold'] = '#D97706';
        $synced = $themes->syncAdminAndAppFromWeb($applied);
        $this->assertSame('#1E3A8A', $synced['admin']['accent_primary']);
        $this->assertSame('#1E3A8A', $synced['app']['primary']);
        $this->assertSame('#D97706', $synced['app']['accent_gold']);

        // Reset back to Calcutta Aurora defaults
        $themes->resetToDefaults();
        $reset = $themes->getTheme();
        $this->assertSame('calcutta_aurora', $reset['active_preset']);
        $this->assertSame('#0F5E4E', $reset['web']['primary_brand']);
    }

    public function test_admin_theme_studio_customizes_public_website_admin_backend_and_flutter_app(): void
    {
        $owner = User::where('email', 'owner@hcnguesthouse.com')->firstOrFail();

        $this->actingAs($owner)
            ->get(route('admin.theme'))
            ->assertOk()
            ->assertSee('Theme, Colors & Brand Studio');

        Livewire::actingAs($owner)
            ->test(ThemeCustomizer::class)
            ->call('switchTab', 'web_theme')
            ->assertSet('activeTab', 'web_theme')
            ->set('brand.monogram', 'RGH')
            ->set('brand.brand_title', 'Royal Grand HCN')
            ->set('web.canvas_bg', '#FCF9F2')
            ->set('web.primary_brand', '#7C2D12')
            ->set('admin.accent_primary', '#1E3A8A')
            ->set('admin.sidebar_bg_mid', '#140C08')
            ->set('app.primary', '#064E3B')
            ->set('app.splash_halo_color', '#F3D78A')
            ->set('app.dark_mode_default', true)
            ->call('saveTheme')
            ->assertSet('activePreset', 'custom')
            ->assertDispatched('hcn-admin-theme-updated');

        // Verify Public Front Website injects dynamic CSS variables & monogram
        $this->get('/')
            ->assertOk()
            ->assertSee('id="hcn-dynamic-public-theme"', false)
            ->assertSee('--color-alabaster: #FCF9F2;', false)
            ->assertSee('--color-emerald-deep: #7C2D12;', false)
            ->assertSee('RGH');

        // Verify Admin Backend Panel injects dynamic Admin CSS variables
        $this->actingAs($owner)
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('id="hcn-dynamic-admin-theme"', false)
            ->assertSee('--color-emerald-deep: #1E3A8A;', false)
            ->assertSee('--hcn-admin-sidebar-mid: #140C08;', false);

        // Verify Dedicated Flutter Theme API & Bootstrap Endpoint expose live tokens
        $this->getJson('/api/v1/theme')
            ->assertOk()
            ->assertJsonPath('data.active_preset', 'custom')
            ->assertJsonPath('data.brand.monogram', 'RGH')
            ->assertJsonPath('data.brand.brand_title', 'Royal Grand HCN')
            ->assertJsonPath('data.app.primary', '#064E3B')
            ->assertJsonPath('data.app.splash_halo_color', '#F3D78A')
            ->assertJsonPath('data.app.dark_mode_default', true);

        $this->getJson('/api/v1/bootstrap')
            ->assertOk()
            ->assertJsonPath('data.theme.brand.monogram', 'RGH')
            ->assertJsonPath('data.theme.app.primary', '#064E3B')
            ->assertJsonPath('data.modules_meta.dining_and_activities.is_installed', true)
            ->assertJsonPath('data.modules_meta.dining_and_activities.is_active', true);
    }

    public function test_customer_cannot_access_admin_theme_studio(): void
    {
        $guestUser = User::factory()->create([
            'account_type' => 'guest',
            'is_active' => true,
        ]);

        // Guest accounts are redirected away from /admin/* by admin middleware
        $this->actingAs($guestUser)
            ->get(route('admin.theme'))
            ->assertRedirect();

        // Unprivileged staff accounts receive 403 Forbidden from ThemeCustomizer::mount()
        $unprivilegedStaff = User::factory()->create([
            'account_type' => 'staff',
            'is_active' => true,
        ]);

        $this->actingAs($unprivilegedStaff)
            ->get(route('admin.theme'))
            ->assertForbidden();
    }

    public function test_bootstrap_marks_uninstalled_modules_strictly_inactive_for_flutter_app(): void
    {
        $modules = app(ModuleManagerService::class);
        $modules->uninstallModule(ModuleManagerService::MODULE_DINING_ACTIVITIES);

        $this->getJson('/api/v1/bootstrap')
            ->assertOk()
            ->assertJsonPath('data.modules.dining_and_activities', false)
            ->assertJsonPath('data.modules_meta.dining_and_activities.is_installed', false)
            ->assertJsonPath('data.modules_meta.dining_and_activities.is_active', false)
            ->assertJsonPath('data.dining_and_activities', null);
    }
}
