<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;

class Article extends Model
{
    use HasFactory, \App\Models\Concerns\NotifiesIndexNow;

    protected $fillable = ['title', 'slug', 'category', 'excerpt', 'body', 'cover_image', 'published_at'];

    protected $casts = [
        'published_at' => 'datetime',
    ];

    public function scopePublished(Builder $query): Builder
    {
        return $query->whereNotNull('published_at')->where('published_at', '<=', now());
    }

    public function getCoverImageUrlAttribute(): string
    {
        if ($this->cover_image) {
            if (\Illuminate\Support\Str::startsWith($this->cover_image, ['http://', 'https://'])) {
                return $this->cover_image;
            }
            return asset('storage/' . $this->cover_image);
        }

        return asset('images/placeholder-property.jpg');
    }

    protected function indexNowRoute(): string
    {
        return 'articles.show';
    }

    public function isPublicState(): bool
    {
        return $this->published_at && $this->published_at->lte(now());
    }
}
