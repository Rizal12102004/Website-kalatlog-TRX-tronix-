<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AdminMiddleware
{
    /**
     * Handle an incoming request.
     */
    public function handle(
        Request $request,
        Closure $next
    ): Response {

        // =================================================
        // BELUM LOGIN
        // =================================================

        if (!auth()->check()) {

            return redirect()
                ->route('login');
        }


        // =================================================
        // BUKAN ADMIN
        // =================================================

        if (auth()->user()->role !== 'admin') {

            return redirect()
                ->route('home')
                ->with(
                    'error',
                    'Anda tidak memiliki akses ke halaman admin.'
                );
        }


        // =================================================
        // ADMIN
        // =================================================

        return $next($request);
    }
}