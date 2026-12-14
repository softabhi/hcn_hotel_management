<?php

namespace Modules\SeoAndBlog\Models;

use Illuminate\Database\Eloquent\Model;

class SeoKeywordTracker extends Model
{
    protected $table = 'seo_keyword_trackers';

    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'search_volume_estimate' => 'integer',
            'current_rank' => 'integer',
            'previous_rank' => 'integer',
            'best_rank' => 'integer',
            'keyword_in_page' => 'boolean',
            'density_percent' => 'float',
            'rank_history_json' => 'array',
            'last_checked_at' => 'datetime',
        ];
    }
}
