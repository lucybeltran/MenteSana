<?php

namespace App\Http\Controllers;

use App\Models\AdminNotification;
use App\Models\Appointment;
use App\Models\UserNotification;
use App\Support\RoleAuth;
use Illuminate\Http\Request;

class VirtualSessionController extends Controller
{
    public const REQUIRED_MINUTES = 45;

    public function enter(int $id)
    {
        $appointment = Appointment::with(['professional.user', 'patient', 'review'])->findOrFail($id);

        $guard = RoleAuth::detectGuard();
        $user  = RoleAuth::user($guard)
            ?? auth('web')->user()
            ?? auth('professional')->user()
            ?? auth('admin')->user();

        if (!$user) {
            return redirect()->route('login');
        }

        $isPatient      = $appointment->patient_id === $user->id;
        $isProfessional = $appointment->professional && $appointment->professional->user_id === $user->id;
        $isAdmin        = $user->hasRole('admin');

        if (!$isPatient && !$isProfessional && !$isAdmin) {
            abort(403, 'No tienes permiso para acceder a esta sala privada.');
        }

        if (!$appointment->room_link) {
            $appointment->update([
                'room_link' => 'https://meet.jit.si/MenteSana-' . $appointment->id . '-' . substr(md5((string) $appointment->id), 0, 8),
            ]);
        }

        // Registrar que sí se ingresó a la sala virtual
        if (!$appointment->session_started_at) {
            $appointment->update([
                'session_started_at' => now(),
                'virtual_minutes'    => max(1, (int) $appointment->virtual_minutes),
            ]);
        }

        $elapsedSeconds = max(
            (int) $appointment->virtual_minutes * 60,
            (int) $appointment->session_started_at->diffInSeconds(now())
        );

        // Si ya superó los 45 minutos en sala, completar automáticamente para ambos
        if ($elapsedSeconds >= self::REQUIRED_MINUTES * 60 && $appointment->status !== 'completed') {
            $this->completeVirtualAppointment($appointment, intdiv($elapsedSeconds, 60), false);
            $appointment->refresh();
        }

        $roomName = basename(parse_url($appointment->room_link, PHP_URL_PATH)) ?: ('MenteSanaRoom' . $appointment->id);
        $returnUrl = $isProfessional ? route('profesional.panel') : route('dashboard');

        return view('appointments.virtual-room', compact(
            'appointment',
            'roomName',
            'elapsedSeconds',
            'isPatient',
            'isProfessional',
            'returnUrl'
        ));
    }

    public function heartbeat(Request $request, int $id)
    {
        $appointment = Appointment::with(['professional', 'patient'])->findOrFail($id);

        $guard = RoleAuth::detectGuard($request);
        $user  = RoleAuth::user($guard)
            ?? auth('web')->user()
            ?? auth('professional')->user()
            ?? auth('admin')->user();

        if (!$user) {
            abort(403);
        }

        $isPatient      = $appointment->patient_id === $user->id;
        $isProfessional = $appointment->professional && $appointment->professional->user_id === $user->id;
        $isAdmin        = $user->hasRole('admin');

        if (!$isPatient && !$isProfessional && !$isAdmin) {
            abort(403);
        }

        if (!$appointment->session_started_at) {
            $appointment->session_started_at = now();
        }

        $realElapsedSeconds = (int) $appointment->session_started_at->diffInSeconds(now());
        $clientSeconds      = (int) $request->input('elapsed_seconds', 0);

        // Simular los 45 minutos cumplidos para prueba académica
        if ($request->boolean('simulate_threshold')) {
            $appointment->session_started_at = now()->subMinutes(self::REQUIRED_MINUTES);
            $totalMinutes = self::REQUIRED_MINUTES;
        } else {
            $bestSeconds  = max((int) $appointment->virtual_minutes * 60, $realElapsedSeconds, min($clientSeconds, $realElapsedSeconds + 60));
            $totalMinutes = max(1, intdiv($bestSeconds, 60));
        }

        $completedJustNow = false;
        if ($totalMinutes >= self::REQUIRED_MINUTES && $appointment->status !== 'completed') {
            $this->completeVirtualAppointment($appointment, $totalMinutes, false);
            $completedJustNow = true;
        } else {
            $appointment->update([
                'session_started_at' => $appointment->session_started_at,
                'virtual_minutes'    => max((int) $appointment->virtual_minutes, $totalMinutes),
            ]);
        }

        return response()->json([
            'status'             => $appointment->fresh()->status,
            'virtual_minutes'    => max((int) $appointment->virtual_minutes, $totalMinutes),
            'completed_just_now' => $completedJustNow,
        ]);
    }

