<?php

namespace Tests\Feature;

use App\Livewire\Admin\SeoManager;
use App\Livewire\Admin\WebsiteCmsManager;
use App\Models\CmsSetting;
use App\Models\SeoPage;
use App\Models\SeoRedirect;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class WebsiteCmsAndSeoBackendTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_admin_can_edit_website_hero_and_faqs_in_cms_studio_and_see_changes_live(): void
    {
        $owner = User::query()->where('email', 'owner@hcnguesthouse.com')->firstOrFail();

        Livewire::actingAs($owner)
            ->test(WebsiteCmsManager::class)
            ->set('homeHero.headline_gradient', 'artisanal heritage suites')
            ->call('saveGlobalAndHero')
            ->assertHasNoErrors();

        Livewire::actingAs($owner)
            ->test(WebsiteCmsManager::class)
            ->set('newFaqCategory', 'Hospital Care')
            ->set('newFaqQuestion', 'Is 24x7 ambulance desk coordination available at Mukundapur?')
            ->set('newFaqAnswer', 'Yes, our Mukundapur front desk assists medical families round the clock.')
            ->call('addFaq')
            ->assertHasNoErrors();

        $heroRow = CmsSetting::query()->where('section_key', 'home_hero')->firstOrFail();
        $this->assertSame('artisanal heritage suites', $heroRow->content_json['headline_gradient']);

        $this->get('/')
            ->assertOk()
            ->assertSee('artisanal heritage suites');

        $this->get('/faq')
            ->assertOk()
            ->assertSee('Is 24x7 ambulance desk coordination available at Mukundapur?')
            ->assertSee('FAQPage', false);
    }

    public function test_admin_seo_suite_updates_meta_tags_verification_sitemap_robots_and_redirects(): void
    {
        $owner = User::query()->where('email', 'owner@hcnguesthouse.com')->firstOrFail();
        $homeSeo = SeoPage::query()->where('route_key', 'home')->firstOrFail();

        Livewire::actingAs($owner)
            ->test(SeoManager::class)
            ->call('selectPage', $homeSeo->id)
            ->set('metaTitle', 'HCN Kolkata Stays | Custom Verified SEO Title')
            ->set('metaDescription', 'Custom meta description crafted inside HCN Backend SEO Suite for Kolkata travelers and medical families.')
            ->call('saveSeoPage')
            ->set('seoGlobal.google_site_verification', 'gsc-token-hcn-2026')
            ->set('seoGlobal.robots_custom_rules', 'Disallow: /internal-staging/')
            ->call('saveGlobalSeo')
            ->set('redirectSource', '/legacy-kolkata')
            ->set('redirectTarget', '/properties')
            ->set('redirectCode', 301)
            ->call('createRedirect')
            ->assertHasNoErrors();

        $this->get('/')
            ->assertOk()
            ->assertSee('HCN Kolkata Stays | Custom Verified SEO Title', false)
            ->assertSee('gsc-token-hcn-2026', false)
            ->assertSee('application/ld+json', false);

        $this->get('/sitemap.xml')
            ->assertOk()
            ->assertSee('/properties/hcn-guest-house-mukundapur', false);

        $this->get('/robots.txt')
            ->assertOk()
            ->assertSee('Disallow: /internal-staging/', false);

        $this->get('/legacy-kolkata')
            ->assertStatus(301)
            ->assertRedirect('/properties');

        $redirect = SeoRedirect::query()->where('source_path', '/legacy-kolkata')->firstOrFail();
        $this->assertSame(1, (int) $redirect->hits_count);
    }

    public function test_unauthorized_roles_cannot_access_website_cms_or_seo_modules(): void
    {
        $housekeeping = User::query()->where('email', 'housekeeping.muk@hcnguesthouse.com')->firstOrFail();
        $auditor = User::query()->where('email', 'auditor@hcnguesthouse.com')->firstOrFail();

        $this->actingAs($housekeeping)->get('/admin/website-cms')->assertForbidden();
        $this->actingAs($housekeeping)->get('/admin/seo')->assertForbidden();

        $this->actingAs($auditor)->get('/admin/website-cms')->assertForbidden();
        $this->actingAs($auditor)->get('/admin/seo')->assertForbidden();
    }

    public function test_public_and_admin_shells_include_ata_credit_link_and_fixed_desktop_menu_slider(): void
    {
        $owner = User::query()->where('email', 'owner@hcnguesthouse.com')->firstOrFail();

        $this->get('/')
            ->assertOk()
            ->assertSee('https://ataanalytiqpvt.com/', false)
            ->assertSee('Developed and designed by')
            ->assertSee('ATA ANALYTIQ PVT LTD');

        $this->actingAs($owner)
            ->get('/admin')
            ->assertOk()
            ->assertSee('HCN Group Portfolio Dashboard')
            ->assertSee('custom-menu-slider', false)
            ->assertSee('lg:overflow-hidden', false)
            ->assertSee('https://ataanalytiqpvt.com/', false)
            ->assertSee('ATA ANALYTIQ PVT LTD');
    }
}
