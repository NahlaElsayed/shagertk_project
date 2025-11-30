<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AdminMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        if (!$request->user() || $request->user()->role !== 'admin') {
            // For API requests, return JSON
            if ($request->expectsJson() || $request->is('api/*')) {
                return response()->json(['message' => 'Access Denied. Admins Only.'], 403);
            }
            
            // For web requests, redirect to login
            return redirect('/login')->with('error', 'Access Denied. Admins Only.');
        }

        return $next($request);
    }
}
