<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Cache\RateLimiter;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter as Facades;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\Response;

class RateLimitRequests
{
    public function handle(Request $request, Closure $next, $maxAttempts = 60, $decayMinutes = 1)
    {
        $key = $request->ip();

        if (Facades::tooManyAttempts($key, $maxAttempts)) {
            return response()->json([
                'error' => 'Too many requests, please try again later.'
            ], Response::HTTP_TOO_MANY_REQUESTS);
        }

        Facades::hit($key, $decayMinutes * 60);

        $response = $next($request);

        $response->headers->add([
            'X-RateLimit-Limit' => $maxAttempts,
            'X-RateLimit-Remaining' => $maxAttempts - Facades::attempts($key),
            'X-RateLimit-Reset' => Facades::availableIn($key),
        ]);

        return $response;
    }
} 