<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Gallery extends Model
{
    use HasFactory;

    protected $table = 'galleries';

    protected $fillable = ['title', 'slide1', 'slide2', 'slide3', 'is_active'];

    protected function casts(): array
    {
        return [
            'slide1' => 'array',
            'slide2' => 'array',
            'slide3' => 'array',
            'is_active' => 'boolean',
            'created_at' => 'datetime:Y-m-d H:i:s',
            'updated_at' => 'datetime:Y-m-d H:i:s',
        ];
    }

    // Helper: get image URL for a slide item
    public static function imageUrl(?string $path): string
    {
        if (!$path)
            return asset('https://via.placeholder.com/350?text=No+Image');
        return asset('storage/' . $path);
    }
}