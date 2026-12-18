<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PageSection;
use App\Support\FormData;
use Illuminate\Http\Request;

class PageContentController extends Controller
{
    public function index()
    {
        return view('admin.pages.index', ['pages' => config('cms.pages')]);
    }

    public function edit(string $page)
    {
        $config = config("cms.pages.$page");
        abort_unless($config, 404);

        $rows = PageSection::where('page', $page)->get()->keyBy('section');

        return view('admin.pages.edit', compact('page', 'config', 'rows'));
    }

    public function update(Request $request, string $page)
    {
        $config = config("cms.pages.$page");
        abort_unless($config, 404);

        FormData::validateImages($request, 'files');

        $data = FormData::mergeUploads($request->input('data', []), $request->file('files', []), "pages/$page");
        $active = $request->input('active', []);

        foreach ($config['sections'] as $section => $sectionConfig) {
            $values = FormData::clean($data[$section] ?? [], $sectionConfig['fields']);

            PageSection::updateOrCreate(
                ['page' => $page, 'section' => $section],
                ['data' => $values, 'is_active' => isset($active[$section])]
            );
        }

        $redirect = redirect()->route('admin.pages.edit', $page)
            ->with('success', $config['label'].' updated successfully.');

        return $request->filled('_section') ? $redirect->withFragment($request->input('_section')) : $redirect;
    }
}
