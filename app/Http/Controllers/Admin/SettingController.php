<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\SettingRequest;
use App\Services\ImageService;
use App\Services\SettingService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class SettingController extends Controller
{
    public function __construct(private SettingService $settings) {}

    public function edit(?string $group = null): View
    {
        $groups = config('site.groups');
        $group ??= 'brand';
        abort_unless(isset($groups[$group]), 404);

        return view('admin.settings.edit', [
            'groups' => $groups,
            'group' => $group,
            'fields' => array_filter($this->settings->fields(), fn ($f) => $f['group'] === $group),
            'values' => $this->settings->all(),
        ]);
    }

    public function update(SettingRequest $request, ImageService $images, string $group): RedirectResponse
    {
        abort_unless(isset(config('site.groups')[$group]), 404);

        $values = [];
        foreach ($request->groupFields() as $key => $field) {
            $values[$key] = match ($field['type']) {
                'image' => $images->fromRequestOrLibrary($request, $key, $this->settings->get($key), 'site', match ($key) { 'logo' => 600, 'favicon' => 256, default => 1920 }, $key.'_library'),
                'boolean' => $request->validated($key) ? '1' : '0',
                default => $request->validated($key),
            };
        }

        $this->settings->save($values);

        return redirect()->route('admin.settings.edit', $group)->with('success', 'Konten berhasil disimpan.');
    }
}
