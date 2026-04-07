<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class LogRequests
{
    public function handle(Request $request, Closure $next)
    {
        Log::info('Request received', [
            'method' => $request->method(),
            'url' => $request->url(),
            'route' => $request->route() ? $request->route()->getName() : null,
            'controller' => $request->route() ? $request->route()->getActionName() : null,
        ]);

        return $next($request);
    }
} 