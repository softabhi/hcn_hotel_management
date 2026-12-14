<?php

namespace Modules\DiningAndActivities\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RestaurantOrderItem extends Model
{
    protected $guarded = ['id'];

    protected function casts(): array
    {
        return [
            'batch_no' => 'integer',
            'quantity' => 'integer',
            'unit_price' => 'float',
            'tax_rate' => 'float',
            'tax_amount' => 'float',
            'line_total' => 'float',
            'addons_json' => 'array',
        ];
    }

    public function order(): BelongsTo
    {
        return $this->belongsTo(RestaurantOrder::class, 'restaurant_order_id');
    }

    public function kot(): BelongsTo
    {
        return $this->belongsTo(RestaurantKot::class, 'kot_id');
    }

    public function menuItem(): BelongsTo
    {
        return $this->belongsTo(RestaurantMenuItem::class, 'menu_item_id');
    }
}
