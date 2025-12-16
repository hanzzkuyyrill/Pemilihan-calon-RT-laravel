<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class IsUser
{
    public function handle(Request $request, Closure $next): Response
    {
        if (session()->has('warga_id') && session('user_role') === 'warga') {
            return $next($request);
        }

        if ($request->expectsJson()) {
            return response()->json(['message' => 'Silakan login untuk mengakses halaman user.'], 401);
        }

        return redirect()->route('auth.login.user')->with('error', 'Silakan login untuk mengakses halaman user.');
    }
}
