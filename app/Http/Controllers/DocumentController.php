<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\GuestDocument;
use App\Models\Invoice;
use App\Models\Property;
use App\Services\FolioAndBillingService;
use App\Services\GuestCrmService;
use App\Services\InventoryImportExportService;
use App\Services\ModuleManagerService;
use App\Services\PropertyContext;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class DocumentController extends Controller
{
    public function showInvoice(string $publicToken): View
    {
        $invoice = Invoice::query()
            ->with(['lines', 'property.organization', 'booking.payments.receipt', 'guest', 'creditNotes'])
            ->where('public_token', $publicToken)
            ->firstOrFail();

        return view('documents.invoice', ['invoice' => $invoice]);
    }

    public function showThermalBookingBill(Request $request, Booking $booking, PropertyContext $context, FolioAndBillingService $billing): View
    {
        $user = $request->user();
        $context->assertCanAccessProperty($user, (int) $booking->property_id, 'bookings.view', 'print_thermal_booking_bill');

        $billing->ensureFolioForBooking($booking);
        $booking->load(['property.organization', 'property.taxProfile', 'guest', 'items.roomType', 'items.room', 'items.bed', 'folio.items', 'payments.receipt', 'invoices']);

        return view('documents.thermal-booking-bill', ['booking' => $booking]);
    }

    public function downloadGuestDocument(Request $request, GuestDocument $guestDocument, PropertyContext $context, GuestCrmService $crm): Response
    {
        $user = $request->user();
        $context->assertCanAccessProperty($user, (int) $guestDocument->property_id, 'crm.documents', 'download_guest_document');

        $decrypted = $crm->decryptDocumentContents($guestDocument, $user);

        return response($decrypted['contents'], 200, [
            'Content-Type' => $decrypted['mime'],
            'Content-Disposition' => 'attachment; filename="'.$decrypted['filename'].'"',
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }

    public function exportInventoryCsv(Request $request, Property $property, PropertyContext $context, InventoryImportExportService $csvService): Response
    {
        $user = $request->user();
        $context->assertCanAccessProperty($user, (int) $property->id, 'inventory.view', 'export_inventory_csv');

        $csv = $csvService->exportPropertyRoomsCsv($property);

        return response($csv, 200, [
            'Content-Type' => 'text/csv; charset=utf-8',
            'Content-Disposition' => 'attachment; filename="'.$property->code.'-inventory.csv"',
        ]);
    }

    public function downloadModulePackage(Request $request, string $moduleKey, ModuleManagerService $modules): BinaryFileResponse
    {
        $user = $request->user();
        abort_unless(
            $user && ($user->hasGlobalPropertyScope() || $user->hasPermission('notifications.view', $user->current_property_id)),
            403
        );

        $archivePath = $modules->buildPackageArchive($moduleKey);
        abort_unless($archivePath && is_file($archivePath), 404, 'Module package archive not found.');

        return response()->download(
            $archivePath,
            basename($archivePath),
            ['Content-Type' => 'application/zip']
        );
    }
}
