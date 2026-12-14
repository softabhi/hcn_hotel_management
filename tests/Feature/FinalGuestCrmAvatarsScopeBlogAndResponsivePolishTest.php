<?php

namespace Tests\Feature;

use App\Enums\BookingStatus;
use App\Livewire\Admin\GuestCrmManager;
use App\Livewire\Admin\ProfileSecurity;
use App\Livewire\Admin\PropertySwitcher;
use App\Livewire\Admin\StaffAccessManager;
use App\Livewire\PublicSite\GuestPortalPage;
use App\Models\Booking;
use App\Models\Guest;
use App\Models\Property;
use App\Models\Role;
use App\Models\RoomType;
use App\Models\User;
use App\Models\UserPropertyAssignment;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use Tests\TestCase;

class FinalGuestCrmAvatarsScopeBlogAndResponsivePolishTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_guest_crm_supports_create_view_edit_photo_upload_and_admin_only_delete(): void
    {
        Storage::fake('public');

        $owner = User::query()->where('email', 'owner@hcnguesthouse.com')->firstOrFail();
        $manager = User::query()->where('email', 'manager.mukundapur@hcnguesthouse.com')->firstOrFail();
        $frontDesk = User::query()->where('email', 'frontdesk.muk@hcnguesthouse.com')->firstOrFail();
        $mukundapur = Property::query()->where('code', 'HCN-MUK')->firstOrFail();

        // Admin sees + Add New Guest + Delete buttons and S.No. column on /admin/guests
        $this->actingAs($owner)
            ->get('/admin/guests')
            ->assertOk()
            ->assertSee('+ Add New Guest')
            ->assertSee('S.No.')
            ->assertSee('Delete');

        // Front desk sees + Add New Guest / Edit / View, but NOT Delete button
        $this->actingAs($frontDesk)
            ->get('/admin/guests')
            ->assertOk()
            ->assertSee('+ Add New Guest')
            ->assertDontSee('wire:click="deleteGuest(');

        // Create a new guest with uploaded profile photo
        $photo = UploadedFile::fake()->image('royal-guest.jpg', 320, 320);

        Livewire::actingAs($owner)
            ->test(GuestCrmManager::class)
            ->call('openCreateGuestModal')
            ->assertSet('showGuestModal', true)
            ->assertSet('guestModalMode', 'create')
            ->set('guestFullName', 'Maharani Soumitra Devi')
            ->set('guestCountryCode', '+91')
            ->set('guestPhone', '9830099123')
            ->set('guestEmail', 'soumitra.devi@example.com')
            ->set('guestPrimaryPropertyId', $mukundapur->id)
            ->set('guestGender', 'female')
            ->set('guestCity', 'Kolkata')
            ->set('guestState', 'West Bengal')
            ->set('guestVipStatus', 'vip')
            ->set('guestCompanyName', 'Bengal Heritage Trust')
            ->set('guestPhotoUpload', $photo)
            ->call('saveGuest')
            ->assertHasNoErrors()
            ->assertSet('showGuestModal', false);

        $guest = Guest::query()->where('normalized_email', 'soumitra.devi@example.com')->firstOrFail();
        $this->assertSame('Maharani Soumitra Devi', $guest->full_name);
        $this->assertSame('female', $guest->gender);
        $this->assertSame('vip', $guest->vip_status);
        $this->assertNotNull($guest->profile_photo_path);
        $this->assertStringStartsWith('/storage/avatars/guests/', (string) $guest->profile_photo_path);
        $this->assertNotNull($guest->resolvedProfilePhotoUrl());

        // Link a customer user account to verify bidirectional sync on edit & delete
        $linkedUser = User::query()->create([
            'organization_id' => $owner->organization_id,
            'guest_id' => $guest->id,
            'name' => $guest->full_name,
            'email' => 'soumitra.devi@example.com',
            'phone' => $guest->phone,
            'normalized_phone' => $guest->normalized_phone,
            'avatar_url' => $guest->profile_photo_path,
            'email_verified_at' => now(),
            'password' => Hash::make('Password@123!'),
            'is_active' => true,
        ]);

        // View 360 modal & Edit guest profile photo URL
        Livewire::actingAs($frontDesk)
            ->test(GuestCrmManager::class)
            ->call('viewGuest', $guest->id)
            ->assertSet('showGuestModal', true)
            ->assertSet('guestModalMode', 'view')
            ->call('editGuest', $guest->id)
            ->assertSet('guestModalMode', 'edit')
            ->set('guestFullName', 'Maharani Soumitra Devi Sen')
            ->set('guestPhotoUrl', '/images/avatars/royal-guest.svg')
            ->call('saveGuest')
            ->assertHasNoErrors();

        $guest->refresh();
        $linkedUser->refresh();
        $this->assertSame('Maharani Soumitra Devi Sen', $guest->full_name);
        $this->assertSame('/images/avatars/royal-guest.svg', $guest->profile_photo_path);
        $this->assertSame('/images/avatars/royal-guest.svg', $linkedUser->avatar_url);

        // Non-admin roles (front_desk & property_manager) MUST receive 403 when attempting deleteGuest
        Livewire::actingAs($frontDesk)
            ->test(GuestCrmManager::class)
            ->call('deleteGuest', $guest->id)
            ->assertForbidden();

        Livewire::actingAs($manager)
            ->test(GuestCrmManager::class)
            ->call('deleteGuest', $guest->id)
            ->assertForbidden();

        $this->assertDatabaseHas('guests', ['id' => $guest->id]);

        // Checked-in booking blocks deletion safely even for Admin
        $checkedInBooking = Booking::query()->where('status', BookingStatus::CheckedIn->value)->first();
        if ($checkedInBooking) {
            Livewire::actingAs($owner)
                ->test(GuestCrmManager::class)
                ->call('deleteGuest', $checkedInBooking->guest_id)
                ->assertSee('Checked-In');

            $this->assertDatabaseHas('guests', ['id' => $checkedInBooking->guest_id]);
        }

        // Global Admin cleanly deletes guest without CheckedIn stay and unlinks users.guest_id
        Livewire::actingAs($owner)
            ->test(GuestCrmManager::class)
            ->call('deleteGuest', $guest->id)
            ->assertHasNoErrors();

        $this->assertDatabaseMissing('guests', ['id' => $guest->id]);
        $this->assertNull($linkedUser->fresh()->guest_id);
    }

    public function test_profile_photos_work_across_all_role_users_staff_manager_guest_portal_and_flutter_api(): void
    {
        Storage::fake('public');

        $owner = User::query()->where('email', 'owner@hcnguesthouse.com')->firstOrFail();
        $chef = User::query()->where('email', 'kitchen.muk@hcnguesthouse.com')->firstOrFail();
        $mukundapur = Property::query()->where('code', 'HCN-MUK')->firstOrFail();
        $stewardRole = Role::query()->where('slug', 'service_steward')->firstOrFail();

        // 1. Role user (Kitchen Chef) uploads & removes avatar via /admin/profile
        Livewire::actingAs($chef)
            ->test(ProfileSecurity::class)
            ->set('profileName', 'Executive Chef Debashis Roy')
            ->set('avatarUpload', UploadedFile::fake()->image('chef-avatar.png', 240, 240))
            ->call('updateProfileDetails')
            ->assertHasNoErrors();

        $chef->refresh();
        $this->assertStringStartsWith('/storage/avatars/users/', (string) $chef->avatar_url);

        // Top-right Admin Header renders Chef's resolved avatar photo
        $this->actingAs($chef)
            ->get('/admin/profile')
            ->assertOk()
            ->assertSee($chef->avatar_url);

        Livewire::actingAs($chef)
            ->test(ProfileSecurity::class)
            ->call('removeAvatar')
            ->assertHasNoErrors();
        $this->assertNull($chef->fresh()->avatar_url);

        // 2. StaffAccessManager creates staff with avatar and edits staff avatar via modal
        Livewire::actingAs($owner)
            ->test(StaffAccessManager::class)
            ->set('name', 'Nandini Bose')
            ->set('email', 'nandini.steward@hcnguesthouse.com')
            ->set('phone', '+91 98300 44556')
            ->set('password', 'Password@123!')
            ->set('roleId', $stewardRole->id)
            ->set('propertyId', $mukundapur->id)
            ->set('avatarUpload', UploadedFile::fake()->image('nandini.jpg', 200, 200))
            ->call('createStaffMember')
            ->assertHasNoErrors();

        $newStaff = User::query()->where('email', 'nandini.steward@hcnguesthouse.com')->firstOrFail();
        $this->assertStringStartsWith('/storage/avatars/staff/', (string) $newStaff->avatar_url);

        $assignment = UserPropertyAssignment::query()->where('user_id', $newStaff->id)->firstOrFail();

        Livewire::actingAs($owner)
            ->test(StaffAccessManager::class)
            ->call('openEditStaffModal', $assignment->id)
            ->assertSet('showEditStaffModal', true)
            ->set('editStaffName', 'Nandini Bose (Senior Host)')
            ->set('editStaffAvatarUrl', '/images/avatars/concierge-host.svg')
            ->call('saveEditedStaffMember')
            ->assertHasNoErrors();

        $newStaff->refresh();
        $this->assertSame('Nandini Bose (Senior Host)', $newStaff->name);
        $this->assertSame('/images/avatars/concierge-host.svg', $newStaff->avatar_url);

        // 3. Guest Portal (/account) & Customer REST API (/api/v1/auth/profile) avatar sync
        $guestRecord = Guest::query()->create([
            'organization_id' => $owner->organization_id,
            'primary_property_id' => $mukundapur->id,
            'full_name' => 'Ritam Chatterjee',
            'email' => 'ritam.guest@example.com',
            'normalized_email' => 'ritam.guest@example.com',
            'country_code' => '+91',
            'phone' => '9830088112',
            'normalized_phone' => '+919830088112',
            'state' => 'West Bengal',
        ]);

        $rawToken = 'ritam-flutter-test-token-123';
        $customerUser = User::query()->create([
            'organization_id' => $owner->organization_id,
            'guest_id' => $guestRecord->id,
            'name' => 'Ritam Chatterjee',
            'email' => 'ritam.guest@example.com',
            'phone' => '9830088112',
            'normalized_phone' => '+919830088112',
            'email_verified_at' => now(),
            'password' => Hash::make('Password@123!'),
            'is_active' => true,
            'api_token_hash' => hash('sha256', $rawToken),
        ]);

        Livewire::actingAs($customerUser)
            ->test(GuestPortalPage::class)
            ->set('profileName', 'Ritam Chatterjee')
            ->set('profilePhone', '9830088112')
            ->set('profileState', 'West Bengal')
            ->set('profilePhotoUpload', UploadedFile::fake()->image('ritam-web.jpg', 240, 240))
            ->call('updateProfile')
            ->assertHasNoErrors();

        $customerUser->refresh();
        $guestRecord->refresh();
        $this->assertNotNull($customerUser->avatar_url);
        $this->assertSame($customerUser->avatar_url, $guestRecord->profile_photo_path);

        // Update via Flutter JSON PUT /api/v1/auth/profile with crest URL
        $putResp = $this->withHeader('Authorization', 'Bearer '.$rawToken)
            ->putJson('/api/v1/auth/profile', [
                'name' => 'Ritam Chatterjee',
                'phone' => '9830088112',
                'state' => 'West Bengal',
                'avatar_url' => '/images/avatars/royal-guest.svg',
            ])
            ->assertOk()
            ->assertJsonPath('success', true);

        $this->assertStringEndsWith('/images/avatars/royal-guest.svg', (string) $putResp->json('data.user.avatar_url'));
        $this->assertStringEndsWith('/images/avatars/royal-guest.svg', (string) $putResp->json('data.guest.profile_photo_url'));

        // Multipart POST /api/v1/auth/profile with file upload also works
        $postResp = $this->withHeader('Authorization', 'Bearer '.$rawToken)
            ->post('/api/v1/auth/profile', [
                'name' => 'Ritam Chatterjee',
                'avatar' => UploadedFile::fake()->image('ritam-mobile.png', 200, 200),
            ], ['Accept' => 'application/json'])
            ->assertOk()
            ->assertJsonPath('success', true);

        $this->assertStringContainsString('/storage/avatars/users/', (string) $postResp->json('data.user.avatar_url'));

        // Remove avatar via API
        $this->withHeader('Authorization', 'Bearer '.$rawToken)
            ->putJson('/api/v1/auth/profile', [
                'remove_avatar' => true,
            ])
            ->assertOk()
            ->assertJsonPath('data.user.avatar_url', null);
    }

    public function test_active_property_scope_is_strictly_visible_and_accessible_to_admin_only(): void
    {
        $owner = User::query()->where('email', 'owner@hcnguesthouse.com')->firstOrFail();
        $saltLake = Property::query()->where('code', 'HCN-SLK')->firstOrFail();

        // Global Admin sees Active Property Scope and can switch scope
        $this->actingAs($owner)
            ->get('/admin')
            ->assertOk()
            ->assertSee('Active Property Scope');

        Livewire::actingAs($owner)
            ->test(PropertySwitcher::class)
            ->set('selectedPropertyId', (string) $saltLake->id)
            ->assertRedirect();

        // Separate role users (including multi-property finance/auditor and single-property manager/desk/seo)
        // MUST NOT see Active Property Scope and MUST receive 403 if mutating PropertySwitcher
        $separateUserEmails = [
            'manager.mukundapur@hcnguesthouse.com',
            'frontdesk.muk@hcnguesthouse.com',
            'finance@hcnguesthouse.com',
            'auditor@hcnguesthouse.com',
            'seo@hcnguesthouse.com',
        ];

        foreach ($separateUserEmails as $email) {
            $staff = User::query()->where('email', $email)->firstOrFail();
            $this->assertFalse($staff->isAdminOnly(), "Expected {$email} to not be global admin.");

            $this->actingAs($staff)
                ->get('/admin/profile')
                ->assertOk()
                ->assertDontSee('Active Property Scope');

            Livewire::actingAs($staff)
                ->test(PropertySwitcher::class)
                ->set('selectedPropertyId', (string) $saltLake->id)
                ->assertForbidden();
        }
    }

    public function test_public_website_renders_rich_imagery_continuous_animations_and_responsive_layouts_on_all_pages(): void
    {
        $cssFiles = glob(public_path('build/assets/*.css')) ?: [];
        $this->assertNotEmpty($cssFiles);
        $compiledCss = file_get_contents($cssFiles[0]) ?: '';

        $this->assertStringContainsString('hcn-float-slow', $compiledCss);
        $this->assertStringContainsString('hcn-shimmer-sheen', $compiledCss);
        $this->assertStringContainsString('hcn-pulse-glow', $compiledCss);
        $this->assertStringContainsString('hcn-aurora-drift-bg', $compiledCss);

        // Verify SVG artwork files exist on disk
        foreach ([
            'images/hospitality/rooftop-infinity-pool.svg',
            'images/hospitality/kolkata-heritage-lounge.svg',
            'images/hospitality/concierge-welcome.svg',
            'images/hospitality/culinary-thali-art.svg',
            'images/avatars/royal-guest.svg',
            'images/avatars/concierge-host.svg',
        ] as $asset) {
            $this->assertFileExists(public_path($asset));
        }

        // Home page
        $this->get('/')
            ->assertOk()
            ->assertSee('rooftop-infinity-pool.svg')
            ->assertSee('kolkata-heritage-lounge.svg')
            ->assertSee('culinary-thali-art.svg')
            ->assertSee('concierge-welcome.svg')
            ->assertSee('hcn-float-slow')
            ->assertSee('hcn-shimmer-sheen');

        // Properties Discovery, Microsite & Room Detail
        $mukundapur = Property::query()->where('code', 'HCN-MUK')->firstOrFail();
        $roomType = RoomType::query()->where('property_id', $mukundapur->id)->firstOrFail();

        $this->get('/properties')
            ->assertOk()
            ->assertSee('kolkata-heritage-lounge.svg')
            ->assertSee('rooftop-infinity-pool.svg');

        $this->get('/properties/'.$mukundapur->slug)
            ->assertOk()
            ->assertSee('concierge-welcome.svg')
            ->assertSee('ken-burns-bg');

        $this->get('/properties/'.$mukundapur->slug.'/rooms/'.$roomType->slug)
            ->assertOk()
            ->assertSee('concierge-welcome.svg');

        // Offers, About, FAQ, Contact, Book, Policy
        $this->get('/offers')
            ->assertOk()
            ->assertSee('rooftop-infinity-pool.svg')
            ->assertSee('culinary-thali-art.svg');

        $this->get('/about')
            ->assertOk()
            ->assertSee('kolkata-heritage-lounge.svg')
            ->assertSee('mukundapur-suite.svg');

        $this->get('/faq')
            ->assertOk()
            ->assertSee('concierge-welcome.svg');

        $this->get('/contact')
            ->assertOk()
            ->assertSee('concierge-welcome.svg')
            ->assertSee('mukundapur-suite.svg');

        $this->get('/book')
            ->assertOk()
            ->assertSee('concierge-welcome.svg')
            ->assertSee('grid-cols-2 gap-2 text-xs sm:grid-cols-4');

        $this->get('/policies/terms')
            ->assertOk()
            ->assertSee('concierge-welcome.svg');
    }
}
