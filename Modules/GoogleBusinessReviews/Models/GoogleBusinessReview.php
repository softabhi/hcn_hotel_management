<?php

namespace Modules\GoogleBusinessReviews\Models;

use App\Models\Concerns\BelongsToOrganization;
use App\Models\Concerns\BelongsToProperty;
use Illuminate\Database\Eloquent\Model;

class GoogleBusinessReview extends Model
{
    use BelongsToOrganization, BelongsToProperty;

    protected $guarded = ['id'];

    protected function casts(): array
    {
        return [
            'rating' => 'integer',
            'is_visible' => 'boolean',
            'owner_replied_at' => 'datetime',
            'reviewed_at' => 'datetime',
        ];
    }
}
