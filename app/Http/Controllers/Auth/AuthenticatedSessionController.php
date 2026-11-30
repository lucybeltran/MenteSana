<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    public function create(): View
    {
        return view('auth.login');
    }

    /**
     * Inicia sesión en el guard correspondiente a su rol sin cerrar otras pestañas activas.
     */
    public function store(LoginRequest $request): RedirectResponse
    {
        $credentials = $request->only('email', 'password');

        // Validar credenciales primero
        $user = \App\Models\User::where('email', $credentials['email'])->first();
        if (!$user || !\Illuminate\Support\Facades\Hash::check($credentials['password'], $user->password)) {
            return back()->withErrors([
                'email' => __('auth.failed'),
            ])->onlyInput('email');
        }

        if ($user->hasRole('admin')) {
            Auth::guard('admin')->login($user, $request->boolean('remember'));
            return redirect()->route('admin.dashboard');
        }

        if ($user->professional) {
            Auth::guard('professional')->login($user, $request->boolean('remember'));
            return redirect()->route('profesional.panel');
        }

        Auth::guard('web')->login($user, $request->boolean('remember'));
        return redirect()->intended(route('dashboard'));
    }

    /**
     * Cierra únicamente la sesión de la pestaña actual (sin expulsar a las otras pestañas).
     */
    public function destroy(Request $request): RedirectResponse
    {
        $guard = $request->input('_guard', 'web');

        if ($guard === 'admin') {
            Auth::guard('admin')->logout();
            return redirect()->route('admin.dashboard');
        }

        if ($guard === 'professional') {
            Auth::guard('professional')->logout();
            return redirect()->route('profesional.panel');
        }

        Auth::guard('web')->logout();
        return redirect('/');
    }
}
