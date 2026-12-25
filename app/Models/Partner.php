<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Partner extends Model
{
    use HasFactory;

    protected $table = 'partners';

    protected $fillable = [
        'title', 'category', 'logo', 'description', 'sort_order', 'status',
    ];

    protected function casts(): array
    {
        return [
            'title'      => 'string',
            'status'     => 'boolean',
            'created_at' => 'datetime:Y-m-d H:i:s',
            'updated_at' => 'datetime:Y-m-d H:i:s',
        ];
    }

    public function getLogoUrlAttribute(): string
    {
        if (!$this->logo) return asset('assets/img/default-partner.webp');
        return asset('storage/' . $this->logo);
    }

    public function scopeActive($query)
    {
        return $query->where('status', true)->orderBy('sort_order');
    }
}