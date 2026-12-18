<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use App\Support\FormData;
use Illuminate\Http\Request;

class SettingController extends Controller
{
    public function edit(?string $group = null)
    {
        $groups = config('cms.settings');
        $group = $group ?: array_key_first($groups);
        abort_unless(isset($groups[$group]), 404);

        return view('admin.settings.edit', [
            'groups' => $groups,
            'group' => $group,
            'config' => $groups[$group],
            'values' => Setting::query()->pluck('value', 'key')->toArray(),
        ]);
    }

    public function update(Request $request, string $group)
    {
        $config = config("cms.settings.$group");
        abort_unless($config, 404);

        $rules = [];
        foreach ($config['fields'] as $key => $field) {
            $rules["data.$key"] = match ($field['type']) {
                'url' => ['nullable', 'url', 'max:500'],
                'html', 'textarea' => ['nullable', 'string', 'max:20000'],
                default => ['nullable', 'string', 'max:1000'],
            };
        }
        $request->validate($rules, [], collect($config['fields'])->mapWithKeys(fn ($f, $k) => ["data.$k" => $f['label']])->all());
        FormData::validateImages($request, 'files');

        $data = FormData::mergeUploads($request->input('data', []), $request->file('files', []), 'settings');

        $values = [];
        foreach ($config['fields'] as $key => $field) {
            $values[$key] = isset($data[$key]) ? trim((string) $data[$key]) : '';
        }
        if (isset($values['whatsapp_number'])) {
            $values['whatsapp_number'] = digits($values['whatsapp_number']);
        }

        Setting::setMany($values);

        return redirect()->route('admin.settings.edit', $group)->with('success', $config['label'].' settings saved.');
    }
}
