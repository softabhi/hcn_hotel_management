<?php

namespace App\Services;

use App\Enums\BookingStatus;
use App\Enums\HousekeepingStatus;
use App\Enums\UnitStatus;
use App\Models\Booking;
use App\Models\Guest;
use App\Models\GuestConsent;
use App\Models\GuestDocument;
use App\Models\HousekeepingTask;
use App\Models\Property;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use RuntimeException;

class GuestCrmService
{
    public function __construct(
        private readonly AuditService $audit,
        private readonly FolioAndBillingService $billing,
        private readonly NotificationCentreService $notifications
    ) {}

    public function normalizePhone(string $phone, string $countryCode = '+91'): string
    {
        $digits = preg_replace('/\D+/', '', $phone);
        if (strlen($digits) === 10) {
            $ccDigits = preg_replace('/\D+/', '', $countryCode) ?: '91';

            return '+'.$ccDigits.$digits;
        }

        return '+'.$digits;
    }

    public function normalizeEmail(?string $email): ?string
    {
        $trimmed = trim((string) $email);

        return $trimmed !== '' ? mb_strtolower($trimmed) : null;
    }

    public function upsertGuest(int $organizationId, int $propertyId, array $data): Guest
    {
        $countryCode = $data['country_code'] ?? '+91';
        $normalizedPhone = $this->normalizePhone((string) $data['phone'], $countryCode);
        $normalizedEmail = $this->normalizeEmail($data['email'] ?? null);

        $guest = Guest::query()
            ->where('organization_id', $organizationId)
            ->whereNull('merged_into_guest_id')
            ->where(function ($q) use ($normalizedPhone, $normalizedEmail): void {
                $q->where('normalized_phone', $normalizedPhone);
                if ($normalizedEmail) {
                    $q->orWhere('normalized_email', $normalizedEmail);
                }
            })
            ->first();

        if ($guest) {
            $guest->update(array_filter([
                'full_name' => $data['full_name'] ?? null,
                'email' => $data['email'] ?? $guest->email,
                'normalized_email' => $normalizedEmail ?? $guest->normalized_email,
                'company_name' => $data['company_name'] ?? null,
                'company_gstin' => $data['company_gstin'] ?? null,
                'address_line' => $data['address_line'] ?? null,
                'city' => $data['city'] ?? null,
                'state' => $data['state'] ?? null,
                'country' => $data['country'] ?? null,
                'nationality' => $data['nationality'] ?? null,
            ], fn ($v) => $v !== null));
        } else {
            $guest = Guest::query()->create([
                'organization_id' => $organizationId,
                'primary_property_id' => $propertyId,
                'full_name' => $data['full_name'],
                'email' => $data['email'] ?? null,
                'normalized_email' => $normalizedEmail,
                'country_code' => $countryCode,
                'phone' => $data['phone'],
                'normalized_phone' => $normalizedPhone,
                'nationality' => $data['nationality'] ?? 'Indian',
                'company_name' => $data['company_name'] ?? null,
                'company_gstin' => $data['company_gstin'] ?? null,
                'address_line' => $data['address_line'] ?? null,
                'city' => $data['city'] ?? null,
                'state' => $data['state'] ?? null,
                'country' => $data['country'] ?? 'India',
                'preferences_json' => $data['preferences'] ?? [],
            ]);
        }

        if (array_key_exists('whatsapp_consent', $data)) {
            GuestConsent::query()->updateOrCreate(
                ['organization_id' => $organizationId, 'guest_id' => $guest->id, 'channel' => 'whatsapp'],
                [
                    'granted' => (bool) $data['whatsapp_consent'],
                    'source' => $data['consent_source'] ?? 'booking_form',
                    'ip_address' => request()?->ip(),
                    'granted_at' => now(),
                    'revoked_at' => $data['whatsapp_consent'] ? null : now(),
                ]
            );
        }

        if (array_key_exists('email_consent', $data)) {
            GuestConsent::query()->updateOrCreate(
                ['organization_id' => $organizationId, 'guest_id' => $guest->id, 'channel' => 'email'],
                [
                    'granted' => (bool) $data['email_consent'],
                    'source' => $data['consent_source'] ?? 'booking_form',
                    'ip_address' => request()?->ip(),
                    'granted_at' => now(),
                    'revoked_at' => $data['email_consent'] ? null : now(),
                ]
            );
        }

        return $guest;
    }

