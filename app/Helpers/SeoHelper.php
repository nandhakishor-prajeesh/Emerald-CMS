<?php

namespace App\Helpers;

use App\Models\SeoSetting;
use Illuminate\Support\Facades\Cache;

class SeoHelper
{
    public static function get(string $pageKey): SeoSetting|null
    {
        return Cache::remember("seo_{$pageKey}", 3600, function () use ($pageKey) {
            return SeoSetting::where('page_key', $pageKey)->first();
        });
    }
}