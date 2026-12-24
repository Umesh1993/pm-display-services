<?php

namespace App\Services;

use App\Models\WebsiteSetting;
use Illuminate\Support\Facades\Cache;

class SiteSettings
{
    /** key => [label, type, rules, default] */
    public const FIELDS = [
        'site_name' => ['Business name', 'text', 'required|max:120', 'PM Display Services'],
        'tagline' => ['Tagline', 'text', 'nullable|max:200', 'Premium Catering Displays · Custom Counter Designs · Event Setup'],
        'logo' => ['Logo (PNG / WebP)', 'image', null, null],
        'favicon' => ['Favicon (square PNG)', 'image', null, null],
        'color_dark' => ['Primary colour (black)', 'color', ['required', 'regex:/^#[0-9a-fA-F]{6}$/'], '#0f0e0c'],
        'color_gold' => ['Secondary colour (gold)', 'color', ['required', 'regex:/^#[0-9a-fA-F]{6}$/'], '#c6a15b'],
        'color_cream' => ['Background (cream)', 'color', ['required', 'regex:/^#[0-9a-fA-F]{6}$/'], '#f8f4ec'],
        'phone' => ['Business phone', 'text', 'nullable|max:30', null],
        'whatsapp' => ['WhatsApp number with country code, digits only', 'text', ['nullable', 'regex:/^[0-9]{8,15}$/'], null],
        'email' => ['Email (also receives new enquiries)', 'text', 'nullable|email', null],
        'address' => ['Business address', 'textarea', 'nullable|max:400', 'Vadodara, Gujarat, India'],
        'map_url' => ['Google Maps embed URL', 'text', ['nullable', 'starts_with:https://www.google.com/maps/embed'], null],
        'service_areas' => ['Service areas', 'text', 'nullable|max:300', 'Vadodara and nearby cities'],
        'ga_id' => ['Google Analytics ID (G-XXXX)', 'text', ['nullable', 'regex:/^G-[A-Z0-9]+$/'], null],
        'search_console' => ['Google Search Console verification code', 'text', 'nullable|max:120', null],
    ];

    public function all(): array
    {
        $saved = Cache::rememberForever('site.settings', fn () => WebsiteSetting::pluck('value', 'key')->all());

        return array_merge(array_map(fn ($field) => $field[3], self::FIELDS), $saved);
    }

    public function save(array $values): void
    {
        foreach ($values as $key => $value) {
            WebsiteSetting::updateOrCreate(['key' => $key], ['value' => $value]);
        }
        Cache::forget('site.settings');
    }
}
