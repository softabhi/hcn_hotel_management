<?php

namespace App\Models;

use App\Models\Concerns\BelongsToOrganization;
use App\Models\Concerns\BelongsToProperty;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class GuestDocument extends Model
{
    use BelongsToOrganization, BelongsToProperty;

    protected $guarded = ['id'];

    protected $hidden = ['document_number_encrypted', 'encrypted_file_path'];

    protected function casts(): array
    {
        return [
            'document_number_encrypted' => 'encrypted',
            'is_verified' => 'boolean',
            'retention_expires_at' => 'datetime',
        ];
    }

    public function guest(): BelongsTo
    {
        return $this->belongsTo(Guest::class);
    }
}
