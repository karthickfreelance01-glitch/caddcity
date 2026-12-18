<?php

use App\Models\PageSection;
use App\Models\Setting;
use Illuminate\Support\Facades\Storage;

if (! function_exists('setting')) {
    function setting(string $key, $default = null)
    {
        return Setting::get($key, $default);
    }
}

if (! function_exists('cms')) {
    /**
     * Page content managed from Admin > Page Content.
     * cms('home') returns all sections; cms('home', 'hero.title', 'Default') returns one value.
     */
    function cms(string $page, ?string $key = null, $default = null)
    {
        $data = PageSection::forPage($page);

        if ($key === null) {
            return $data;
        }

        $value = data_get($data, $key);

        return ($value === null || $value === '') ? $default : $value;
    }
}

if (! function_exists('cms_section')) {
    /**
     * One section's data. Returns null when the section is switched off in the admin
     * (so views can hide it), or [] when it has not been created yet.
     */
    function cms_section(string $page, string $section): ?array
    {
        $data = PageSection::forPage($page);

        return array_key_exists($section, $data) ? $data[$section] : [];
    }
}

if (! function_exists('cms_items')) {
    /** Repeater items of a section, always an array. */
    function cms_items(string $page, string $key): array
    {
        $items = data_get(PageSection::forPage($page), $key);

        return is_array($items) ? array_values($items) : [];
    }
}

if (! function_exists('cms_lines')) {
    /** A textarea "one item per line" field as an array. */
    function cms_lines(string $page, string $key): array
    {
        $value = data_get(PageSection::forPage($page), $key);
        if (is_array($value)) {
            return array_values(array_filter($value));
        }

        return array_values(array_filter(array_map('trim', preg_split('/\r\n|\r|\n/', (string) $value))));
    }
}

if (! function_exists('media')) {
    /** Resolve an image value: full URL, file in /public, or file on the "public" storage disk. */
    function media(?string $path, ?string $fallback = null): ?string
    {
        if (! $path) {
            return $fallback ? media($fallback) : null;
        }
        if (preg_match('#^(https?:)?//#i', $path) || str_starts_with($path, 'data:')) {
            return $path;
        }
        $path = ltrim($path, '/');
        if (file_exists(public_path($path))) {
            return asset($path);
        }

        return asset('storage/'.$path);
    }
}

if (! function_exists('fa_icon')) {
    /**
     * Font Awesome 6 needs a style class (fa-solid / fa-regular / fa-brands).
     * Accepts "fa-gear" or "fa-solid fa-gear" and always returns a class that renders.
     */
    function fa_icon(?string $icon, string $default = 'fa-solid fa-circle'): string
    {
        $icon = trim((string) $icon);
        if ($icon === '') {
            return $default;
        }
        if (! preg_match('/(^|\s)(fa-(solid|regular|brands|light|thin|duotone)|fas|far|fab|fal|fad)(\s|$)/', $icon)) {
            $icon = 'fa-solid '.$icon;
        }

        return $icon;
    }
}

if (! function_exists('digits')) {
    function digits(?string $value): string
    {
        return preg_replace('/\D+/', '', (string) $value);
    }
}

if (! function_exists('whatsapp_url')) {
    function whatsapp_url(?string $text = null): string
    {
        $number = digits(setting('whatsapp_number', '919655005188'));

        return 'https://wa.me/'.$number.($text ? '?text='.rawurlencode($text) : '');
    }
}

if (! function_exists('tel_url')) {
    function tel_url(?string $phone): string
    {
        $phone = (string) $phone;

        return 'tel:'.(str_starts_with(trim($phone), '+') ? '+' : '').digits($phone);
    }
}

if (! function_exists('store_upload')) {
    /** Store an uploaded image on the public disk and return its relative path. */
    function store_upload(?\Illuminate\Http\UploadedFile $file, string $folder = 'uploads'): ?string
    {
        if (! $file || ! $file->isValid()) {
            return null;
        }

        return $file->store($folder, 'public');
    }
}

if (! function_exists('delete_upload')) {
    function delete_upload(?string $path): void
    {
        if ($path && ! preg_match('#^(https?:)?//#i', $path) && ! file_exists(public_path(ltrim($path, '/')))) {
            Storage::disk('public')->delete($path);
        }
    }
}
