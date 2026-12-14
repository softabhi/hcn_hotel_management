<?php

namespace Tests\Feature;

use App\Enums\RoleSlug;
use App\Livewire\Admin\StaffAccessManager;
use App\Models\Booking;
use App\Models\Invoice;
use App\Models\Property;
use App\Models\Role;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class PropertyIsolationAndRbacTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_super_admin_sees_all_properties_and_consolidated_admin_routes(): void
    {
        $owner = User::query()->where('email', 'owner@hcnguesthouse.com')->firstOrFail();

        $this->actingAs($owner)
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('HCN Group Portfolio Dashboard');

        $adminRoutes = [
            'admin.properties',
            'admin.staff',
            'admin.inventory',
            'admin.calendar',
            'admin.bookings',
            'admin.rates',
            'admin.guests',
            'admin.finance',
            'admin.operations',
            'admin.notifications',
            'admin.reports',
            'admin.audit',
            'admin.profile',
        ];
        foreach ($adminRoutes as $routeName) {
            $this->actingAs($owner)->get(route($routeName))->assertOk();
        }

        $booking = Booking::query()->firstOrFail();
        $this->actingAs($owner)->get(route('admin.bookings.show', $booking))->assertOk();

        $invoice = Invoice::query()->firstOrFail();
        $this->get(route('documents.invoice', $invoice->public_token))->assertOk();

        $this->withToken('hcn-owner-dev-token')
            ->getJson('/api/v1/admin/properties')
            ->assertOk()
            ->assertJsonCount(3, 'data');
    }

    public function test_property_manager_cannot_access_another_propertys_booking_or_api_inventory(): void
    {
        $mukManager = User::query()->where('email', 'manager.mukundapur@hcnguesthouse.com')->firstOrFail();
        $mukProperty = Property::query()->where('code', 'HCN-MUK')->firstOrFail();
        $slkProperty = Property::query()->where('code', 'HCN-SLK')->firstOrFail();

        $mukBooking = Booking::query()->where('property_id', $mukProperty->id)->firstOrFail();
        $slkBooking = Booking::query()->where('property_id', $slkProperty->id)->firstOrFail();

        $this->actingAs($mukManager)
            ->get(route('admin.bookings.show', $mukBooking))
            ->assertOk();

        $this->actingAs($mukManager)
            ->get(route('admin.bookings.show', $slkBooking))
            ->assertForbidden();

        $this->withToken('hcn-muk-manager-token')
            ->getJson("/api/v1/admin/properties/{$mukProperty->id}/inventory")
            ->assertOk();

        $this->withToken('hcn-muk-manager-token')
            ->getJson("/api/v1/admin/properties/{$slkProperty->id}/inventory")
            ->assertForbidden();

        $this->assertDatabaseHas('audit_logs', [
            'actor_user_id' => $mukManager->id,
            'action' => 'security.cross_property_access_denied',
            'property_id' => $slkProperty->id,
        ]);
    }

    public function test_housekeeping_role_has_ops_access_but_is_blocked_from_finance_and_staff_routes(): void
    {
        $hk = User::query()->where('email', 'housekeeping.muk@hcnguesthouse.com')->firstOrFail();

        $this->actingAs($hk)->get(route('admin.operations'))->assertOk();
        $this->actingAs($hk)->get(route('admin.finance'))->assertForbidden();
        $this->actingAs($hk)->get(route('admin.staff'))->assertForbidden();
    }

    public function test_property_manager_cannot_escalate_privileges_to_super_admin_role(): void
    {
        $mukManager = User::query()->where('email', 'manager.mukundapur@hcnguesthouse.com')->firstOrFail();
        $mukProperty = Property::query()->where('code', 'HCN-MUK')->firstOrFail();
        $superRole = Role::query()->where('slug', RoleSlug::SuperAdmin->value)->firstOrFail();

        Livewire::actingAs($mukManager)
            ->test(StaffAccessManager::class)
            ->set('name', 'Attempted Escalation')
            ->set('email', 'escalate@example.com')
            ->set('password', 'Password@123!')
            ->set('roleId', $superRole->id)
            ->set('propertyId', $mukProperty->id)
            ->call('createStaffMember')
            ->assertForbidden();

        $this->assertDatabaseMissing('users', ['email' => 'escalate@example.com']);
    }
}
