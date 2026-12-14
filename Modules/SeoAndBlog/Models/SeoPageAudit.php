<?php

namespace Modules\SeoAndBlog\Models;

use Illuminate\Database\Eloquent\Model;

class SeoPageAudit extends Model
{
    protected $table = 'seo_page_audits';

    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'performance_score' => 'integer',
            'seo_score' => 'integer',
            'accessibility_score' => 'integer',
            'best_practices_score' => 'integer',
            'lcp_ms' => 'integer',
            'cls_score' => 'float',
            'inp_ms' => 'integer',
            'html_size_kb' => 'float',
            'response_time_ms' => 'integer',
            'checks_json' => 'array',
            'recommendations_json' => 'array',
            'audited_at' => 'datetime',
        ];
    }
}
