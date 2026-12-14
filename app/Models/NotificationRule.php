<?php

namespace App\Models;

use App\Models\Concerns\BelongsToOrganization;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class NotificationRule extends Model
{
    use BelongsToOrganization;

    protected $guarded = ['id'];

    protected function casts(): array
    {
        return [
            'notify_guest_email' => 'boolean',
            'notify_guest_whatsapp' => 'boolean',
            'notify_property_team_email' => 'boolean',
            'notify_property_team_whatsapp' => 'boolean',
            'notify_owner_email' => 'boolean',
            'notify_owner_whatsapp' => 'boolean',
            'is_active' => 'boolean',
        ];
    }

    public function property(): BelongsTo
    {
        return $this->belongsTo(Property::class);
    }
}
