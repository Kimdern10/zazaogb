<?php

namespace App\Http\Middleware;

use App\Models\Plugin;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Shows the "coming soon" page to visitors when that plugin is switched on.
 * Logged-in admins still see the real website.
 */
class ComingSoon
{
    public function handle(Request $request, Closure $next): Response
    {
        $config = Plugin::active('coming-soon');

        if ($config && ! $request->user()?->isAdmin()) {
            return response()->view('site.coming-soon', ['config' => $config], 503);
        }

        return $next($request);
    }
}
