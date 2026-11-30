<?php

namespace App\Http\Controllers;

use App\Models\AdminNotification;
use App\Models\Appointment;
use App\Models\Professional;
use App\Models\ProfessionalBlockedDate;
use App\Models\ProfessionalDayAvailability;
use App\Models\ProfessionalSchedule;
use App\Models\Specialty;
use App\Models\UserNotification;
use App\Support\RoleAuth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    // ─── PORTAL Y SESIÓN INDEPENDIENTE DEL PROFESIONAL (/profesional) ─────────
    public function professionalPanel()
    {
        $profUser = RoleAuth::professionalUser();
        if (!$profUser || !$profUser->professional) {
            return view('auth.professional-login');
        }

        return view('dashboard', [
            'panelUser'   => $profUser,
            'activeGuard' => 'professional',
        ]);
    }

    public function professionalLogin(Request $request)
    {
        $credentials = $request->validate([
            'email'    => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        if (!Auth::guard('professional')->attempt($credentials)) {
            return back()->withErrors([
                'email' => 'Correo o contraseña incorrectos.',
            ])->onlyInput('email');
        }

        if (!Auth::guard('professional')->user()->professional) {
            Auth::guard('professional')->logout();
            return back()->withErrors([
                'email' => 'Esta cuenta no corresponde a un perfil profesional registrado.',
            ]);
        }

        return redirect()->route('profesional.panel');
    }

    public function professionalLogout()
    {
        Auth::guard('professional')->logout();
        return redirect()->route('profesional.panel');
    }

    // ─── PROFESSIONAL: Update profile info, avatar & pricing per specialty ────
    public function updateProfile(Request $request)
    {
        $request->validate([
            'avatar'                           => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
            'bio'                              => 'nullable|string|max:1500',
            'approach'                         => 'nullable|string|max:800',
            'price_from'                       => 'required|integer|min:20|max:9999',
            'price_to'                         => 'nullable|integer|min:0|max:9999',
            'modality'                         => 'required|in:presential,virtual,both',
            'zone'                             => 'nullable|string|max:255',
            'years_experience'                 => 'nullable|integer|min:0|max:60',
            'specialties'                      => 'nullable|array',
            'specialties.*.id'                 => 'required|exists:specialties,id',
            'specialties.*.enabled'            => 'nullable|boolean',
            'specialties.*.custom_price'       => 'nullable|integer|min:20|max:9999',
            'specialties.*.session_duration'   => 'nullable|string|max:30',
        ]);

        $profUser = RoleAuth::professionalUser();
        $prof     = $profUser?->professional;
        if (!$prof) {
            abort(403);
        }

        $avatarPath = $prof->avatar;
        if ($request->hasFile('avatar')) {
            $uploadDir = public_path('uploads/avatars');
            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0755, true);
            }
            $ext = $request->file('avatar')->getClientOriginalExtension() ?: 'jpg';
            $fileName = 'prof_' . $prof->id . '_' . time() . '.' . $ext;
            $request->file('avatar')->move($uploadDir, $fileName);
            $avatarPath = 'uploads/avatars/' . $fileName;
            $profUser->update(['avatar' => $avatarPath]);
        }

        $customPrices = [];
        if ($request->has('specialties') && is_array($request->specialties)) {
            $syncData = [];
            foreach ($request->specialties as $spec) {
                if (!empty($spec['enabled'])) {
                    $customPrice = isset($spec['custom_price']) && $spec['custom_price'] !== ''
                        ? (int) $spec['custom_price']
                        : null;

                    if ($customPrice !== null) {
                        $customPrices[] = $customPrice;
                    }

                    $syncData[$spec['id']] = [
                        'custom_price'     => $customPrice,
                        'session_duration' => !empty($spec['session_duration']) ? $spec['session_duration'] : '50 min',
                    ];
                }
            }
            if (!empty($syncData)) {
                $prof->specialties()->sync($syncData);
            }
        }

        $basePrice = (int) $request->price_from;
        $minPrice  = !empty($customPrices) ? min(array_merge([$basePrice], $customPrices)) : $basePrice;
        $maxPrice  = max(array_merge([$basePrice, (int) ($request->price_to ?? $basePrice)], $customPrices));

        $prof->update([
            'avatar'           => $avatarPath,
            'bio'              => $request->bio ?? $prof->bio,
            'approach'         => $request->approach ?? $prof->approach,
            'price_from'       => $minPrice,
            'price_to'         => $maxPrice,
            'modality'         => $request->modality,
            'zone'             => $request->zone,
            'years_experience' => $request->years_experience ?? $prof->years_experience,
        ]);

        return back()
            ->with('active_tab', 'perfil')
            ->with('profile_saved', '¡Tu foto, perfil y tarifas por especialidad se guardaron correctamente!');
    }

    // ─── BOTH ROLES: Confirm presential attendance (dual check + live alert) ──
    public function confirmPresentialAttendance(Request $request, int $id)
    {
        $guard = RoleAuth::detectGuard($request);
        $user  = RoleAuth::user($guard);
        $appt  = Appointment::with(['professional', 'patient'])->findOrFail($id);

        if (!$user) {
            abort(403);
        }

        $isProf    = ($guard === 'professional' || $user->professional) && $user->professional?->id === $appt->professional_id;
        $isPatient = ($guard === 'web' || !$user->professional) && $appt->patient_id === $user->id;

        if (!$isProf && !$isPatient) {
            abort(403);
        }

        if ($isProf) {
            $appt->professional_confirmed_attendance = true;
        }
        if ($isPatient) {
            $appt->patient_confirmed_attendance = true;
        }

        if ($appt->professional_confirmed_attendance && $appt->patient_confirmed_attendance) {
            if ($appt->status !== 'completed') {
                $appt->status = 'completed';
                $appt->professional?->increment('completed_appointments_count');

                AdminNotification::create([
                    'type'            => 'session_completed',
                    'title'           => '📍 Consulta presencial confirmada por ambos (2/2)',
                    'message'         => "{$appt->professional->full_name} y " . ($appt->anonymous_alias ?? $appt->patient->name) . " confirmaron su asistencia presencial.",
                    'professional_id' => $appt->professional_id,
                    'action_tab'      => 'citas',
                ]);

                UserNotification::notifyUser(
                    $appt->patient_id,
                    'patient',
                    '✅ ¡Consulta presencial completada (2/2)!',
                    "Ambos confirmaron la sesión con {$appt->professional->full_name}. ¡Ya puedes dejar tu calificación!",
                    route('profesionales.show', $appt->professional->slug) . '#opiniones',
                    'completed'
                );

                UserNotification::notifyUser(
                    $appt->professional->user_id,
                    'professional',
                    '✅ ¡Consulta presencial completada (2/2)!',
                    'Tú y el paciente confirmaron la asistencia presencial. Ya figura en tu historial.',
                    route('profesional.panel'),
                    'completed'
                );
            }
            $appt->save();

            return back()
                ->with('active_tab', 'historial')
                ->with('appt_updated', '✅ ¡Asistencia confirmada por ambas partes (2/2)! La sesión presencial quedó completada y habilitada para calificación.');
        }

        $appt->save();

        if ($isProf) {
            UserNotification::notifyUser(
                $appt->patient_id,
                'patient',
                '📍 Tu especialista confirmó la atención presencial (1/2)',
                "{$appt->professional->full_name} registró la consulta. Confirma tu asistencia en tu panel para completarla.",
                route('dashboard'),
                'attendance'
            );
        } else {
            UserNotification::notifyUser(
                $appt->professional->user_id,
                'professional',
                '📍 El paciente confirmó asistencia presencial (1/2)',
                ($appt->anonymous_alias ?? $appt->patient->name) . ' marcó que asistió. Confirma en tu panel para cerrar el 2/2.',
                route('profesional.panel'),
                'attendance'
            );
        }

        return back()
            ->with('active_tab', 'citas')
            ->with('appt_updated', '📍 Tu asistencia presencial fue registrada (1/2). Se envió notificación en tiempo real a la otra parte.');
    }

    // ─── PROFESSIONAL: Save 5-day date & hour availability ───────────────────
    public function saveFiveDayAvailability(Request $request)
    {
        $request->validate([
            'days'                  => 'required|array',
            'days.*.date'           => 'required|date',
            'days.*.is_available'   => 'nullable|boolean',
            'days.*.hours'          => 'nullable|array',
            'days.*.hours.*'        => 'string',
            'days.*.note'           => 'nullable|string|max:200',
        ]);

        $prof = RoleAuth::professionalUser()?->professional;
        if (!$prof) {
            abort(403);
        }

        foreach ($request->days as $dayInput) {
            $dateStr     = $dayInput['date'];
            $isAvailable = !empty($dayInput['is_available']);
            $hours       = $isAvailable ? array_values($dayInput['hours'] ?? []) : [];
            $note        = $dayInput['note'] ?? null;

            if ($isAvailable) {
                ProfessionalBlockedDate::where('professional_id', $prof->id)
                    ->whereDate('blocked_date', $dateStr)
                    ->delete();
            }

            ProfessionalDayAvailability::updateOrCreate(
                [
                    'professional_id' => $prof->id,
                    'date'            => $dateStr,
                ],
                [
                    'is_available'    => $isAvailable,
                    'available_hours' => $hours,
                    'note'            => $note,
                ]
            );
        }

        return back()
            ->with('active_tab', 'horarios')
            ->with('schedule_saved', '¡Disponibilidad de los próximos 5 días actualizada en tiempo real!');
    }

    // ─── PROFESSIONAL: Save weekly schedule ───────────────────────────────────
    public function saveSchedule(Request $request)
    {
        $request->validate([
            'schedules'               => 'nullable|array',
            'schedules.*.day_of_week' => 'required|integer|between:0,6',
            'schedules.*.start_time'  => 'nullable|string',
            'schedules.*.end_time'    => 'nullable|string',
            'schedules.*.is_active'   => 'nullable|boolean',
        ]);

        $prof = RoleAuth::professionalUser()?->professional;
        if (!$prof) {
            abort(403);
        }

        ProfessionalSchedule::where('professional_id', $prof->id)->delete();

        foreach ($request->schedules ?? [] as $s) {
            if (!empty($s['is_active']) && !empty($s['start_time']) && !empty($s['end_time'])) {
                $start = substr($s['start_time'], 0, 5);
                $end   = substr($s['end_time'], 0, 5);
                if ($end <= $start) {
                    $end = '18:00';
                }
                ProfessionalSchedule::create([
                    'professional_id' => $prof->id,
                    'day_of_week'     => (int) $s['day_of_week'],
                    'start_time'      => $start,
                    'end_time'        => $end,
                    'is_active'       => true,
                ]);
            }
        }

        return back()
            ->with('active_tab', 'horarios')
            ->with('schedule_saved', '¡Tus días y horarios de atención se guardaron correctamente!');
    }

    // ─── PROFESSIONAL: Block a specific date ─────────────────────────────────
    public function blockDate(Request $request)
    {
        $request->validate([
            'blocked_date' => 'required|date|after_or_equal:today',
            'reason'       => 'nullable|string|max:200',
        ]);

        $prof = RoleAuth::professionalUser()?->professional;
        if (!$prof) {
            abort(403);
        }

        ProfessionalBlockedDate::updateOrCreate(
            ['professional_id' => $prof->id, 'blocked_date' => $request->blocked_date],
            ['reason' => $request->reason ?: 'Día no disponible']
        );

        return back()
            ->with('active_tab', 'horarios')
            ->with('schedule_saved', 'Fecha bloqueada. Los pacientes verán que ese día no atiendes.');
    }

    // ─── PROFESSIONAL: Unblock a date ────────────────────────────────────────
    public function unblockDate(Request $request, int $id)
    {
        $prof = RoleAuth::professionalUser()?->professional;
        if (!$prof) {
            abort(403);
        }

        ProfessionalBlockedDate::where('professional_id', $prof->id)->where('id', $id)->delete();

        return back()
            ->with('active_tab', 'horarios')
            ->with('schedule_saved', 'Fecha habilitada nuevamente para recibir pacientes.');
    }

    // ─── PROFESSIONAL: Confirm pending appointment ────────────────────────────
    public function markConfirmed(Request $request, int $id)
    {
        $prof = RoleAuth::professionalUser()?->professional;
        if (!$prof) {
            abort(403);
        }

        $appt = Appointment::where('id', $id)->where('professional_id', $prof->id)->firstOrFail();
        $appt->update(['status' => 'confirmed']);

        UserNotification::notifyUser(
            $appt->patient_id,
            'patient',
            "✓ ¡Cita confirmada con {$prof->full_name}!",
            'Tu consulta para el ' . $appt->slot_start->format('d/m/Y \a \l\a\s H:i') . ' fue confirmada. Revisa tu recordatorio.',
            route('dashboard'),
            'confirmed'
        );

        return back()
            ->with('active_tab', 'citas')
            ->with('appt_updated', 'Cita confirmada. El paciente recibió la notificación en tiempo real.');
    }

    // ─── PROFESSIONAL: Mark appointment as completed ──────────────────────────
    public function markCompleted(Request $request, int $id)
    {
        $prof = RoleAuth::professionalUser()?->professional;
        if (!$prof) {
            abort(403);
        }

        $appt = Appointment::where('id', $id)->where('professional_id', $prof->id)->firstOrFail();
        if ($appt->status !== 'completed') {
            $appt->update(['status' => 'completed']);
            $prof->increment('completed_appointments_count');

            UserNotification::notifyUser(
                $appt->patient_id,
                'patient',
                "✅ Sesión completada con {$prof->full_name}",
                'Tu consulta fue registrada como cumplida. ¡Ya puedes dejar tu opinión y estrellas!',
                route('profesionales.show', $prof->slug) . '#opiniones',
                'completed'
            );
        }

        return back()
            ->with('active_tab', 'citas')
            ->with('appt_updated', 'Sesión marcada como cumplida y notificada al paciente.');
    }

    // ─── PROFESSIONAL: Mark appointment as cancelled ──────────────────────────
    public function markCancelled(Request $request, int $id)
    {
        $prof = RoleAuth::professionalUser()?->professional;
        if (!$prof) {
            abort(403);
        }

        $appt = Appointment::where('id', $id)->where('professional_id', $prof->id)->firstOrFail();
        $appt->update([
            'status'        => 'cancelled',
            'cancel_reason' => $request->input('reason', 'Reprogramación solicitada por el especialista'),
        ]);

        UserNotification::notifyUser(
            $appt->patient_id,
            'patient',
            "⚠️ Cita reprogramada/cancelada por {$prof->full_name}",
            'Puedes elegir un nuevo horario disponible cuando gustes.',
            route('profesionales.show', $prof->slug),
            'cancelled'
        );

        return back()
            ->with('active_tab', 'citas')
            ->with('appt_updated', 'Cita cancelada y paciente notificado en tiempo real.');
    }

    // ─── PROFESSIONAL: Delete (soft-hide) appointment from their history ──────
    public function professionalDeleteHistory(int $id)
    {
        $prof = RoleAuth::professionalUser()?->professional;
        if (!$prof) {
            abort(403);
        }

        $appt = Appointment::where('id', $id)->where('professional_id', $prof->id)->firstOrFail();
        $appt->update(['professional_deleted' => true]);

        return back()
            ->with('active_tab', 'historial')
            ->with('appt_updated', 'Registro eliminado de tu historial de atenciones.');
    }

    // ─── PROFESSIONAL: Clear ALL their history ────────────────────────────────
    public function professionalClearAllHistory()
    {
        $prof = RoleAuth::professionalUser()?->professional;
        if (!$prof) {
            abort(403);
        }

        Appointment::where('professional_id', $prof->id)
            ->whereIn('status', ['completed', 'cancelled'])
            ->update(['professional_deleted' => true]);

        return back()
            ->with('active_tab', 'historial')
            ->with('appt_updated', 'Todo tu historial de atenciones pasadas fue limpiado.');
    }

    // ─── PATIENT: Cancel upcoming appointment ─────────────────────────────────
    public function patientCancelAppointment(int $id)
    {
        $user = RoleAuth::patientUser();
        if (!$user) {
            abort(403);
        }

        $appt = Appointment::with('professional')->where('id', $id)->where('patient_id', $user->id)->firstOrFail();
        $appt->update([
            'status'        => 'cancelled',
            'cancel_reason' => 'Cancelada por el paciente',
        ]);

        if ($appt->professional) {
            UserNotification::notifyUser(
                $appt->professional->user_id,
                'professional',
                '⚠️ Cita cancelada por el paciente',
                ($appt->anonymous_alias ?? $user->name) . ' canceló su cita del ' . $appt->slot_start->format('d/m/Y H:i') . '. Ese horario vuelve a estar libre.',
                route('profesional.panel'),
                'cancelled'
            );
        }

        return back()
            ->with('active_tab', 'citas')
            ->with('appt_deleted', 'Tu cita ha sido cancelada y el especialista fue notificado.');
    }

    // ─── PATIENT: Delete (soft-hide) appointment from their history ───────────
    public function patientDeleteHistory(int $id)
    {
        $user = RoleAuth::patientUser();
        if (!$user) {
            abort(403);
        }

        $appt = Appointment::where('id', $id)->where('patient_id', $user->id)->firstOrFail();
        $appt->update(['patient_deleted' => true]);

        return back()
            ->with('active_tab', 'historial')
            ->with('appt_deleted', 'Registro eliminado de tu historial de sesiones.');
    }

    // ─── PATIENT: Clear ALL their history ─────────────────────────────────────
    public function patientClearAllHistory()
    {
        $user = RoleAuth::patientUser();
        if (!$user) {
            abort(403);
        }

        Appointment::where('patient_id', $user->id)
            ->whereIn('status', ['completed', 'cancelled'])
            ->update(['patient_deleted' => true]);

        return back()
            ->with('active_tab', 'historial')
            ->with('appt_deleted', 'Todo tu historial de sesiones pasadas ha sido eliminado.');
    }
}
