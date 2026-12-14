<?php

namespace App\Models;

use App\Models\Concerns\BelongsToOrganization;
use App\Models\Concerns\BelongsToProperty;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class RoomType extends Model
{
    use BelongsToOrganization, BelongsToProperty;

    protected $guarded = ['id'];

    protected function casts(): array
    {
        return [
            'images_json' => 'array',
            'amenities_list_json' => 'array',
            'is_accessible' => 'boolean',
            'is_featured' => 'boolean',
            'is_active' => 'boolean',
            'base_rate' => 'float',
            'weekend_rate' => 'float',
            'extra_adult_charge' => 'float',
            'extra_child_charge' => 'float',
            'extra_bed_charge' => 'float',
        ];
    }

    public function cancellationPolicy(): BelongsTo
    {
        return $this->belongsTo(CancellationPolicy::class);
    }

    public function rooms(): HasMany
    {
        return $this->hasMany(Room::class);
    }

    public function amenities(): BelongsToMany
    {
        return $this->belongsToMany(Amenity::class, 'room_type_amenity');
    }

    public function ratePlans(): HasMany
    {
        return $this->hasMany(RatePlan::class);
    }

    public function isBedInventory(): bool
    {
        return $this->inventory_unit === 'bed';
    }

    /**
     * Collect optional uploaded photos across the category, its physical rooms, and dorm beds.
     *
     * @return array<int, string>
     */
    public function allGalleryImages(): array
    {
        $images = is_array($this->images_json) ? $this->images_json : [];

        if ($this->relationLoaded('rooms')) {
            foreach ($this->rooms as $room) {
                if (is_array($room->images_json)) {
                    $images = array_merge($images, $room->images_json);
                }
                if ($room->relationLoaded('beds')) {
                    foreach ($room->beds as $bed) {
                        if (is_array($bed->images_json)) {
                            $images = array_merge($images, $bed->images_json);
                        }
                    }
                }
            }
        }

        $clean = array_values(array_unique(array_filter($images, fn ($u) => is_string($u) && trim($u) !== '')));
        if (! empty($clean)) {
            return $clean;
        }

        return [$this->isBedInventory() ? '/images/hospitality/saltlake-pods.svg' : '/images/hospitality/mukundapur-suite.svg'];
    }
}
