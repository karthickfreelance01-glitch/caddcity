<?php

namespace App\Support;

use App\Models\SeoPage;

class Seo
{
    /** SEO for a static page managed in Admin > SEO. */
    public static function page(string $key, array $fallback = []): array
    {
        $row = SeoPage::forPage($key);

        return static::make([
            'title' => $row?->meta_title ?: ($fallback['title'] ?? null),
            'description' => $row?->meta_description ?: ($fallback['description'] ?? null),
            'keywords' => $row?->meta_keywords ?: ($fallback['keywords'] ?? null),
            'og_title' => $row?->og_title,
            'og_description' => $row?->og_description,
            'image' => $row?->og_image ?: ($fallback['image'] ?? null),
            'canonical' => $row?->canonical_url,
            'robots' => $row?->robots,
            'schema' => $row?->schema_markup,
        ]);
    }

    public static function make(array $data): array
    {
        $site = setting('site_name', config('app.name'));
        $title = $data['title'] ?? null;

        return [
            'title' => $title ?: $site,
            'description' => $data['description'] ?? null,
            'keywords' => $data['keywords'] ?? null,
            'og_title' => ($data['og_title'] ?? null) ?: ($title ?: $site),
            'og_description' => ($data['og_description'] ?? null) ?: ($data['description'] ?? null),
            'image' => media($data['image'] ?? null) ?: media(setting('logo')),
            'canonical' => ($data['canonical'] ?? null) ?: url()->current(),
            'robots' => ($data['robots'] ?? null) ?: 'index, follow',
            'schema' => $data['schema'] ?? null,
        ];
    }
}
