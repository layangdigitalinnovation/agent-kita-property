<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;

class Testimonial extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'city', 'rating', 'quote', 'photo_path', 'is_active'];

    protected $casts = [
        'is_active' => 'boolean',
        'rating' => 'integer',
    ];

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    public function getPhotoUrlAttribute(): string
    {
        if ($this->photo_path) {
            if (\Illuminate\Support\Str::startsWith($this->photo_path, ['http://', 'https://'])) {
                return $this->photo_path;
            }
            return asset('storage/' . $this->photo_path);
        }

        return asset('images/customer-dewi.jpg');
    }
}
