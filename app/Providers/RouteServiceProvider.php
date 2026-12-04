<?php

namespace App\Providers;

use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Foundation\Support\Providers\RouteServiceProvider as ServiceProvider;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Route;

class RouteServiceProvider extends ServiceProvider
{
    /**
     * The path to the "home" route for your application.
     *
     * This is used by Laravel authentication to redirect users after login.
     *
     * @var string
     */
    public const HOME = '/';

    /**
     * The controller namespace for the application.
     *
     * When present, controller route declarations will automatically be prefixed with this namespace.
     *
     * @var string|null
     */
    protected $namespace = 'App\Http\Controllers';

    /**
     * Define your route model bindings, pattern filters, etc.
     *
     * @return void
     */
    public function boot()
    {
        $this->configureRateLimiting();

        $this->routes(function () {
            Route::prefix('api')
                ->middleware('api')
                ->namespace($this->namespace)
                ->group(base_path('routes/api.php'));

            // Stateless, CDN-cacheable preview & sitemap routes (no session/cookies)
            Route::namespace($this->namespace)->group(function () {
                Route::get('files/preview/{size}/{path}', [\App\Http\Controllers\ImagesController::class, 'image'])
                    ->where('path', '.*');
                Route::get('assets/preview/{path}.{ext}', [\App\Http\Controllers\ImagesController::class, 'preview']);

                Route::get('sitemap_index.xml', [\App\Http\Controllers\SitemapController::class, 'index'])->name('sitemap.index');
                Route::get('sitemap-core.xml', [\App\Http\Controllers\SitemapController::class, 'core'])->name('sitemap.core');
                Route::get('sitemap-photoshoots.xml', [\App\Http\Controllers\SitemapController::class, 'photoshoots'])->name('sitemap.photoshoots');
                Route::get('sitemap-prompts.xml', [\App\Http\Controllers\SitemapController::class, 'promptsCollection'])->name('sitemap.prompts');
                Route::get('sitemap-skills.xml', [\App\Http\Controllers\SitemapController::class, 'skills'])->name('sitemap.skills');
                Route::get('sitemap-prompt-items.xml', [\App\Http\Controllers\SitemapController::class, 'promptItems'])->name('sitemap.prompt_items');
                Route::get('sitemap-prompt-items-{page}.xml', [\App\Http\Controllers\SitemapController::class, 'promptItems'])->where('page', '[0-9]+');
            });

            Route::middleware('web')
                ->namespace($this->namespace)
                ->group(base_path('routes/web.php'));
        });
    }

    /**
     * Configure the rate limiters for the application.
     *
     * @return void
     */
    protected function configureRateLimiting()
    {
        RateLimiter::for('api', function (Request $request) {
            return Limit::perMinute(60)->by(optional($request->user())->id ?: $request->ip());
        });

        RateLimiter::for('search', function (Request $request) {
            if (\App\Services\AnalyticsService::isSearchEngineCrawler($request)) {
                return Limit::none();
            }

            $limit = max(1, (int) env('RATE_LIMIT_SEARCH_PER_MIN', 30));
            return Limit::perMinute($limit)->by(optional($request->user())->id ?: $request->ip());
        });

        RateLimiter::for('ajax', function (Request $request) {
            if (\App\Services\AnalyticsService::isSearchEngineCrawler($request)) {
                return Limit::none();
            }

            $limit = max(1, (int) env('RATE_LIMIT_AJAX_PER_MIN', 60));
            return Limit::perMinute($limit)->by(optional($request->user())->id ?: $request->ip());
        });
    }
}
