<?php
// app/Models/ProductsPageSection.php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProductsPageSection extends Model
{
    protected $table = 'products_page_sections';
    
    protected $fillable = ['section_key', 'content'];
    
    protected $casts = ['content' => 'array'];

    public static function getSection(string $key): array
    {
        $section = static::where('section_key', $key)->first();
        return $section ? $section->content : [];
    }

    public static function setSection(string $key, array $content): void
    {
        static::updateOrCreate(
            ['section_key' => $key],
            ['content' => $content]
        );
    }
}