<?php

namespace Modules\SeoAndBlog\Models;

use App\Models\Property;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class BlogPost extends Model
{
    protected $table = 'blog_posts';

    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'inline_images_json' => 'array',
            'gallery_images_json' => 'array',
            'tags_json' => 'array',
            'seo_score' => 'integer',
            'reading_minutes' => 'integer',
            'is_featured' => 'boolean',
            'allow_comments' => 'boolean',
            'views_count' => 'integer',
            'likes_count' => 'integer',
            'published_at' => 'datetime',
        ];
    }

    public function resolvedThumbnailPath(): string
    {
        $thumb = trim((string) ($this->thumbnail_image ?? ''));
        if ($thumb !== '') {
            return $thumb;
        }

        $feat = trim((string) ($this->featured_image ?? ''));

        return $feat !== '' ? $feat : '/images/hospitality/hero-sanctuary.svg';
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(BlogCategory::class, 'category_id');
    }

    public function property(): BelongsTo
    {
        return $this->belongsTo(Property::class, 'property_id');
    }

    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'author_id');
    }

    public function comments(): HasMany
    {
        return $this->hasMany(BlogComment::class, 'post_id');
    }

    public function approvedComments(): HasMany
    {
        return $this->hasMany(BlogComment::class, 'post_id')->where('status', 'approved')->latest('id');
    }
}
