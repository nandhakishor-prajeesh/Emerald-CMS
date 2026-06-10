<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletes;

class Product extends Model
{

    protected $fillable = [
        'category_id', 'name', 'slug', 'featured_image',
        'short_description', 'description', 'status',
        'meta_title', 'meta_description','deleted_at',

        // SEO
        'meta_title',
        'meta_description',
        'meta_keywords',
        'meta_robots',
        'og_type',
        'og_title',
        'og_description',
        'og_image',
        'canonical',
    ];

    protected $casts = [
        'status' => 'boolean',
    ];

    // ── Scopes ────────────────────────────────────────────────────────────────

    public function scopeActive(Builder $query): Builder
    {
        return $query->whereNull('deleted_at')->where('status', 1);
    }

    public function scopeNotDeleted(Builder $query): Builder
    {
        return $query->whereNull('deleted_at');
    }

    // ── Relationships ─────────────────────────────────────────────────────────

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function images()
    {
        return $this->hasMany(ProductImage::class)
            ->whereNull('deleted_at')
            ->orderBy('sort_order');
    }

    public function primaryImage()
    {
        return $this->hasOne(ProductImage::class)
            ->whereNull('deleted_at')
            ->where('is_primary', 1);
    }

    public function highlights()
    {
        return $this->hasMany(ProductHighlight::class)
            ->whereNull('deleted_at')
            ->orderBy('sort_order');
    }

    public function variants()
    {
        return $this->hasMany(ProductVariant::class)
            ->whereNull('deleted_at')
            ->orderBy('id');
    }

    /**
     * Product-level specifications (no variant linked).
     */
    public function specifications()
    {
        return $this->hasMany(ProductSpecification::class)
            ->whereNull('deleted_at')
            ->whereNull('variant_id')
            ->orderBy('sort_order');
    }

    /**
     * All specifications including variant-linked ones.
     */
    public function allSpecifications()
    {
        return $this->hasMany(ProductSpecification::class)
            ->whereNull('deleted_at')
            ->orderBy('sort_order');
    }

    // ── Helpers ───────────────────────────────────────────────────────────────

    public function hasVariants(): bool
    {
        return $this->variants()->exists();
    }

    public function getFeaturedImageUrlAttribute(): ?string
    {
        return $this->featured_image ? asset($this->featured_image) : null;
    }
}