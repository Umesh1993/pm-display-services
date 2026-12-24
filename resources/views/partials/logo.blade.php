@if ($settings['logo'])
    <img class="logo" src="{{ \App\Services\MediaService::url($settings['logo']) }}" alt="{{ $settings['site_name'] }}">
@else
    <span class="monogram">PM</span><span class="wordmark">{{ str($settings['site_name'])->after('PM ') }}</span>
@endif
