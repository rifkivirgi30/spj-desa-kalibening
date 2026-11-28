<?php

namespace App\Http\Middleware;

use Illuminate\Auth\AuthenticationException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class ValidatePasswordSession
{
    public function handle(Request $request, \Closure $next): Response
    {
        $user = $request->user();

        if (! $request->hasSession() || $user === null) {
            return $next($request);
        }

        $sessionPasswordHash = $request->session()->get('managed_password_hash');

        if (! is_string($sessionPasswordHash) && Auth::guard()->viaRemember()) {
            // AuthenticateSession has already validated the remembered password hash.
            $sessionPasswordHash = $user->getAuthPassword();
            $request->session()->put('managed_password_hash', $sessionPasswordHash);
        }

        if (! is_string($sessionPasswordHash) || ! hash_equals($user->getAuthPassword(), $sessionPasswordHash)) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            throw new AuthenticationException(
                'Unauthenticated.',
                [Auth::getDefaultDriver()],
                route('login')
            );
        }

        return $next($request);
    }
}
