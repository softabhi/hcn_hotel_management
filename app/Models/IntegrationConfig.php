<?php

namespace App\Models;

use App\Models\Concerns\BelongsToOrganization;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class IntegrationConfig extends Model
{
    use BelongsToOrganization;

    protected $guarded = ['id'];

    protected $hidden = ['encrypted_credentials_json'];

    protected function casts(): array
    {
        return [
            'is_enabled' => 'boolean',
            'encrypted_credentials_json' => 'encrypted:array',
            'settings_json' => 'array',
            'last_verified_at' => 'datetime',
        ];
    }

    public function property(): BelongsTo
    {
        return $this->belongsTo(Property::class);
    }
}
