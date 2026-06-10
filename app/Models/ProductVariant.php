<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ProductVariant extends Model
{
    use SoftDeletes;

    protected $table = 'product_variants';

    protected $fillable = [
        'product_id',
        'name',
        'sku',
        'price',
        'attributes',
    ];

    protected $casts = [
        'price'      => 'decimal:2',
        'attributes' => 'array',
    ];

    // ── Accessors ─────────────────────────────────────────────────────────────

    /**
     * The root cause of the bug:
     *
     * Inside a model accessor/mutator, $this->attributes refers to Laravel's
     * internal raw column store — NOT the 'attributes' JSON column value.
     *
     * To read the cast value of the 'attributes' column you must use
     * $this->getAttribute('attributes'), which goes through the cast pipeline
     * and returns the decoded array.
     */
    public function getPriceNoteAttribute(): ?string
    {
        $attrs = $this->getAttribute('attributes');

        if (empty($attrs) || !is_array($attrs)) {
            return null;
        }

        return $attrs['price_note'] ?? null;
    }

    // ── Mutators ──────────────────────────────────────────────────────────────

    public function setPriceNoteAttribute($value): void
    {
        // Read the current decoded array via getAttribute (not $this->attributes)
        $attrs = $this->getAttribute('attributes') ?? [];

        if ($value !== null && $value !== '') {
            $attrs['price_note'] = $value;
        } else {
            unset($attrs['price_note']);
        }

        // Write back through the raw attributes store so the cast encodes it
        $this->attributes['attributes'] = json_encode($attrs);
    }

    // ── Relationships ─────────────────────────────────────────────────────────

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function specifications()
    {
        return $this->hasMany(ProductSpecification::class, 'variant_id')
            ->whereNull('deleted_at')
            ->orderBy('sort_order');
    }

    // ── Helpers ───────────────────────────────────────────────────────────────

    public function hasSpecifications(): bool
    {
        return $this->specifications()->exists();
    }
}