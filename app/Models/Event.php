<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Event extends Model
{
    use HasFactory;

    protected $table = 'events';

    protected $fillable = [
        'title',
        'slug',
        'tagline',
        'desp',
        'event_category_id',
        'hero_image',
        'brochure',
        'event_date',
        'event_time',
        'venue',
        'currency',
        'price',
        'original_price',
        'is_free',
        'duration',
        'language',
        'certificate',
        'delivery_mode',
        'about_event',
        'who_should_attend',
        'what_you_learn',
        'what_to_expect',
        'agenda',
        'faqs',
        'speakers',
        'meta_title',
        'meta_description',
        'is_published',
        'sort_order',
        'register_link',
    ];

    protected function casts(): array
    {
        return [
            'who_should_attend' => 'array',
            'what_you_learn' => 'array',
            'what_to_expect' => 'array',
            'agenda' => 'array',
            'faqs' => 'array',
            'speakers' => 'array',
            'is_free' => 'boolean',
            'is_published' => 'boolean',
            'event_date' => 'date',
            'created_at' => 'datetime:Y-m-d H:i:s',
            'updated_at' => 'datetime:Y-m-d H:i:s',
        ];
    }

    protected static function boot(): void
    {
        parent::boot();
        static::creating(function ($model) {
            if (empty($model->slug)) {
                $model->slug = Str::slug($model->title);
            }
        });
    }

    public function event_category(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(\App\Models\EventCategory::class, 'event_category_id');
    }

    public function scopePublished($query)
    {
        return $query->where('is_published', true)->orderBy('event_date');
    }

    public function getHeroImageUrlAttribute(): string
    {
        if (!$this->hero_image)
            return asset('assets/img/education/course-default.webp');
        return asset('storage/' . $this->hero_image);
    }

    public function getBrochureUrlAttribute(): ?string
    {
        return $this->brochure ? asset('storage/' . $this->brochure) : null;
    }

    public function getFormattedPriceAttribute(): string
    {
        if ($this->is_free)
            return 'FREE';
        if (!$this->price)
            return 'Contact Us';
        return ($this->currency ?? 'PKR') . ' ' . number_format($this->price, 0);
    }
}