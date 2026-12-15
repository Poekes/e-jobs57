<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserIsApplicant
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (! $user || ! $user->isApplicant()) {
            abort(403, 'Halaman ini khusus untuk akun pelamar.');
        }

        return $next($request);
    }
}
