<?php

namespace Tests\Feature;

use App\Enums\BookingChannel;
use App\Enums\BookingStatus;
use App\Models\BookingAllocation;
use App\Models\Property;
use App\Models\RoomType;
use App\Models\User;
use App\Services\BookingService;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Artisan;
use RuntimeException;
use Tests\TestCase;

class InventoryAndConcurrencyBookingTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_overlapping_room_booking_is_rejected_and_unique_unit_nights_hold(): void
    {
        $bally = Property::query()->where('code', 'HCN-BALLY')->firstOrFail();
        $presidential = RoomType::query()
            ->where('property_id', $bally->id)
            ->where('code', 'PRES')
            ->firstOrFail();

        /** @var BookingService $service */
        $service = app(BookingService::class);
        $checkIn = now()->addDays(15)->toDateString();
        $checkOut = now()->addDays(18)->toDateString();

        $first = $service->createBooking([
            'property_id' => $bally->id,
            'room_type_id' => $presidential->id,
            'check_in_date' => $checkIn,
            'check_out_date' => $checkOut,
            'quantity' => 1,
            'adults' => 2,
            'status' => BookingStatus::Confirmed->value,
            'guest' => ['full_name' => 'Guest One', 'phone' => '+919830099011', 'email' => 'one@example.com'],
        ]);

        $this->assertEquals(3, BookingAllocation::query()->where('booking_id', $first->id)->count());

        $this->expectException(RuntimeException::class);

        $service->createBooking([
            'property_id' => $bally->id,
            'room_type_id' => $presidential->id,
            'check_in_date' => now()->addDays(16)->toDateString(),
            'check_out_date' => now()->addDays(19)->toDateString(),
            'quantity' => 1,
            'adults' => 2,
            'status' => BookingStatus::Confirmed->value,
            'guest' => ['full_name' => 'Guest Two', 'phone' => '+919830099022', 'email' => 'two@example.com'],
        ]);
    }

    public function test_hostel_bed_level_allocation_and_gender_restriction_enforced(): void
    {
        $slk = Property::query()->where('code', 'HCN-SLK')->firstOrFail();
        $mixedPod = RoomType::query()->where('property_id', $slk->id)->where('code', 'POD-MX')->firstOrFail();
        $femalePod = RoomType::query()->where('property_id', $slk->id)->where('code', 'POD-FM')->firstOrFail();

        /** @var BookingService $service */
        $service = app(BookingService::class);

        $bedBooking = $service->createBooking([
            'property_id' => $slk->id,
            'room_type_id' => $mixedPod->id,
            'check_in_date' => now()->addDays(12)->toDateString(),
            'check_out_date' => now()->addDays(14)->toDateString(),
            'quantity' => 2,
            'adults' => 2,
            'status' => BookingStatus::Confirmed->value,
            'guest' => ['full_name' => 'Crew Lead', 'phone' => '+919830088111', 'gender' => 'male'],
        ]);

        $this->assertCount(2, $bedBooking->items);
        $this->assertTrue($bedBooking->items->every(fn ($item) => $item->unit_type === 'bed' && $item->bed_id !== null));
        $this->assertNotEquals($bedBooking->items[0]->bed_id, $bedBooking->items[1]->bed_id);

        // Female guest succeeds on female-only pod
        $femaleOk = $service->createBooking([
            'property_id' => $slk->id,
            'room_type_id' => $femalePod->id,
            'check_in_date' => now()->addDays(12)->toDateString(),
            'check_out_date' => now()->addDays(14)->toDateString(),
            'quantity' => 1,
            'adults' => 1,
            'status' => BookingStatus::Confirmed->value,
            'guest' => ['full_name' => 'Ankita Sen', 'phone' => '+919830088222', 'gender' => 'female'],
        ]);
        $this->assertEquals(BookingStatus::Confirmed, $femaleOk->status);

        // Male guest blocked from female-only dorm pod
        $this->expectException(RuntimeException::class);
        $service->createBooking([
            'property_id' => $slk->id,
            'room_type_id' => $femalePod->id,
            'check_in_date' => now()->addDays(12)->toDateString(),
            'check_out_date' => now()->addDays(14)->toDateString(),
            'quantity' => 1,
            'adults' => 1,
            'status' => BookingStatus::Confirmed->value,
            'guest' => ['full_name' => 'Male Guest', 'phone' => '+919830088333', 'gender' => 'male'],
        ]);
    }

    public function test_expired_hold_release_command_frees_allocated_inventory(): void
    {
        $bally = Property::query()->where('code', 'HCN-BALLY')->firstOrFail();
        $presidential = RoomType::query()->where('property_id', $bally->id)->where('code', 'PRES')->firstOrFail();

        /** @var BookingService $service */
        $service = app(BookingService::class);
        $checkIn = now()->addDays(22)->toDateString();
        $checkOut = now()->addDays(24)->toDateString();

        $hold = $service->createBooking([
            'property_id' => $bally->id,
            'room_type_id' => $presidential->id,
            'check_in_date' => $checkIn,
            'check_out_date' => $checkOut,
            'quantity' => 1,
            'adults' => 2,
            'status' => BookingStatus::Hold->value,
            'guest' => ['full_name' => 'Hold Guest', 'phone' => '+919830077711'],
        ]);

        $hold->update(['hold_expires_at' => now()->subMinutes(10)]);

        Artisan::call('bookings:release-expired-holds');

        $hold->refresh();
        $this->assertEquals(BookingStatus::Expired, $hold->status);
        $this->assertEquals(0, BookingAllocation::query()->where('booking_id', $hold->id)->count());

        // Unit can now be booked cleanly for the exact same dates
        $confirmed = $service->createBooking([
            'property_id' => $bally->id,
            'room_type_id' => $presidential->id,
            'check_in_date' => $checkIn,
            'check_out_date' => $checkOut,
            'quantity' => 1,
            'adults' => 2,
            'status' => BookingStatus::Confirmed->value,
            'guest' => ['full_name' => 'Fresh Guest', 'phone' => '+919830077722'],
        ]);
        $this->assertEquals(BookingStatus::Confirmed, $confirmed->status);
    }

    public function test_room_move_and_cross_property_transfer_reallocate_cleanly(): void
    {
        $owner = User::query()->where('email', 'owner@hcnguesthouse.com')->firstOrFail();
        $muk = Property::query()->where('code', 'HCN-MUK')->firstOrFail();
        $bally = Property::query()->where('code', 'HCN-BALLY')->firstOrFail();

        $mukDeluxe = RoomType::query()->where('property_id', $muk->id)->where('code', 'DLX')->firstOrFail();
        $ballyKing = RoomType::query()->where('property_id', $bally->id)->where('code', 'HER-K')->firstOrFail();

        /** @var BookingService $service */
        $service = app(BookingService::class);

        $booking = $service->createBooking([
            'property_id' => $muk->id,
            'room_type_id' => $mukDeluxe->id,
            'check_in_date' => now()->addDays(25)->toDateString(),
            'check_out_date' => now()->addDays(27)->toDateString(),
            'quantity' => 1,
            'adults' => 2,
            'channel' => BookingChannel::StaffDesk->value,
            'status' => BookingStatus::Confirmed->value,
            'guest' => ['full_name' => 'Transfer Guest', 'phone' => '+919830066554'],
        ], $owner);

        $item = $booking->items()->firstOrFail();
        $alternateRoom = $mukDeluxe->rooms()->where('id', '!=', $item->room_id)->firstOrFail();
        $service->moveUnit($item, $alternateRoom, null, $owner, 'Guest requested quieter corner');
        $this->assertEquals($alternateRoom->id, $item->fresh()->room_id);

        $transferred = $service->transferProperty($booking->fresh(), $bally, $ballyKing, $owner, 'VIP upgrade to Ballygunge');
        $this->assertEquals(BookingStatus::Cancelled, $booking->fresh()->status);
        $this->assertEquals(0, BookingAllocation::query()->where('booking_id', $booking->id)->count());
        $this->assertEquals($bally->id, $transferred->property_id);
        $this->assertEquals($booking->id, $transferred->transferred_from_booking_id);
        $this->assertEquals(2, BookingAllocation::query()->where('booking_id', $transferred->id)->count());
    }
}
