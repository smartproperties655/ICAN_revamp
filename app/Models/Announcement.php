<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Announcement extends Model
{
    use HasFactory;

    protected $table = 'announcements';

    protected $fillable = [
        'title', 'announcement_category_id', 'description',
        'announcement_date', 'cta_text', 'cta_type', 'cta_url', 'cta_file', 'status',
    ];

    protected function casts(): array
    {
        return [
            'title'             => 'string',
            'announcement_date' => 'date',
            'status'            => 'boolean',
            'created_at'        => 'datetime:Y-m-d H:i:s',
            'updated_at'        => 'datetime:Y-m-d H:i:s',
        ];
    }

    public function announcement_category(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(\App\Models\AnnouncementCategory::class);
    }

    public function getCtaFileUrlAttribute(): ?string
    {
        return $this->cta_file ? asset('storage/' . $this->cta_file) : null;
    }

    // Resolve the final CTA link regardless of type
    public function getCtaLinkAttribute(): ?string
    {
        if ($this->cta_type === 'file') return $this->cta_file_url;
        return $this->cta_url ?: null;
    }
}