    public function findPotentialDuplicates(int $organizationId): Collection
    {
        $guests = Guest::query()
            ->where('organization_id', $organizationId)
            ->whereNull('merged_into_guest_id')
            ->orderBy('id')
            ->get();

        $duplicates = collect();
        $byPhone = $guests->groupBy('normalized_phone')->filter(fn ($g) => $g->count() > 1);
        foreach ($byPhone as $phone => $group) {
            $duplicates->push(['key' => 'Phone: '.$phone, 'guests' => $group->values()]);
        }

        $byEmail = $guests->filter(fn ($g) => ! empty($g->normalized_email))
            ->groupBy('normalized_email')
            ->filter(fn ($g) => $g->count() > 1);
        foreach ($byEmail as $email => $group) {
            $duplicates->push(['key' => 'Email: '.$email, 'guests' => $group->values()]);
        }

        return $duplicates;
    }

    public function mergeGuests(Guest $primary, Guest $duplicate, User $actor): Guest
    {
        if ($primary->id === $duplicate->id) {
            throw new RuntimeException('Cannot merge a guest record with itself.');
        }

        return DB::transaction(function () use ($primary, $duplicate, $actor): Guest {
            $before = ['primary_id' => $primary->id, 'duplicate_id' => $duplicate->id];

            Booking::query()->where('guest_id', $duplicate->id)->update(['guest_id' => $primary->id]);
            GuestConsent::query()->where('guest_id', $duplicate->id)->update(['guest_id' => $primary->id]);
            GuestDocument::query()->where('guest_id', $duplicate->id)->update(['guest_id' => $primary->id]);

            $primary->update([
                'total_stays' => $primary->total_stays + $duplicate->total_stays,
                'total_spend' => round($primary->total_spend + $duplicate->total_spend, 2),
                'email' => $primary->email ?: $duplicate->email,
                'normalized_email' => $primary->normalized_email ?: $duplicate->normalized_email,
                'notes' => trim(implode("\n", array_filter([$primary->notes, '[Merged from Guest #'.$duplicate->id.'] '.$duplicate->notes]))),
            ]);

            $duplicate->update(['merged_into_guest_id' => $primary->id]);

            $this->audit->record(
                'guest.merged',
                $actor,
                $primary->organization_id,
                $primary->primary_property_id,
                $primary,
                $before,
                ['merged_into' => $primary->id]
            );

            return $primary->fresh();
        });
    }

    public function storeEncryptedDocument(
        Guest $guest,
        Property $property,
        string $documentType,
        string $documentNumber,
        ?UploadedFile $file,
        User $actor
    ): GuestDocument {
        $masked = strlen($documentNumber) > 4
            ? str_repeat('*', strlen($documentNumber) - 4).substr($documentNumber, -4)
            : str_repeat('*', strlen($documentNumber));

        $encryptedPath = null;
        $origName = null;
        $mime = null;

        if ($file) {
            $rawContent = $file->get();
            $encryptedPayload = Crypt::encryptString($rawContent);
            $encryptedPath = "guest-docs/{$property->id}/".Str::uuid().'.enc';
            Storage::disk('local')->put($encryptedPath, $encryptedPayload);
            $origName = $file->getClientOriginalName();
            $mime = $file->getMimeType();
        }

        $doc = GuestDocument::query()->create([
            'organization_id' => $property->organization_id,
            'property_id' => $property->id,
            'guest_id' => $guest->id,
            'document_type' => $documentType,
            'document_number_encrypted' => $documentNumber,
            'masked_number' => $masked,
            'encrypted_file_path' => $encryptedPath,
            'original_filename' => $origName,
            'mime_type' => $mime,
            'is_verified' => true,
            'verified_by' => $actor->id,
            'retention_expires_at' => now()->addDays((int) config('hospitality.guest_doc_retention_days', 365)),
            'uploaded_by' => $actor->id,
        ]);

        $this->audit->record('guest_document.stored', $actor, $property->organization_id, $property->id, $doc, null, [
            'guest_id' => $guest->id,
            'document_type' => $documentType,
            'masked_number' => $masked,
        ]);

        return $doc;
    }

