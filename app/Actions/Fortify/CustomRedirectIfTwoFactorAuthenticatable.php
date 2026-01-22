<?php

namespace App\Actions\Fortify;

use Illuminate\Support\Facades\Auth;
use Laravel\Fortify\Fortify;

class CustomRedirectIfTwoFactorAuthenticatable
{
    public function handle($request, $next)
    {
        $user = Auth::user();

        if (!$user) {
            return $next($request);
        }

        // SKIP 2FA FOR THESE ROLES
        if ($user->hasAnyRole(['Super Admin', 'Admin', 'Employee'])) {
            return $next($request);
        }

        // DEFAULT FORTIFY BEHAVIOR FOR CUSTOMERS
        if (Fortify::confirmsTwoFactorAuthentication()) {
            if ($user->two_factor_secret) {
                return redirect()->route('two-factor.login');
            }
        }

        return $next($request);
    }
}
