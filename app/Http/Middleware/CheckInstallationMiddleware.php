<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\File;

class CheckInstallationMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next)
    {
        // Only redirect if lock file is missing and not already on install pages
        if (!File::exists(storage_path('installed.lock')) && !str_starts_with($request->path(), 'install')) {
            return redirect('/install');
        }
        /*if (!File::exists(base_path('install/installed.lock')) && !str_starts_with($request->path(), 'install')) {
            return redirect('/install');
        }*/

        return $next($request);
    }
}
