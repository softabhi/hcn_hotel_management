<?php

namespace App\Models;

use App\Enums\InventoryMode;
use App\Enums\PropertyType;
use App\Models\Concerns\BelongsToOrganization;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Property extends Model
{
    use BelongsToOrganization, SoftDeletes;

    protected $guarded = ['id'];

    protected function casts(): array
    {
        return [
            'type' => PropertyType::class,
            'inventory_mode' => InventoryMode::class,
            'gallery_json' => 'array',
            'policies_json' => 'array',
            'branding_json' => 'array',
            'seo_metadata_json' => 'array',
            'social_links_json' => 'array',
            'landmarks_json' => 'array',
            'faqs_json' => 'array',
            'is_featured' => 'boolean',
            'has_swimming_pool' => 'boolean',
            'allow_dirty_room_override' => 'boolean',
            'latitude' => 'float',
            'longitude' => 'float',
        ];
    }

    public function hasSwimmingPool(): bool
    {
        return $this->has_swimming_pool !== false;
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('status', 'active');
    }

    public function taxProfile(): BelongsTo
    {
        return $this->belongsTo(TaxProfile::class);
    }

    public function buildings(): HasMany
    {
        return $this->hasMany(Building::class);
    }

    public function floors(): HasMany
    {
        return $this->hasMany(Floor::class);
    }

    public function roomTypes(): HasMany
    {
        return $this->hasMany(RoomType::class);
    }

    public function rooms(): HasMany
    {
        return $this->hasMany(Room::class);
    }

    public function beds(): HasMany
    {
        return $this->hasMany(Bed::class);
    }

    public function amenities(): BelongsToMany
    {
        return $this->belongsToMany(Amenity::class, 'property_amenity');
    }

    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class);
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class);
    }

    public function propertyAssignments(): HasMany
    {
        return $this->hasMany(UserPropertyAssignment::class);
    }

    public function cancellationPolicies(): HasMany
    {
        return $this->hasMany(CancellationPolicy::class);
    }

    public function whatsappClickToChatUrl(string $message): ?string
    {
        $digits = preg_replace('/\D+/', '', (string) ($this->whatsapp_number ?: $this->contact_phone));
        if (! $digits) {
            return null;
        }

        return 'https://wa.me/'.$digits.'?text='.rawurlencode($message);
    }

    public function displayLogoUrl(): string
    {
        if (! empty($this->logo_path)) {
            return (string) $this->logo_path;
        }

        $brandLogo = is_array($this->branding_json) ? ($this->branding_json['logo_url'] ?? null) : null;

        return ! empty($brandLogo) ? (string) $brandLogo : asset('images/logo_without_name_light.png');
    }

    /**
     * Collects property gallery, hero image, roomType images, and individual Room images_json.
     *
     * @return array<int, string>
     */
    public function allGalleryImages(): array
    {
        $gallery = is_array($this->gallery_json) ? array_values(array_filter($this->gallery_json)) : [];

        if (! empty($this->hero_image) && ! in_array($this->hero_image, $gallery, true)) {
            array_unshift($gallery, (string) $this->hero_image);
        }

        if ($this->relationLoaded('roomTypes')) {
            foreach ($this->roomTypes as $rt) {
                $rtImages = is_array($rt->images_json ?? null) ? array_filter($rt->images_json) : [];
                foreach ($rtImages as $img) {
                    if (! in_array($img, $gallery, true)) {
                        $gallery[] = (string) $img;
                    }
                }
            }
        }

        if ($this->relationLoaded('rooms')) {
            foreach ($this->rooms as $room) {
                $rmImages = is_array($room->images_json ?? null) ? array_filter($room->images_json) : [];
                foreach ($rmImages as $img) {
                    if (! in_array($img, $gallery, true)) {
                        $gallery[] = (string) $img;
                    }
                }
            }
        }

        return ! empty($gallery) ? $gallery : [
            '/images/hospitality/mukundapur-suite.svg',
            '/images/hospitality/kolkata-heritage-lounge.svg',
            '/images/hospitality/rooftop-infinity-pool.svg',
        ];
    }
}
