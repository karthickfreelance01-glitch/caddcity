<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class PageSection extends Model
{
    protected $fillable = ['page', 'section', 'data', 'is_active'];

    protected $casts = [
        'data' => 'array',
        'is_active' => 'boolean',
    ];

    public static function cacheKey(string $page): string
    {
        return 'page_sections_'.$page;
    }

    /**
     * All sections of a page as [section => data]. Inactive sections are returned as null.
     */
    public static function forPage(string $page): array
    {
        return Cache::rememberForever(static::cacheKey($page), function () use ($page) {
            try {
                return static::where('page', $page)->get()
                    ->mapWithKeys(fn ($s) => [$s->section => $s->is_active ? ($s->data ?? []) : null])
                    ->toArray();
            } catch (\Throwable $e) {
                return [];
            }
        });
    }

    protected static function booted(): void
    {
        static::saved(fn ($s) => Cache::forget(static::cacheKey($s->page)));
        static::deleted(fn ($s) => Cache::forget(static::cacheKey($s->page)));
    }
}
