<?php
// app/Models/FaqItem.php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FaqItem extends Model
{
    protected $table = 'faq_items';
    
    protected $fillable = ['category', 'question', 'answer', 'order', 'status'];
    
    protected $casts = [
        'status' => 'boolean',
        'order' => 'integer',
    ];
    
    public static function getByCategory(string $category = null)
    {
        $query = static::where('status', true)->orderBy('order');
        
        if ($category && $category !== 'all') {
            $query->where('category', $category);
        }
        
        return $query->get();
    }
    
    public static function getCategories()
    {
        return static::select('category')
            ->distinct()
            ->where('status', true)
            ->orderBy('category')
            ->pluck('category');
    }
}