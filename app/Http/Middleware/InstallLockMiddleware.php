<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;

class InstallLockMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        /*if (!File::exists(storage_path('installed.lock')) && !str_starts_with($request->path(), 'install')) {
            return redirect('/install');
        }*/
        /*if (!File::exists(base_path('install/installed.lock')) && !str_starts_with($request->path(), 'install')) {
            return redirect('/install');
        }*/

        // return $next($request);

        $lockFilePath = base_path('install/installed.lock');

        // If app is installed and NOT trying to view step3, redirect to home
        if (File::exists($lockFilePath)) {
            if (!session()->has('step') || session('step') !== '3') {
                return redirect('/');
            }
        }

        /*if (File::exists($lockFilePath) && session('step') !== '3') {
            return redirect('/');
        }*/

        return $next($request);
    }
}
