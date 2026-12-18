<?php

namespace App\Support;

use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Validation\ValidationException;

/**
 * Helpers for the schema-driven admin forms (config/cms.php).
 */
class FormData
{
    public const IMAGE_MIMES = ['jpg', 'jpeg', 'png', 'webp', 'gif', 'svg', 'ico', 'avif'];

    /** Every uploaded file under $key must be an image of at most 4 MB. */
    public static function validateImages(Request $request, string $key): void
    {
        $errors = [];
        foreach (static::flattenFiles($request->file($key, [])) as $path => $file) {
            $ext = strtolower($file->getClientOriginalExtension());
            if (! $file->isValid()) {
                $errors[$key.'.'.$path] = 'Upload failed for '.$file->getClientOriginalName().' (check upload_max_filesize in php.ini).';
            } elseif (! in_array($ext, static::IMAGE_MIMES, true)) {
                $errors[$key.'.'.$path] = $file->getClientOriginalName().' is not an image (allowed: '.implode(', ', static::IMAGE_MIMES).').';
            } elseif ($file->getSize() > 4 * 1024 * 1024) {
                $errors[$key.'.'.$path] = $file->getClientOriginalName().' is larger than 4 MB.';
            }
        }
        if ($errors) {
            throw ValidationException::withMessages($errors);
        }
    }

    /** Store uploaded files and write their paths into $data at the same position. */
    public static function mergeUploads(array $data, $files, string $folder): array
    {
        foreach (static::flattenFiles($files) as $path => $file) {
            if ($stored = store_upload($file, $folder)) {
                data_set($data, $path, $stored);
            }
        }

        return $data;
    }

    /** @return array<string, UploadedFile> dot-path => file */
    public static function flattenFiles($files, string $prefix = ''): array
    {
        $out = [];
        if ($files instanceof UploadedFile) {
            return [rtrim($prefix, '.') => $files];
        }
        foreach ((array) $files as $key => $value) {
            $out += static::flattenFiles($value, $prefix.$key.'.');
        }

        return $out;
    }

    /** Normalise a section's values against its field schema (re-index repeaters, drop empty rows, trim). */
    public static function clean(array $values, array $fields): array
    {
        $out = [];
        foreach ($fields as $name => $field) {
            $value = $values[$name] ?? null;

            if (($field['type'] ?? 'text') === 'repeater') {
                $rows = [];
                foreach ((array) $value as $row) {
                    if (! is_array($row)) {
                        continue;
                    }
                    $row = static::clean($row, $field['fields']);
                    if (collect($row)->filter(fn ($v) => $v !== null && $v !== '')->isNotEmpty()) {
                        $rows[] = $row;
                    }
                }
                $out[$name] = $rows;
            } else {
                $out[$name] = is_string($value) ? trim($value) : $value;
            }
        }

        return $out;
    }
}
