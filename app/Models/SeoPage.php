<?php

namespace App\Models;

use App\Models\Concerns\BelongsToOrganization;
use Illuminate\Database\Eloquent\Model;

class SeoPage extends Model
{
    use BelongsToOrganization;

    protected $guarded = ['id'];

    protected function casts(): array
    {
        return [
            'custom_schema_json' => 'array',
            'include_in_sitemap' => 'boolean',
            'sitemap_priority' => 'float',
        ];
    }
}
