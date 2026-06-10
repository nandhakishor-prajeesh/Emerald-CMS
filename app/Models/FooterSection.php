<?php
// app/Models/FooterSection.php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class FooterSection extends Model
{
    protected $table = 'footer_sections';
    
    protected $fillable = ['section_key', 'content'];
    
    protected $casts = ['content' => 'array'];

    public static function getSection(string $key): array
    {
        return Cache::remember("footer_{$key}", 3600, function () use ($key) {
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
        Cache::forget("footer_{$key}");
    }
    
    public static function getAllSections(): array
    {
        return [
            'quick_links' => self::getSection('quick_links'),
            'categories' => self::getSection('categories'),
            'others' => self::getSection('others'),
            'contact' => self::getSection('contact'),
            'copyright' => self::getSection('copyright'),
            'social_links' => self::getSection('social_links'),
        ];
    }
}