<?php

namespace App\Providers;

use App\Models\Advertisement;
use App\Models\Category;
use App\Models\News;
use App\Models\SiteSetting;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use Illuminate\View\View as ViewInstance;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        if ($this->app->environment('production') || str_starts_with((string) config('app.url'), 'https://')) {
            URL::forceScheme('https');
        }

        View::composer('layouts.app', function (ViewInstance $view): void {
            $showHomepageBikramSambatDate = SiteSetting::homepageBikramSambatDateEnabled();
            $breakingTickerEnabled = SiteSetting::breakingTickerEnabled();

            // Breaking news items
            $breakingHeadlines = News::query()
                ->where('status', 'published')
                ->where('is_breaking', true)
                ->latest()
                ->take(6)
                ->pluck('title');

            if ($breakingHeadlines->isEmpty()) {
                $breakingHeadlines = News::query()
                    ->where('status', 'published')
                    ->latest()
                    ->take(5)
                    ->pluck('title');
            }

            // Categories for global navigation
            $navCategories = Category::query()
                ->where('is_active', true)
                ->orderBy('order')
                ->orderBy('id')
                ->take(12)
                ->get();

            $homepageHeaderAdvertisements = request()->routeIs('admin.*')
                ? new Collection
                : Advertisement::homepageHeaderBanners();

            if ($showHomepageBikramSambatDate) {
                $homepageHeaderAdvertisements = $homepageHeaderAdvertisements
                    ->where('position', 'header')
                    ->values();
            }

            $view->with([
                'breakingTickerEnabled' => $breakingTickerEnabled,
                'breakingHeadlines' => $breakingHeadlines,
                'navCategories' => $navCategories,
                'siteName' => SiteSetting::siteName(),
                'siteNameEn' => SiteSetting::siteNameEn(),
                'siteSlogan' => SiteSetting::siteSlogan(),
                'siteLogo' => SiteSetting::siteLogo(),
                'contactEmail' => SiteSetting::contactEmail(),
                'contactPhone' => SiteSetting::contactPhone(),
                'contactAddress' => SiteSetting::contactAddress(),
                'facebookUrl' => SiteSetting::facebookUrl(),
                'twitterUrl' => SiteSetting::twitterUrl(),
                'youtubeUrl' => SiteSetting::youtubeUrl(),
                'homepageHeaderAdvertisements' => $homepageHeaderAdvertisements,
            ]);
        });
    }
}