    /**
     * Respaldo: si por corte de conexión u otra razón no se alcanzaron los 45 min,
     * pero SÍ se ingresó previamente a la sala (session_started_at != null),
     * permite concluir y marcar como cumplida dejando constancia del ingreso.
     */
    public function completeAfterEntry(Request $request, int $id)
    {
        $appointment = Appointment::with(['professional', 'patient'])->findOrFail($id);

        $guard = RoleAuth::detectGuard($request);
        $user  = RoleAuth::user($guard)
            ?? auth('web')->user()
            ?? auth('professional')->user();

        if (!$user) {
            abort(403);
        }

        $isPatient      = $appointment->patient_id === $user->id;
        $isProfessional = $appointment->professional && $appointment->professional->user_id === $user->id;

        if (!$isPatient && !$isProfessional) {
            abort(403);
        }

        if (!$appointment->session_started_at) {
            return back()->with('error', 'Para concluir una sesión virtual antes de los 45 minutos, primero debe haberse registrado el ingreso a la sala.');
        }

        $loggedMins = max(1, (int) $appointment->virtual_minutes, (int) $appointment->session_started_at->diffInMinutes(now()));

        if ($appointment->status !== 'completed') {
            $this->completeVirtualAppointment($appointment, $loggedMins, true);
        }

        if ($request->expectsJson()) {
            return response()->json([
                'status'             => 'completed',
                'virtual_minutes'    => $loggedMins,
                'completed_just_now' => true,
            ]);
        }

        return back()
            ->with('active_tab', 'historial')
            ->with('appt_updated', '✅ Sesión virtual concluida con ingreso a sala verificado. Ya figura en el historial y habilita calificación.');
    }

    protected function completeVirtualAppointment(Appointment $appointment, int $minutes, bool $earlyWithEntry): void
    {
        $recordedMins = $earlyWithEntry ? max(1, $minutes) : max(self::REQUIRED_MINUTES, $minutes);

        $appointment->update([
            'status'                            => 'completed',
            'virtual_minutes'                   => $recordedMins,
            'professional_confirmed_attendance' => true,
            'patient_confirmed_attendance'      => true,
        ]);

        if ($appointment->professional) {
            $appointment->professional->increment('completed_appointments_count');

            $tag = $earlyWithEntry
                ? "ingreso verificado ({$recordedMins} min)"
                : "+{$recordedMins} min cumplidos";

            AdminNotification::create([
                'type'            => 'session_completed',
                'title'           => "✅ Sesión virtual completada ({$tag})",
                'message'         => "Videoconsulta finalizada entre {$appointment->professional->full_name} y " . ($appointment->anonymous_alias ?? $appointment->patient->name) . '.',
                'professional_id' => $appointment->professional->id,
                'action_tab'      => 'citas',
            ]);

            UserNotification::notifyUser(
                $appointment->professional->user_id,
                'professional',
                "✅ Videoconsulta completada ({$tag})",
                'La sesión virtual quedó registrada como cumplida en tu historial de atenciones.',
                route('profesional.panel'),
                'completed'
            );

            UserNotification::notifyUser(
                $appointment->patient_id,
                'patient',
                '✅ ¡Tu videoconsulta quedó completada!',
                "Tu sesión con {$appointment->professional->full_name} fue validada. ¡Ya puedes dejar tu opinión!",
                route('profesionales.show', $appointment->professional->slug) . '#opiniones',
                'completed'
            );
        }
    }
}
