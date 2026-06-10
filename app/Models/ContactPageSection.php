<?php
// app/Models/ContactPageSection.php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ContactPageSection extends Model
{
    protected $table = 'contact_page_sections';
    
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