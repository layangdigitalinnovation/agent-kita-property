<?php

namespace App\Models;

use App\Models\Concerns\Auditable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Builder;

class Listing extends Model
{
    use HasFactory, SoftDeletes, Auditable, \App\Models\Concerns\NotifiesIndexNow;

    protected $fillable = [
        'title',
        'slug',
        'description',
        'property_type_id',
        'area_id',
        'agent_id',
        'address',
        'price',
        'land_area',
        'building_area',
        'bedrooms',
        'bathrooms',
        'car_ports',
        'is_featured',
        'badge',
        'status',
        'cover_image',
        'youtube_url',
        'published_at',
        'sort_order',
        'is_published',
    ];

    protected $casts = [
        'is_featured' => 'boolean',
        'is_published' => 'boolean',
        'published_at' => 'datetime',
        'price' => 'integer',
    ];

    public function propertyType(): BelongsTo
    {
        return $this->belongsTo(PropertyType::class);
    }

    public function area(): BelongsTo
    {
        return $this->belongsTo(Area::class);
    }

    public function agent(): BelongsTo
    {
        return $this->belongsTo(Agent::class);
    }

    public function images(): HasMany
    {
        return $this->hasMany(ListingImage::class)->orderBy('sort_order');
    }

    public function savedBy(): HasMany
    {
        return $this->hasMany(SavedListing::class);
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('status', 'active')
            ->where('is_published', true)
            ->where(function ($q) {
                $q->whereNull('published_at')->orWhere('published_at', '<=', now());
            });
    }

    public function scopeFeatured(Builder $query): Builder
    {
        return $query->where('is_featured', true);
    }

    public function scopeOrderByPriority(Builder $query): Builder
    {
        return $query->orderBy('sort_order')->orderByDesc('published_at');
    }

    public function getFormattedPriceAttribute(): string
    {
        return 'Rp ' . number_format($this->price, 0, ',', '.');
    }

    public function getPrimaryImageUrlAttribute(): string
    {
        if ($this->cover_image) {
            if (\Illuminate\Support\Str::startsWith($this->cover_image, ['http://', 'https://'])) {
                return $this->cover_image;
            }
            return asset('storage/' . $this->cover_image);
        }

        if ($this->relationLoaded('images') && $this->images->isNotEmpty()) {
            return asset('storage/' . $this->images->first()->image_path);
        }

        return asset('images/placeholder-property.jpg');
    }

    public function getLandSizeAttribute(): ?int
    {
        return $this->land_area;
    }

    protected function indexNowRoute(): string
    {
        return 'listings.show';
    }

    public function isPublicState(): bool
    {
        return $this->status === 'active' && $this->is_published
            && (! $this->published_at || $this->published_at->lte(now()));
    }
}
