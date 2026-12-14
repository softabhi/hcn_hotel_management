<?php

namespace App\Models;

use App\Models\Concerns\BelongsToOrganization;
use Illuminate\Database\Eloquent\Model;

class PlatformModule extends Model
{
    use BelongsToOrganization;

    protected $guarded = ['id'];

    protected function casts(): array
    {
        return [
            'is_installed' => 'boolean',
            'is_enabled' => 'boolean',
            'config_json' => 'array',
            'installed_at' => 'datetime',
            'last_synced_at' => 'datetime',
        ];
    }

    public function isActive(): bool
    {
        return $this->is_installed && $this->is_enabled;
    }
}
