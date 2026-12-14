<?php

namespace Tests\Feature;

use App\Enums\BookingStatus;
use App\Enums\HousekeepingStatus;
use App\Enums\PaymentMethod;
use App\Enums\UnitStatus;
use App\Models\AvailabilityBlock;
use App\Models\Guest;
use App\Models\HousekeepingTask;
use App\Models\Property;
use App\Models\Room;
use App\Models\RoomType;
use App\Models\User;
use App\Services\BookingService;
use App\Services\FolioAndBillingService;
use App\Services\GuestCrmService;
use App\Services\OperationsService;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use RuntimeException;
use Tests\TestCase;

class GuestCrmFrontDeskAndOperationsTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_duplicate_guest_detection_and_merge_relinks_records(): void
    {
        $owner = User::query()->where('email', 'owner@hcnguesthouse.com')->firstOrFail();

        /** @var GuestCrmService $crm */
        $crm = app(GuestCrmService::class);
        $groups = $crm->findPotentialDuplicates($owner->organization_id);

        $this->assertNotEmpty($groups);
        $firstGroup = $groups->first();
        $primary = $firstGroup['guests'][0];
        $duplicate = $firstGroup['guests'][1];

        $merged = $crm->mergeGuests($primary, $duplicate, $owner);

        $this->assertEquals($merged->id, $duplicate->fresh()->merged_into_guest_id);
        $this->assertDatabaseHas('audit_logs', [
            'action' => 'guest.merged',
            'auditable_id' => $primary->id,
        ]);
    }

    public function test_encrypted_kyc_document_is_encrypted_at_rest_and_property_scoped(): void
    {
        Storage::fake('local');

        $mukManager = User::query()->where('email', 'manager.mukundapur@hcnguesthouse.com')->firstOrFail();
        $slkManager = User::query()->where('email', 'manager.saltlake@hcnguesthouse.com')->firstOrFail();
        $mukProperty = Property::query()->where('code', 'HCN-MUK')->firstOrFail();
        $guest = Guest::query()->where('primary_property_id', $mukProperty->id)->firstOrFail();

        /** @var GuestCrmService $crm */
        $crm = app(GuestCrmService::class);
        $secretContent = 'AADHAAR-SENSITIVE-PDF-BYTES-12345';
        $upload = UploadedFile::fake()->createWithContent('id-scan.pdf', $secretContent);

        $doc = $crm->storeEncryptedDocument($guest, $mukProperty, 'aadhaar', '123456789012', $upload, $mukManager);

        $this->assertEquals('********9012', $doc->masked_number);
        $storedRaw = Storage::disk('local')->get($doc->encrypted_file_path);
        $this->assertNotEquals($secretContent, $storedRaw);
        $this->assertStringNotContainsString('AADHAAR-SENSITIVE', $storedRaw);

        // Authorized property manager decrypts cleanly
        $this->actingAs($mukManager)
            ->get(route('admin.guest-documents.download', $doc))
            ->assertOk()
            ->assertSee($secretContent, false);

        // Unauthorized cross-property manager receives 403
        $this->actingAs($slkManager)
            ->get(route('admin.guest-documents.download', $doc))
            ->assertForbidden();
    }

    public function test_dirty_room_blocks_normal_checkin_unless_overridden_and_checkout_schedules_housekeeping(): void
    {
        $frontDesk = User::query()->where('email', 'frontdesk.muk@hcnguesthouse.com')->firstOrFail();
        $mukManager = User::query()->where('email', 'manager.mukundapur@hcnguesthouse.com')->firstOrFail();
        $muk = Property::query()->where('code', 'HCN-MUK')->firstOrFail();
        $dlx = RoomType::query()->where('property_id', $muk->id)->where('code', 'DLX')->firstOrFail();

        /** @var BookingService $bookingService */
        $bookingService = app(BookingService::class);
        /** @var GuestCrmService $crm */
        $crm = app(GuestCrmService::class);
        /** @var FolioAndBillingService $billing */
        $billing = app(FolioAndBillingService::class);

        $booking = $bookingService->createBooking([
            'property_id' => $muk->id,
            'room_type_id' => $dlx->id,
            'check_in_date' => now()->toDateString(),
            'check_out_date' => now()->addDays(2)->toDateString(),
            'quantity' => 1,
            'adults' => 2,
            'status' => BookingStatus::Confirmed->value,
            'guest' => ['full_name' => 'Dirty CheckIn Guest', 'phone' => '+919830012399'],
        ], $mukManager);

        $room = $booking->items()->firstOrFail()->room;
        $room->update(['housekeeping_status' => HousekeepingStatus::Dirty->value]);

        // Front desk without override gets blocked cleanly
        $threw = false;
        try {
            $crm->checkIn($booking->fresh(), $frontDesk, false);
        } catch (RuntimeException) {
            $threw = true;
        }
        $this->assertTrue($threw, 'Check-in should reject dirty unit when override is false.');

        // Manager authorizes dirty override check-in
        $checkedIn = $crm->checkIn($booking->fresh(), $mukManager, true);
        $this->assertEquals(BookingStatus::CheckedIn, $checkedIn->status);
        $this->assertDatabaseHas('audit_logs', ['action' => 'frontdesk.dirty_unit_override']);

        // Settle folio & check out -> creates checkout_clean housekeeping task
        $billing->recordPayment($checkedIn, (float) $checkedIn->balance_due, PaymentMethod::Upi, $frontDesk);
        $checkedOut = $crm->checkOut($checkedIn->fresh(), $frontDesk);

        $this->assertEquals(BookingStatus::CheckedOut, $checkedOut->status);
        $this->assertEquals(HousekeepingStatus::Dirty, $room->fresh()->housekeeping_status);
        $this->assertTrue(
            HousekeepingTask::query()->where('booking_id', $checkedOut->id)->where('task_type', 'checkout_clean')->exists()
        );
    }

    public function test_maintenance_out_of_order_ticket_locks_and_restores_inventory(): void
    {
        $owner = User::query()->where('email', 'owner@hcnguesthouse.com')->firstOrFail();
        $bally = Property::query()->where('code', 'HCN-BALLY')->firstOrFail();
        $roomB101 = Room::query()->where('property_id', $bally->id)->where('room_number', 'B101')->firstOrFail();

        /** @var OperationsService $ops */
        $ops = app(OperationsService::class);
        $ticket = $ops->createMaintenanceTicket($bally, [
            'room_id' => $roomB101->id,
            'category' => 'hvac',
            'severity' => 'critical',
            'title' => 'Split AC compressor replacement',
            'description' => 'Unit B101 locked until compressor replacement completes.',
            'blocks_inventory' => true,
            'out_of_service_from' => now()->toDateString(),
            'out_of_service_to' => now()->addDays(3)->toDateString(),
        ], $owner);

        $this->assertEquals(UnitStatus::OutOfOrder, $roomB101->fresh()->operational_status);

        $ops->resolveMaintenanceTicket($ticket, 'Compressor replaced and tested', 4200.0, $owner);
        $this->assertEquals(UnitStatus::Available, $roomB101->fresh()->operational_status);
        $this->assertNotNull(AvailabilityBlock::query()->where('maintenance_ticket_id', $ticket->id)->value('released_at'));
    }
}
