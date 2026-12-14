<?php

namespace App\Models;

use App\Enums\HousekeepingStatus;
use App\Enums\UnitStatus;
use App\Models\Concerns\BelongsToOrganization;
use App\Models\Concerns\BelongsToProperty;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Room extends Model
{
    use BelongsToOrganization, BelongsToProperty;

    protected $guarded = ['id'];

    protected function casts(): array
    {
        return [
            'operational_status' => UnitStatus::class,
            'housekeeping_status' => HousekeepingStatus::class,
            'is_accessible' => 'boolean',
            'is_smoking_allowed' => 'boolean',
            'images_json' => 'array',
            'amenities_json' => 'array',
        ];
    }

    public function building(): BelongsTo
    {
        return $this->belongsTo(Building::class);
    }

    public function floor(): BelongsTo
    {
        return $this->belongsTo(Floor::class);
    }

    public function roomType(): BelongsTo
    {
        return $this->belongsTo(RoomType::class);
    }

    public function beds(): HasMany
    {
        return $this->hasMany(Bed::class);
    }

    /**
     * @return array<int, string>
     */
    public function galleryUrls(): array
    {
        $own = is_array($this->images_json) ? array_values(array_filter($this->images_json)) : [];
        if (! empty($own)) {
            return $own;
        }

        if ($this->relationLoaded('roomType') && $this->roomType && is_array($this->roomType->images_json ?? null)) {
            $rtImgs = array_values(array_filter($this->roomType->images_json));
            if (! empty($rtImgs)) {
                return $rtImgs;
            }
        }

        return ['/images/hospitality/hero-sanctuary.svg'];
    }

    public function primaryImageUrl(): string
    {
        return $this->galleryUrls()[0] ?? '/images/hospitality/hero-sanctuary.svg';
    }

    public function rooms(): HasMany
    {
        return $this->hasMany(Room::class);
    }
}
