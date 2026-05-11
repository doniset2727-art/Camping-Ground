<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;


class AdminMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next)
    {
        // Cek apakah user sudah login
        if (auth()->check()) {
            if (auth()->user()->role === 'admin' && !$request->is('admin/*')) {
                return redirect()->route('admin.dashboard');
            }

            if (auth()->user()->role === 'admin') {
                return $next($request);
            }
        }

        if ($request->is('admin/*')) {
            return redirect('/')->with('error', 'Akses ditolak!');
        }

        return $next($request);
    }
}
