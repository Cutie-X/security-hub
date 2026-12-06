<?php

namespace App\Http\Middleware;

use App\Helpers\ActivityLogger;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class LogUserActivity
{
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        // Only log authenticated GET requests
        if (auth()->check() && $request->isMethod('GET')) {
            // Avoid logging logout route to prevent duplicate entries
            if (!$request->routeIs('logout')) {
                ActivityLogger::log(
                    'page_visit',
                    'Visited ' . $request->path(),
                    'low'
                );
            }
        }

        return $response;
    }
}