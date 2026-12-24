<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\MediaService;
use App\Services\SiteSettings;
use Illuminate\Http\Request;

class SettingsController extends Controller
{
    public function edit(SiteSettings $settings)
    {
        return view('admin.settings', ['values' => $settings->all(), 'fields' => SiteSettings::FIELDS]);
    }

    public function update(Request $request, SiteSettings $settings, MediaService $media)
    {
        $rules = [];
        foreach (SiteSettings::FIELDS as $key => [, $type, $rule]) {
            $rules[$key] = $type === 'image' ? 'nullable|image|mimes:png,jpg,jpeg,webp|max:2048' : $rule;
        }
        $data = $request->validate($rules);
        $current = $settings->all();

        foreach (SiteSettings::FIELDS as $key => [, $type]) {
            if ($type !== 'image') {
                continue;
            }
            unset($data[$key]);
            if ($request->hasFile($key)) {
                $media->delete($current[$key]);
                $data[$key] = $media->storeImage($request->file($key), 'brand');
            }
        }
        $settings->save($data);

        return back()->with('status', 'Settings saved.');
    }
}