    public function decryptDocumentContents(GuestDocument $document, User $actor): array
    {
        if (! $document->encrypted_file_path || ! Storage::disk('local')->exists($document->encrypted_file_path)) {
            throw new RuntimeException('Encrypted document file does not exist.');
        }

        $encryptedPayload = Storage::disk('local')->get($document->encrypted_file_path);
        $decryptedBytes = Crypt::decryptString($encryptedPayload);

        $this->audit->record('guest_document.accessed', $actor, $document->organization_id, $document->property_id, $document, null, [
            'guest_id' => $document->guest_id,
            'document_type' => $document->document_type,
        ]);

        return [
            'contents' => $decryptedBytes,
            'filename' => $document->original_filename ?: 'guest-id-'.$document->id.'.bin',
            'mime' => $document->mime_type ?: 'application/octet-stream',
        ];
    }

    public function checkIn(Booking $booking, User $actor, bool $overrideDirtyCheck = false): Booking
    {
        if (! in_array($booking->status, [BookingStatus::Confirmed, BookingStatus::PendingConfirmation, BookingStatus::Hold], true)) {
            throw new RuntimeException("Booking in status [{$booking->status->value}] cannot be checked in.");
        }

        $booking->loadMissing('items.room', 'items.bed', 'property', 'guest');

        return DB::transaction(function () use ($booking, $actor, $overrideDirtyCheck): Booking {
            foreach ($booking->items as $item) {
                $unit = $item->unit_type === 'bed' ? $item->bed : $item->room;
                if (! $unit) {
                    throw new RuntimeException('Every booking item must have an assigned room or bed before check-in.');
                }

                if (! $unit->housekeeping_status->isReadyForCheckIn()) {
                    if (! $overrideDirtyCheck || ! $actor->hasPermission('inventory.override_dirty', $booking->property_id)) {
                        throw new RuntimeException("Unit {$item->assignedLabel()} is currently [{$unit->housekeeping_status->label()}]. Clean or authorize override first.");
                    }

                    $this->audit->record('frontdesk.dirty_unit_override', $actor, $booking->organization_id, $booking->property_id, $unit);
                }

                $unit->update(['operational_status' => UnitStatus::Occupied->value]);
            }

            $oldStatus = $booking->status->value;
            $booking->update([
                'status' => BookingStatus::CheckedIn->value,
                'confirmed_at' => $booking->confirmed_at ?? now(),
                'checked_in_at' => now(),
                'hold_expires_at' => null,
            ]);

            $booking->statusHistories()->create([
                'organization_id' => $booking->organization_id,
                'property_id' => $booking->property_id,
                'from_status' => $oldStatus,
                'to_status' => BookingStatus::CheckedIn->value,
                'reason' => 'Guest checked in at front desk',
                'changed_by_user_id' => $actor->id,
                'created_at' => now(),
            ]);

            $this->billing->ensureFolioForBooking($booking);

            $this->audit->record('booking.checked_in', $actor, $booking->organization_id, $booking->property_id, $booking);

            try {
                $this->notifications->dispatchEvent('booking.checked_in', $booking->property, [
                    'organization_id' => $booking->organization_id,
                    'booking_number' => $booking->booking_number,
                    'guest_id' => $booking->guest_id,
                    'guest_name' => $booking->guest?->full_name,
                    'guest_email' => $booking->guest?->email,
                    'guest_phone' => $booking->guest?->phone,
                    'property_name' => $booking->property?->name,
                    'status_label' => 'Checked In',
                    'check_in' => $booking->check_in_date->toDateString(),
                    'check_out' => $booking->check_out_date->toDateString(),
                ], Booking::class, $booking->id);
            } catch (\Throwable) {
            }

            return $booking->fresh(['items.room', 'items.bed', 'folio', 'guest']);
        });
    }

