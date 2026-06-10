<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FloatingButton extends Model
{
    protected $fillable = ['phone', 'whatsapp'];

    // Always work with a single row
    public static function getSettings()
    {
        return static::firstOrCreate([], [
            'phone'    => '918714704086',
            'whatsapp' => '918714704086',
        ]);
    }
}