<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RestrictAdminToPanel
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();
        if ($user?->role !== 'admin'
            || in_array('admin', $request->route()->gatherMiddleware(), true)
            || $request->routeIs('logout')
            || ($request->routeIs('verification.*') && ! $user->hasVerifiedEmail())) {
            return $next($request);
        }

        if (! $request->isMethodSafe() || $request->is('api/*') || $request->expectsJson()) {
            abort(403, 'Akun admin hanya dapat mengakses panel admin.');
        }

        return redirect()->route('admin.dashboard');
    }
}
