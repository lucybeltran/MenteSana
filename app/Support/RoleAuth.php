<?php

namespace App\Support;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RoleAuth
{
    public static function detectGuard(?Request $request = null): string
    {
        $request = $request ?: request();

        $explicit = $request->input('_guard') ?: $request->query('guard');
        if (in_array($explicit, ['admin', 'professional', 'web'], true)) {
            return $explicit;
        }

        if ($request->is('admin') || $request->is('admin/*')) {
            return 'admin';
        }

        if ($request->is('profesional') || $request->is('profesional/*')) {
            return 'professional';
        }

        return 'web';
    }

    public static function user(?string $guard = null): ?User
    {
        $guard = $guard ?: self::detectGuard();

        if ($guard === 'admin') {
            if (Auth::guard('admin')->check() && Auth::guard('admin')->user()->hasRole('admin')) {
                return Auth::guard('admin')->user();
            }
            if (Auth::guard('web')->check() && Auth::guard('web')->user()->hasRole('admin')) {
                return Auth::guard('web')->user();
            }
            return null;
        }

        if ($guard === 'professional') {
            if (Auth::guard('professional')->check() && Auth::guard('professional')->user()->professional) {
                return Auth::guard('professional')->user();
            }
            if (Auth::guard('web')->check() && Auth::guard('web')->user()->professional) {
                return Auth::guard('web')->user();
            }
            return null;
        }

        return Auth::guard('web')->user();
    }

    public static function professionalUser(): ?User
    {
        return self::user('professional');
    }

    public static function patientUser(): ?User
    {
        return Auth::guard('web')->user();
    }

    public static function adminUser(): ?User
    {
        return self::user('admin');
    }
}
