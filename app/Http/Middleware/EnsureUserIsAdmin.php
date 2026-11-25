<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserIsAdmin
{
    /**
     * Pastikan pengguna yang masuk memiliki peran pengurus / admin.
     * Jika donatur biasa mencoba membuka area admin, alihkan ke dashboard donatur.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (! $user) {
            return redirect()->route('login');
        }

        if ($user->role === 'donatur') {
            return redirect()->route('donor.dashboard')
                ->with('info', 'Halaman panel admin khusus untuk pengurus yayasan.');
        }

        return $next($request);
    }
}
