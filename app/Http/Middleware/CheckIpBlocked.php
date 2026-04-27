<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckIpBlocked
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Check IP blocking
        $ip = $request->ip();
        if (\App\Models\IpBlocked::where('ip_address', $ip)->exists()) {
            abort(403, 'IP của bạn đã bị chặn khỏi hệ thống.');
        }

        return $next($request);
    }
}
