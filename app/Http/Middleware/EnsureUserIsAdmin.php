<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Admin panel guard: the user must be a team member, and their role must allow this page.
 */
class EnsureUserIsAdmin
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        abort_unless($user?->isAdmin(), 403, 'Only team members can access this area.');
        abort_unless($user->canOpen($request->route()?->getName()), 403, 'Your role does not include this page. Ask an administrator for access.');

        return $next($request);
    }
}
