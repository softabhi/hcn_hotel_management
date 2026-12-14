<?php

namespace Modules\DiningAndActivities\Models;

use App\Models\Concerns\BelongsToOrganization;
use App\Models\Concerns\BelongsToProperty;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

class RestaurantMenuItem extends Model
{
    use BelongsToOrganization, BelongsToProperty;

    protected $guarded = ['id'];

    protected static function booted(): void
    {
        static::creating(function (self $item): void {
            if (empty($item->code)) {
                $item->code = strtoupper(Str::slug(Str::limit((string) $item->name, 10, ''))).'-'.strtoupper(Str::random(3));
            }
            if (empty($item->slug)) {
                $item->slug = Str::slug(((string) $item->name).'-'.strtolower((string) ($item->code ?: Str::random(4))));
            }
        });
    }

    protected function casts(): array
    {
        return [
            'price' => 'float',
            'tax_rate' => 'float',
            'prep_minutes' => 'integer',
            'calories' => 'integer',
            'gallery_json' => 'array',
            'variants_json' => 'array',
            'addons_json' => 'array',
            'is_hostel_special' => 'boolean',
            'is_room_delivery_available' => 'boolean',
            'is_poolside_available' => 'boolean',
            'is_featured' => 'boolean',
            'is_available' => 'boolean',
        ];
    }

    public function displayImageUrl(): string
    {
        if (! empty($this->image_url)) {
            return (string) $this->image_url;
        }
        if (is_array($this->gallery_json) && ! empty($this->gallery_json[0])) {
            return (string) $this->gallery_json[0];
        }

        return $this->is_hostel_special
            ? '/images/hospitality/saltlake-pods.svg'
            : '/images/hospitality/hero-sanctuary.svg';
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(RestaurantMenuCategory::class, 'category_id');
    }
}
