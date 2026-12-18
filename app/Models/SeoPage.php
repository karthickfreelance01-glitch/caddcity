<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SeoPage extends Model
{
    protected $fillable = [
        'page_key', 'page_name', 'meta_title', 'meta_description', 'meta_keywords',
        'og_title', 'og_description', 'og_image', 'canonical_url', 'robots', 'schema_markup',
    ];

    public static function forPage(string $key): ?self
    {
        try {
            return static::where('page_key', $key)->first();
        } catch (\Throwable $e) {
            return null;
        }
    }
}
