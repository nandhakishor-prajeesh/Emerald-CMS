<?php
// app/Models/TermsPageSection.php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class TermsPageSection extends Model
{
    protected $table = 'terms_page_sections';
    
    protected $fillable = ['section_key', 'content'];
    
    protected $casts = ['content' => 'array'];

    public static function getSection(string $key): array
    {
        return Cache::remember("terms_page_{$key}", 3600, function () use ($key) {
            $section = static::where('section_key', $key)->first();
            return $section ? $section->content : [];
        });
    }

    public static function setSection(string $key, array $content): void
    {
        static::updateOrCreate(
            ['section_key' => $key],
            ['content' => $content]
        );
        Cache::forget("terms_page_{$key}");
    }
}