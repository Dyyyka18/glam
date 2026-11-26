<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class GlamAuth
{
    public function handle(Request $request, Closure $next): Response
    {
        if (! $request->session()->get('glam_open')) {
            return response()->json(['message' => 'Sesi berakhir, silakan masuk kembali.'], 401);
        }

        return $next($request);
    }
}
