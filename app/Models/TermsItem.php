<?php
// app/Models/TermsItem.php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TermsItem extends Model
{
    protected $table = 'terms_items';
    
    protected $fillable = ['title', 'content', 'order', 'status'];
    
    protected $casts = [
        'status' => 'boolean',
        'order' => 'integer',
    ];
    
    public static function getActive()
    {
        return static::where('status', true)->orderBy('order')->get();
    }
}