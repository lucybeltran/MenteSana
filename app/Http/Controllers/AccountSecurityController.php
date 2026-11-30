<?php

namespace App\Http\Controllers;

use App\Models\AdminNotification;
use App\Models\UserNotification;
use App\Support\RoleAuth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class AccountSecurityController extends Controller
{
    public function updateEmail(Request $request)
    {
        $guard = RoleAuth::detectGuard($request);
        $user  = RoleAuth::user($guard);

        if (!$user) {
            abort(403);
        }

        $validated = $request->validate([
            'name'             => ['required', 'string', 'max:255'],
            'email'            => ['required', 'string', 'lowercase', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
            'phone'            => ['nullable', 'string', 'max:30'],
            'current_password' => ['required', 'string'],
        ], [
            'email.unique'              => 'Este correo electrónico ya está siendo utilizado por otra cuenta.',
            'current_password.required' => 'Por seguridad, ingresa tu contraseña actual para confirmar el cambio.',
        ]);

        if (!Hash::check($validated['current_password'], $user->password)) {
            return back()
                ->with('active_tab', 'seguridad')
                ->with('active_admin_tab', 'seguridad')
                ->withErrors(['current_password' => 'La contraseña actual ingresada no es correcta.']);
        }

        $oldEmail = $user->email;
        $user->update([
            'name'  => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'] ?? $user->phone,
        ]);

        if ($user->professional && $user->professional->full_name !== $validated['name']) {
            $user->professional->update(['full_name' => $validated['name']]);
        }

        if ($guard === 'admin') {
            AdminNotification::create([
                'type'       => 'security',
                'title'      => '🔐 Datos de cuenta de Administrador actualizados',
                'message'    => "El correo administrativo se actualizó a {$user->email}.",
                'action_tab' => 'seguridad',
            ]);
            return redirect()->route('admin.dashboard')
                ->with('active_admin_tab', 'seguridad')
                ->with('success', '🔐 ¡Tus datos de cuenta y correo electrónico fueron actualizados de forma segura!');
        }

        UserNotification::notifyUser(
            $user->id,
            $guard === 'professional' ? 'professional' : 'patient',
            '🔐 Datos de acceso actualizados',
            "Tu correo de acceso quedó registrado como {$user->email}" . ($oldEmail !== $user->email ? " (anterior: {$oldEmail})." : '.'),
            $guard === 'professional' ? route('profesional.panel') : route('dashboard'),
            'security'
        );

        return back()
            ->with('active_tab', 'seguridad')
            ->with('profile_saved', '🔐 ¡Tu nombre y correo electrónico fueron actualizados con éxito!');
    }

    public function updatePassword(Request $request)
    {
        $guard = RoleAuth::detectGuard($request);
        $user  = RoleAuth::user($guard);

        if (!$user) {
            abort(403);
        }

        $validated = $request->validate([
            'current_password_for_pass' => ['required', 'string'],
            'password' => [
                'required',
                'confirmed',
                Password::min(8)
                    ->mixedCase()
                    ->numbers()
                    ->symbols(),
            ],
        ], [
            'password.min'       => 'La nueva contraseña debe tener al menos 8 caracteres.',
            'password.confirmed' => 'La confirmación de la nueva contraseña no coincide.',
        ]);

        if (!Hash::check($validated['current_password_for_pass'], $user->password)) {
            return back()
                ->with('active_tab', 'seguridad')
                ->with('active_admin_tab', 'seguridad')
                ->withErrors(['current_password_for_pass' => 'Tu contraseña actual no es correcta.']);
        }

        $user->update([
            'password' => Hash::make($validated['password']),
        ]);

        if ($guard === 'admin') {
            AdminNotification::create([
                'type'       => 'security',
                'title'      => '🛡️ Contraseña de Administrador actualizada',
                'message'    => 'Se estableció una nueva contraseña de alta seguridad en la cuenta administrativa.',
                'action_tab' => 'seguridad',
            ]);
            return redirect()->route('admin.dashboard')
                ->with('active_admin_tab', 'seguridad')
                ->with('success', '🛡️ ¡Contraseña actualizada con estándares de alta seguridad!');
        }

        UserNotification::notifyUser(
            $user->id,
            $guard === 'professional' ? 'professional' : 'patient',
            '🛡️ Contraseña actualizada con éxito',
            'Tu clave de seguridad cumple todos los requisitos de protección y ya está activa.',
            $guard === 'professional' ? route('profesional.panel') : route('dashboard'),
            'security'
        );

        return back()
            ->with('active_tab', 'seguridad')
            ->with('profile_saved', '🛡️ ¡Tu contraseña segura ha sido actualizada correctamente!');
    }
}
