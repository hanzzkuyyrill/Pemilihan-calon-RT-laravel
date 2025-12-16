<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class IsAdmin
{
    public function handle(Request $request, Closure $next): Response
    {
        if (session()->has('is_admin') && session('is_admin') === true) {
            return $next($request);
        }

        // bila pakai guard admin
        try {
            if (Auth::guard('admin')->check()) {
                return $next($request);
            }
        } catch (\Throwable $e) {
            // jika guard admin belum dikonfigurasi, ignore
        }

        return redirect()->route('auth.login.admin')->with('error', 'Anda tidak memiliki akses ke halaman admin.');
    }
}
