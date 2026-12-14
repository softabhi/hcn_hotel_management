<?php

namespace Modules\BulkEmailMarketing\Models;

use Illuminate\Database\Eloquent\Model;

class MarketingEmailTemplate extends Model
{
    protected $table = 'marketing_email_templates';

    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }
}
