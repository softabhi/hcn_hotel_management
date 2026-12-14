<?php

namespace App\Models;

use App\Models\Concerns\BelongsToOrganization;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Support\Facades\Storage;

class Guest extends Model
{
    use BelongsToOrganization;

    protected $guarded = ['id'];

    protected $appends = ['profile_photo_url'];

    protected function casts(): array
    {
        return [
            'preferences_json' => 'array',
            'date_of_birth' => 'date',
            'total_spend' => 'float',
        ];
    }

    public function primaryProperty(): BelongsTo
    {
        return $this->belongsTo(Property::class, 'primary_property_id');
    }

    public function mergedInto(): BelongsTo
    {
        return $this->belongsTo(self::class, 'merged_into_guest_id');
    }

    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class);
    }

    public function consents(): HasMany
    {
        return $this->hasMany(GuestConsent::class);
    }

    public function documents(): HasMany
    {
        return $this->hasMany(GuestDocument::class);
    }

    public function incidents(): HasMany
    {
        return $this->hasMany(GuestIncident::class);
    }

    public function userAccount(): HasOne
    {
        return $this->hasOne(User::class, 'guest_id');
    }

    public function getProfilePhotoUrlAttribute(): ?string
    {
        return $this->resolvedProfilePhotoUrl();
    }

    public function resolvedProfilePhotoUrl(): ?string
    {
        $raw = trim((string) ($this->profile_photo_path ?? ''));
        if ($raw === '' && $this->relationLoaded('userAccount') && $this->userAccount) {
            $raw = trim((string) ($this->userAccount->avatar_url ?? ''));
        }
        if ($raw === '') {
            return null;
        }
        if (str_starts_with($raw, 'http://') || str_starts_with($raw, 'https://') || str_starts_with($raw, 'data:image/')) {
            return $raw;
        }
        if (str_starts_with($raw, '/')) {
            return url($raw);
        }

        return Storage::disk('public')->url($raw);
    }

    public function initials(): string
    {
        return collect(explode(' ', (string) preg_replace('/\([^)]*\)/', '', (string) $this->full_name)))
            ->map(fn ($part) => trim($part))
            ->filter()
            ->take(2)
            ->map(fn ($part) => mb_strtoupper(mb_substr($part, 0, 1)))
            ->implode('') ?: 'G';
    }
}
