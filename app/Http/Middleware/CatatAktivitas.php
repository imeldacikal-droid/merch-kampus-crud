<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\Response;

class CatatAktivitas
{
    public function handle(Request $request, Closure $next): Response
    {
        Log::info('Akses Admin', [
            'email' => $request->user()?->email ?? 'tamu',
            'path' => $request->path(),
        ]);

        return $next($request);
    }
}