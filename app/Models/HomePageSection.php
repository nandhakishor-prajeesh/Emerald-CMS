<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HomePageSection extends Model
{
    protected $fillable = ['section_key', 'content'];
    protected $casts = ['content' => 'array'];

    public static function getSection(string $key): array
    {
        return static::where('section_key', $key)->value('content') ?? [];
    }

    public static function setSection(string $key, array $content): void
    {
        static::updateOrCreate(
            ['section_key' => $key],
            ['content' => $content]
        );
    }
}