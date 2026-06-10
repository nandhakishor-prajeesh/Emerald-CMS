<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;

class Category extends Model
{
    protected $fillable = [
        'name',
        'slug',
        'status',
        'deleted_at',
    ];

    protected $casts = [
        'status'     => 'boolean',
        'deleted_at' => 'datetime',
    ];

    /**
     * Scope to exclude soft-deleted records by default.
     */
    protected static function booted(): void
    {
        static::addGlobalScope('notDeleted', function (Builder $builder) {
            $builder->whereNull('deleted_at');
        });
    }

    /**
     * Remove the global scope so you can query deleted records when needed.
     * Usage: Category::withTrashed()->get()
     */
    public static function withTrashed(): Builder
    {
        return static::withoutGlobalScope('notDeleted');
    }

    public function products()
    {
        return $this->hasMany(Product::class);
    }
}