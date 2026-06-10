<?php

// app/Models/SeoSetting.php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SeoSetting extends Model
{
    protected $fillable = [
        'page_key', 'page_name', 'title', 'meta_description',
        'meta_keywords', 'meta_robots', 'og_type', 'og_title',
        'og_description', 'og_image', 'canonical',
    ];
}