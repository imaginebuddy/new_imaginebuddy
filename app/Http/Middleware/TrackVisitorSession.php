<?php

namespace App\Http\Middleware;

use Closure;
use App\Services\AnalyticsService;
use Illuminate\Http\Request;

class TrackVisitorSession
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next)
    {
        // Don't track admin panel, image previews, static file routes, legacy purge URLs, sitemaps, auth/OAuth endpoints, internal API pings, or bots
        $isAdminOrInternal = $request->is(
            'panel*',
            'panel/admin*',
            'analytics/ping',
            'analytics/event',
            'files/*',
            'files/preview/*',
            'assets/*',
            'photo/*',
            'oauth/*',
            'login',
            'logout',
            'register',
            'register/*',
            'password/*',
            'sitemap*.xml',
            'sitemaps*.xml'
        );

        $isBot = AnalyticsService::isBotRequest($request);

        if (!$isAdminOrInternal && !$isBot) {
            AnalyticsService::getVisitorId();
        }

        $response = $next($request);

        if (!$isAdminOrInternal && !$isBot && $request->isMethod('get') && !$request->expectsJson() && !$request->ajax()) {
            AnalyticsService::trackRequest();
        }

        return $response;
    }
}
