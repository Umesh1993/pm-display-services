<?php

namespace App\Providers;

use App\Models\SocialLink;
use App\Services\SiteSettings;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        if ($this->app->isProduction()) {
            URL::forceScheme('https');
        }

        View::composer(['layouts.*', 'site.*', 'partials.*'], function ($view) {
            $view->with('settings', app(SiteSettings::class)->all());
        });
        View::composer('layouts.site', function ($view) {
            $view->with('socials', SocialLink::active()->ordered()->get());
        });
    }
}
