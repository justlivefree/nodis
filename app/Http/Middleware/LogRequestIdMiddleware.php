<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Log;
use Symfony\Component\HttpFoundation\Response;

class LogRequestIdMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        Log::withContext([
            'request-id' => (string)Str::uuid()
        ]);
        return $next($request);
    }
}
