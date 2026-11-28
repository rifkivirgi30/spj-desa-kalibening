<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RequirePasswordChange
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        $mustCompleteSecuritySetup = $user && ! $user->kode_pemulihan;

        if ($mustCompleteSecuritySetup && ! $request->routeIs('akun.index', 'akun.security.setup', 'logout')) {
            return redirect()->route('akun.index')->with('status', 'Lengkapi kata sandi dan kode pemulihan sebelum melanjutkan.');
        }

        return $next($request);
    }
}