    public function checkOut(Booking $booking, User $actor, bool $allowUnsettledBalance = false): Booking
    {
        if ($booking->status !== BookingStatus::CheckedIn) {
            throw new RuntimeException('Only checked-in bookings can be checked out.');
        }

        $folio = $this->billing->ensureFolioForBooking($booking);
        if (! $allowUnsettledBalance && $folio->balance_due > 0.01) {
            throw new RuntimeException('Outstanding folio balance of '.$booking->currency.' '.number_format($folio->balance_due, 2).' must be settled before checkout (or authorize credit checkout).');
        }

        $booking->loadMissing('items.room', 'items.bed', 'property', 'guest');

        return DB::transaction(function () use ($booking, $folio, $actor): Booking {
            foreach ($booking->items as $item) {
                $unit = $item->unit_type === 'bed' ? $item->bed : $item->room;
                if ($unit) {
                    $unit->update([
                        'operational_status' => UnitStatus::Available->value,
                        'housekeeping_status' => HousekeepingStatus::Dirty->value,
                    ]);

                    HousekeepingTask::query()->create([
                        'organization_id' => $booking->organization_id,
                        'property_id' => $booking->property_id,
                        'room_id' => $item->room_id ?? $item->bed?->room_id,
                        'bed_id' => $item->bed_id,
                        'booking_id' => $booking->id,
                        'task_type' => 'checkout_clean',
                        'priority' => 'high',
                        'status' => 'pending',
                        'due_at' => now()->addHours(2),
                        'notes' => 'Auto-created on checkout of '.$booking->booking_number,
                    ]);
                }
            }

            // Release any remaining future allocations if early checkout
            $booking->allocations()->whereDate('stay_date', '>=', now()->toDateString())->delete();

            $booking->update([
                'status' => BookingStatus::CheckedOut->value,
                'checked_out_at' => now(),
            ]);

            $booking->statusHistories()->create([
                'organization_id' => $booking->organization_id,
                'property_id' => $booking->property_id,
                'from_status' => BookingStatus::CheckedIn->value,
                'to_status' => BookingStatus::CheckedOut->value,
                'reason' => 'Guest checked out and room marked dirty for housekeeping',
                'changed_by_user_id' => $actor->id,
                'created_at' => now(),
            ]);

            if ($booking->guest) {
                $booking->guest->increment('total_stays');
                $booking->guest->increment('total_spend', (float) $booking->total_amount);
            }

            $invoice = $booking->invoices()->where('document_type', 'tax_invoice')->first()
                ?? $this->billing->issueInvoice($booking, 'tax_invoice', $actor);

            if ($folio->balance_due <= 0.01) {
                $folio->update(['status' => 'closed']);
            }

            $this->audit->record('booking.checked_out', $actor, $booking->organization_id, $booking->property_id, $booking, null, [
                'invoice_number' => $invoice->invoice_number,
            ]);

            try {
                $this->notifications->dispatchEvent('booking.checked_out', $booking->property, [
                    'organization_id' => $booking->organization_id,
                    'booking_number' => $booking->booking_number,
                    'guest_id' => $booking->guest_id,
                    'guest_name' => $booking->guest?->full_name,
                    'guest_email' => $booking->guest?->email,
                    'guest_phone' => $booking->guest?->phone,
                    'property_name' => $booking->property?->name,
                    'invoice_number' => $invoice->invoice_number,
                    'status_label' => 'Checked Out',
                    'check_in' => $booking->check_in_date->toDateString(),
                    'check_out' => $booking->check_out_date->toDateString(),
                ], Booking::class, $booking->id);
            } catch (\Throwable) {
            }

            return $booking->fresh(['items', 'invoices', 'folio']);
        });
    }
}
