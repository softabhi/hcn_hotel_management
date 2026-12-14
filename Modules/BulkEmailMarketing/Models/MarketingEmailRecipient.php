<?php

namespace Modules\BulkEmailMarketing\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MarketingEmailRecipient extends Model
{
    protected $table = 'marketing_email_recipients';

    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'custom_vars_json' => 'array',
            'sent_at' => 'datetime',
        ];
    }

    public function campaign(): BelongsTo
    {
        return $this->belongsTo(MarketingEmailCampaign::class, 'campaign_id');
    }
}
