<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class UniversalPage extends Model
{
    use HasFactory;

    protected $table = 'universal_pages';

    protected $fillable = [
        'page_title','slug','url_keyword','page_type','status','seo_title','seo_description','featured_image',
        'hero_enabled','hero_eyebrow','hero_title','hero_subtitle','hero_description','hero_image',
        'hero_primary_cta_text','hero_primary_cta_link','hero_secondary_cta_text','hero_secondary_cta_link','hero_bg_color',
        'bullets_enabled','bullets_title','bullets_intro','bullets_image','bullets_items','bullets_bg_color',
        'editor1_enabled','editor1_title','editor1_content','editor1_bg_color',
        'cards1_enabled','cards1_title','cards1_intro','cards1_items','cards1_bg_color',
        'process_enabled','process_title','process_intro','process_items','process_bg_color',
        'cards2_enabled','cards2_title','cards2_intro','cards2_items','cards2_bg_color',
        'editor2_enabled','editor2_title','editor2_content','editor2_bg_color',
        'cta1_enabled','cta1_title','cta1_description','cta1_primary_text','cta1_primary_link','cta1_secondary_text','cta1_secondary_link','cta1_bg_color',
        'faq_enabled','faq_title','faq_intro','faq_items','faq_bg_color',
        'cta2_enabled','cta2_title','cta2_description','cta2_primary_text','cta2_primary_link','cta2_secondary_text','cta2_secondary_link','cta2_bg_color',
        'quick_facts_enabled','quick_facts_title','quick_facts_description',
        'quick_facts_btn1_text','quick_facts_btn1_link','quick_facts_btn2_text','quick_facts_btn2_link',
        'quick_facts_items','quick_facts_bg_color',
        'link_boxes_enabled','link_boxes_title','link_boxes_description','link_boxes_items','link_boxes_bg_color',
    ];

    protected function casts(): array
    {
        return [
            'status'          => 'boolean',
            'hero_enabled'    => 'boolean',
            'bullets_enabled' => 'boolean',
            'bullets_items'   => 'array',
            'editor1_enabled' => 'boolean',
            'cards1_enabled'  => 'boolean',
            'cards1_items'    => 'array',
            'process_enabled' => 'boolean',
            'process_items'   => 'array',
            'cards2_enabled'  => 'boolean',
            'cards2_items'    => 'array',
            'editor2_enabled' => 'boolean',
            'cta1_enabled'    => 'boolean',
            'faq_enabled'          => 'boolean',
            'faq_items'            => 'array',
            'cta2_enabled'         => 'boolean',
            'quick_facts_enabled'  => 'boolean',
            'quick_facts_items'    => 'array',
            'link_boxes_enabled'   => 'boolean',
            'link_boxes_items'     => 'array',
            'created_at'           => 'datetime:Y-m-d H:i:s',
            'updated_at'      => 'datetime:Y-m-d H:i:s',
        ];
    }

    protected static function boot(): void
    {
        parent::boot();
        static::creating(function ($model) {
            if (empty($model->slug)) {
                $model->slug = Str::slug($model->page_title);
            }
        });
    }

    public function getFeaturedImageUrlAttribute(): string
    {
        return $this->featured_image ? asset('storage/' . $this->featured_image) : asset('assets/img/default.webp');
    }

    public function getHeroImageUrlAttribute(): string
    {
        return $this->hero_image ? asset('storage/' . $this->hero_image) : '';
    }

    public function getBulletsImageUrlAttribute(): string
    {
        return $this->bullets_image ? asset('storage/' . $this->bullets_image) : '';
    }
}