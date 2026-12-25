<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Blog extends Model
{
    use HasFactory;

    protected $table = 'blogs';

    protected $fillable = [
        'title',
        'slug',
        'blog_category_id',
        'short_desp',
        'detail',
        'feature_image',
        'author',
        'read_time',
        'tags',
        'meta_title',
        'meta_description',
        'meta_keywords',
        'is_published',
        'sort_order',
        'published_at',
    ];

    protected function casts(): array
    {
        return [
            'title' => 'string',
            'short_desp' => 'string',
            'detail' => 'string',
            'tags' => 'array',
            'is_published' => 'boolean',
            'published_at' => 'datetime',
            'created_at' => 'datetime:Y-m-d H:i:s',
            'updated_at' => 'datetime:Y-m-d H:i:s',
        ];
    }

    // ── Boot: auto slug ───────────────────────────────────────────
    protected static function boot(): void
    {
        parent::boot();
        static::creating(function ($model) {
            if (empty($model->slug)) {
                $model->slug = Str::slug($model->title);
            }
        });
    }

    // ── Relationships ─────────────────────────────────────────────
    public function blog_category(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(BlogCategory::class, 'blog_category_id');
    }

    // ── Scopes ────────────────────────────────────────────────────
    public function scopePublished($query)
    {
        return $query->where('is_published', true)->orderBy('published_at', 'desc');
    }

    // ── Accessors ─────────────────────────────────────────────────
    public function getFeatureImageUrlAttribute(): string
    {
        if (!$this->feature_image)
            return asset('assets/img/blog/default.webp');
        if (str_starts_with($this->feature_image, 'blogs/')) {
            return asset('storage/' . $this->feature_image);
        }
        return asset('storage/uploads/images/' . $this->feature_image);
    }
}