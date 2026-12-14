<?php

namespace Tests\Feature;

use App\Enums\BookingStatus;
use App\Enums\PaymentMethod;
use App\Livewire\Admin\BookingDesk;
use App\Livewire\Admin\BookingShow;
use App\Livewire\Admin\ReservationCalendar;
use App\Models\Booking;
use App\Models\Property;
use App\Models\Room;
use App\Models\RoomType;
use App\Models\User;
use App\Services\BookingService;
use App\Services\FolioAndBillingService;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class StaffCustomPricingAndGstExtractionTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_staff_can_book_with_custom_tariff_or_extract_gst_from_full_amount_or_without_gst(): void
    {
        $staff = User::query()->where('email', 'frontdesk.muk@hcnguesthouse.com')->firstOrFail();
        $muk = Property::query()->where('code', 'HCN-MUK')->firstOrFail();
        $dlx = RoomType::query()->where('property_id', $muk->id)->where('code', 'DLX')->firstOrFail();

        // 1. Custom Tariff Price (+ 12% GST on top): ₹2,500/night × 2 nights = ₹5,000 + ₹600 GST = ₹5,600
        Livewire::actingAs($staff)
            ->test(BookingDesk::class)
            ->set('showCreateForm', true)
            ->set('newPropertyId', $muk->id)
            ->set('newRoomTypeId', $dlx->id)
            ->set('newCheckIn', now()->addDays(25)->toDateString())
            ->set('newCheckOut', now()->addDays(27)->toDateString())
            ->set('newQuantity', 1)
            ->set('newAdults', 2)
            ->set('pricingMode', 'custom_tariff')
            ->set('customAmountBasis', 'per_night')
            ->set('customPriceAmount', '2500')
            ->set('customGstRate', 'auto')
            ->set('guestName', 'Custom Tariff Guest')
            ->set('guestPhone', '+919830011101')
            ->set('guestState', 'West Bengal')
            ->call('createReservation')
            ->assertHasNoErrors();

        $customTariffBooking = Booking::query()->whereHas('guest', fn ($q) => $q->where('full_name', 'Custom Tariff Guest'))->firstOrFail();
        $this->assertEquals('custom_tariff', $customTariffBooking->pricing_mode);
        $this->assertEquals(5000.00, $customTariffBooking->subtotal_amount);
        $this->assertEquals(600.00, $customTariffBooking->tax_amount);
        $this->assertEquals(5600.00, $customTariffBooking->total_amount);
        $this->assertEquals(5600.00, $customTariffBooking->folio->balance_due);

        // 2. Full Amount WITH GST (Extract GST) across 2 rooms × 2 nights for an uneven ₹5,000.00 total:
        // Base = round(5000 / 1.12, 2) = 4464.29, GST = 535.71, Grand Total = exact ₹5,000.00 (zero rounding drift!)
        Livewire::actingAs($staff)
            ->test(BookingDesk::class)
            ->set('showCreateForm', true)
            ->set('newPropertyId', $muk->id)
            ->set('newRoomTypeId', $dlx->id)
            ->set('newCheckIn', now()->addDays(30)->toDateString())
            ->set('newCheckOut', now()->addDays(32)->toDateString())
            ->set('newQuantity', 2)
            ->set('newAdults', 3)
            ->set('pricingMode', 'inclusive_gst')
            ->set('customAmountBasis', 'full_stay')
            ->set('customPriceAmount', '5000')
            ->set('customGstRate', 'auto')
            ->set('guestName', 'GST Extracted Guest')
            ->set('guestPhone', '+919830011102')
            ->set('guestState', 'Maharashtra') // Inter-state IGST check
            ->call('createReservation')
            ->assertHasNoErrors();

        $extractedBooking = Booking::query()->with(['items', 'folio'])->whereHas('guest', fn ($q) => $q->where('full_name', 'GST Extracted Guest'))->firstOrFail();
        $this->assertEquals('inclusive_gst', $extractedBooking->pricing_mode);
        $this->assertEquals(4464.29, $extractedBooking->subtotal_amount);
        $this->assertEquals(535.71, $extractedBooking->tax_amount);
        $this->assertEquals(5000.00, $extractedBooking->total_amount);
        $this->assertEquals(5000.00, round($extractedBooking->items->sum('total_amount'), 2));
        $this->assertEquals(4464.29, round($extractedBooking->items->sum('subtotal_amount'), 2));
        $this->assertEquals(535.71, round($extractedBooking->items->sum('tax_amount'), 2));
        $this->assertEquals(5000.00, $extractedBooking->folio->balance_due);

        // 3. Without GST (0% GST) from Tape Chart Quick Book Modal: ₹3,400 full stay -> ₹0 GST, ₹3,400 total
        $room = Room::query()->where('property_id', $muk->id)->where('room_type_id', $dlx->id)->firstOrFail();

        Livewire::actingAs($staff)
            ->test(ReservationCalendar::class)
            ->set('propertyId', $muk->id)
            ->call('openQuickBook', 'room', $room->id, $dlx->id, now()->addDays(36)->toDateString(), 'Room '.$room->room_number, $dlx->name)
            ->set('quickCheckOut', now()->addDays(38)->toDateString())
            ->set('quickPricingMode', 'without_gst')
            ->set('quickAmountBasis', 'full_stay')
            ->set('quickCustomAmount', '3400')
            ->set('quickGuestName', 'Without GST Calendar Guest')
            ->set('quickGuestPhone', '+919830011103')
            ->call('submitQuickBook')
            ->assertHasNoErrors();

        $noGstBooking = Booking::query()->with('folio')->whereHas('guest', fn ($q) => $q->where('full_name', 'Without GST Calendar Guest'))->firstOrFail();
        $this->assertEquals('without_gst', $noGstBooking->pricing_mode);
        $this->assertEquals(3400.00, $noGstBooking->subtotal_amount);
        $this->assertEquals(0.00, $noGstBooking->tax_amount);
        $this->assertEquals(3400.00, $noGstBooking->total_amount);
        $this->assertEquals(3400.00, $noGstBooking->folio->balance_due);
    }

    public function test_all_bookings_price_change_preserves_extra_charges_payments_and_syncs_tax_invoices(): void
    {
        $owner = User::query()->where('email', 'owner@hcnguesthouse.com')->firstOrFail();
        $muk = Property::query()->where('code', 'HCN-MUK')->firstOrFail();
        $dlx = RoomType::query()->where('property_id', $muk->id)->where('code', 'DLX')->firstOrFail();

        /** @var BookingService $bookings */
        $bookings = app(BookingService::class);
        /** @var FolioAndBillingService $billing */
        $billing = app(FolioAndBillingService::class);

        $booking = $bookings->createBooking([
            'property_id' => $muk->id,
            'room_type_id' => $dlx->id,
            'check_in_date' => now()->addDays(42)->toDateString(),
            'check_out_date' => now()->addDays(44)->toDateString(),
            'quantity' => 1,
            'adults' => 2,
            'status' => BookingStatus::Confirmed->value,
            'guest' => [
                'full_name' => 'Existing Booking Reprice Guest',
                'phone' => '+919830011104',
                'state' => 'West Bengal',
            ],
        ], $owner);

        // Add ₹500 + 5% GST (₹25) = ₹525 F&B charge, capture ₹1,000 advance, and issue a GST Tax Invoice
        $billing->addFolioCharge($booking, 'food_beverage', 'Room Service Lunch', 1, 500.0, 5.0, $owner);
        $billing->recordPayment($booking->fresh(), 1000.0, PaymentMethod::Upi, $owner, true, 'UPI-ADV-900');
        $invoice = $billing->issueInvoice($booking->fresh(), 'tax_invoice', $owner);

        // A) From All Bookings (BookingDesk modal): set Full Amount WITH GST = ₹4,480.00 -> Base ₹4,000 + GST ₹480
        // Combined with ₹525 F&B (₹500 + ₹25 GST) -> Total ₹5,005.00, Paid ₹1,000.00, Balance Due ₹4,005.00
        Livewire::actingAs($owner)
            ->test(BookingDesk::class)
            ->call('openEditPriceModal', $booking->id)
            ->assertSet('showEditPriceModal', true)
            ->call('setEditPriceMode', 'inclusive_gst')
            ->set('editPriceBasis', 'full_stay')
            ->set('editPriceAmount', '4480')
            ->set('editPriceGstRate', 'auto')
            ->set('editPriceReason', 'Negotiated ₹4,480 GST-inclusive room package')
            ->call('saveBookingPrice')
            ->assertSet('showEditPriceModal', false)
            ->assertHasNoErrors();

        $booking->refresh();
        $invoice->refresh();
        $this->assertEquals('inclusive_gst', $booking->pricing_mode);
        $this->assertEquals(4000.00, $booking->subtotal_amount);
        $this->assertEquals(500.00, $booking->extra_charges_amount);
        $this->assertEquals(505.00, $booking->tax_amount); // ₹480 room GST + ₹25 F&B GST
        $this->assertEquals(5005.00, $booking->total_amount);
        $this->assertEquals(4005.00, $booking->balance_due);
        $this->assertEquals(5005.00, $invoice->total_amount);
        $this->assertEquals(252.50, $invoice->cgst_amount);
        $this->assertEquals(252.50, $invoice->sgst_amount);

        // B) From Individual Booking Workspace (BookingShow): switch accommodation to Without GST = ₹3,600.00
        // Combined with ₹525 F&B -> Total ₹4,125.00, Balance Due ₹3,125.00, Room GST = ₹0.00
        Livewire::actingAs($owner)
            ->test(BookingShow::class, ['booking' => $booking])
            ->set('priceOverrideMode', 'without_gst')
            ->set('priceOverrideBasis', 'full_stay')
            ->set('priceOverrideAmount', '3600')
            ->set('priceOverrideReason', 'Staff switched room stay to Without GST')
            ->call('updateBookingPrice')
            ->assertHasNoErrors();

        $booking->refresh();
        $invoice->refresh();
        $this->assertEquals('without_gst', $booking->pricing_mode);
        $this->assertEquals(3600.00, $booking->subtotal_amount);
        $this->assertEquals(25.00, $booking->tax_amount); // ₹0 room GST + ₹25 F&B GST
        $this->assertEquals(4125.00, $booking->total_amount);
        $this->assertEquals(3125.00, $booking->balance_due);
        $this->assertEquals(4125.00, $invoice->total_amount);

        $roomFolioLine = $booking->folio->items()->where('category', 'accommodation')->firstOrFail();
        $this->assertEquals(3600.00, $roomFolioLine->unit_price);
        $this->assertEquals(0.00, $roomFolioLine->tax_rate);
        $this->assertEquals(0.00, $roomFolioLine->tax_amount);
        $this->assertEquals(3600.00, $roomFolioLine->total_amount);
    }
}
