<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use App\Models\Setting;

class CheckMaintenanceMode
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $settings = Setting::first();

        if ($settings && $settings->baotri == 1) {
            // Cho phép Admin truy cập dù đang bảo trì
            if (auth()->check() && auth()->user()->level == 9) {
                return $next($request);
            }

            // Danh sách các route ngoại lệ (Admin panel, Auth, và assets)
            $except = [
                'Admin*',
                'Auth*',
                'login',
                'logout',
                'assets*',
                'storage*'
            ];

            // Nếu không phải route ngoại lệ thì hiển thị trang bảo trì
            if (!$request->is($except)) {
                return response()->view('errors.maintenance', [], 503);
            }
        }

        return $next($request);
    }
}
