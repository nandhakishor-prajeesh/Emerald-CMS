<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProductHighlight extends Model
{
    protected $fillable = [
        'product_id',
        'label',
        'icon',
        'sort_order',
        'deleted_at'
    ];

    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}