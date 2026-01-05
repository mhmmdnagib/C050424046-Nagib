<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class PasienMiddleware
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (!session()->has('pasien_id')) {
            return redirect()->route('auth.login')->with('error', 'Silakan login sebagai pasien');
        }

        return $next($request);
    }
}
