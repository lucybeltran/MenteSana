<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\Professional;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class AppointmentController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'professional_id' => 'required|exists:professionals,id',
            'date'            => 'required|date',
            'time'            => 'required|string',
            'modality'        => 'required|in:presential,virtual',
            'specialty_name'  => 'nullable|string|max:120',
            'agreed_price'    => 'nullable|integer|min:0|max:9999',
            'is_anonymous'    => 'nullable|boolean',
            'alias_name'      => 'nullable|string|max:100',
            'notes_patient'   => 'nullable|string|max:1000',
        ]);

        $professional = Professional::with(['blockedDates'])->findOrFail($request->professional_id);

        // Validar si la fecha está bloqueada por el especialista
        $blocked = $professional->blockedDates()
            ->whereDate('blocked_date', $request->date)
            ->first();
        if ($blocked) {
            return back()->with('error', 'El especialista no atiende en la fecha seleccionada (' . ($blocked->reason ?: 'No disponible') . '). Por favor elige otro día.');
        }

        // Validar disponibilidad específica configurada por el profesional para esa fecha y hora
        $dayOverride = $professional->dayAvailabilities()
            ->whereDate('date', $request->date)
            ->first();
        if ($dayOverride) {
            if (!$dayOverride->is_available) {
                return back()->with('error', 'El especialista marcó ese día como no disponible. Por favor selecciona otra fecha.');
            }
            $allowedHours = $dayOverride->available_hours ?? [];
            if (!in_array($request->time, $allowedHours, true)) {
                return back()->with('error', 'Esa hora no está habilitada por el especialista. Por favor elige un horario libre.');
            }
        }

        // Usar la sesión del paciente (guard web) sin interferir con pestañas abiertas de Profesional o Admin
        $patientId = auth('web')->id();
        if (!$patientId) {
            $demoPatient = User::where('email', 'ana.demo@mentesana.test')->first();
            if ($demoPatient) {
                auth('web')->login($demoPatient);
                $patientId = $demoPatient->id;
            } else {
                $user = User::create([
                    'name'              => $request->is_anonymous && $request->alias_name ? $request->alias_name : 'Paciente Invitado',
                    'email'             => 'paciente_' . Str::random(6) . '@mentesana.test',
                    'password'          => bcrypt('password123'),
                    'email_verified_at' => now(),
                ]);
                $user->assignRole('patient');
                auth('web')->login($user);
                $patientId = $user->id;
            }
        }

        $slotStart = \Carbon\Carbon::parse($request->date . ' ' . $request->time, 'America/La_Paz');
        $slotEnd   = (clone $slotStart)->addMinutes(50); // Sesión terapéutica estándar de 50 min

        if ($slotStart->isPast()) {
            return back()->with('error', 'Ese horario ya pasó. Por favor elige una hora futura.');
        }

        // Evitar doble reserva: el profesional no puede tener dos citas que se crucen,
        // sea presencial o virtual (bloqueo atómico para evitar dos reservas simultáneas)
        $result = \Illuminate\Support\Facades\Cache::lock('booking-prof-' . $professional->id, 10)
            ->block(5, function () use ($professional, $patientId, $slotStart, $slotEnd) {
                if (Appointment::where('professional_id', $professional->id)->overlapping($slotStart, $slotEnd)->exists()) {
                    return 'Ese horario ya está ocupado por otra cita (presencial o virtual). Por favor selecciona otra hora disponible.';
                }
                if (Appointment::where('patient_id', $patientId)->overlapping($slotStart, $slotEnd)->exists()) {
                    return 'Ya tienes otra cita agendada a esa misma hora. Elige otro horario para no cruzar tus sesiones.';
                }
                return null;
            });

        if ($result !== null) {
            return back()->with('error', $result);
        }

        // Incluir especialidad y tarifa acordada en el motivo si fue elegida
        $notesPrefix = '';
        if ($request->filled('specialty_name')) {
            $priceText = $request->filled('agreed_price') ? ' (Tarifa: Bs ' . $request->agreed_price . ')' : '';
            $notesPrefix = '[' . $request->specialty_name . $priceText . '] ';
        }
        $finalNotes = trim($notesPrefix . ($request->notes_patient ?? ''));

        // Generar enlace seguro de videollamada Jitsi (sin grabaciones)
        $roomCode = 'MenteSana-' . Str::upper(Str::random(10));
        $roomLink = 'https://meet.jit.si/' . $roomCode;

        $appointment = Appointment::create([
            'patient_id'      => $patientId,
            'professional_id' => $professional->id,
            'slot_start'      => $slotStart,
            'slot_end'        => $slotEnd,
            'modality'        => $request->modality,
            'status'          => 'confirmed', // Confirmado para el MVP
            'room_link'       => $request->modality === 'virtual' ? $roomLink : null,
            'anonymous_alias' => $request->is_anonymous ? $request->alias_name : null,
            'notes_patient'   => $finalNotes ?: null,
            'city_id'         => $professional->city_id,
        ]);

        $patientDisplay = $appointment->anonymous_alias
            ? $appointment->anonymous_alias . ' (Modo Anónimo)'
            : (User::find($patientId)?->name ?? 'Paciente');
        $modLabel = $request->modality === 'virtual' ? 'Videollamada' : 'Presencial';

        // Notificación en tiempo real al Profesional
        \App\Models\UserNotification::notifyUser(
            $professional->user_id,
            'professional',
            '📅 ¡Nueva cita agendada en vivo!',
            "{$patientDisplay} reservó una consulta ({$modLabel}) para el " . $slotStart->format('d/m/Y \a \l\a\s H:i') . '. Ese bloque ya quedó ocupado.',
            route('profesional.panel'),
            'new_appointment'
        );

        // Notificación de recordatorio en tiempo real al Paciente
        \App\Models\UserNotification::notifyUser(
            $patientId,
            'patient',
            "⏰ Recordatorio de cita con {$professional->full_name}",
            "Tu sesión ({$modLabel}) quedó agendada para el " . $slotStart->format('d/m/Y \a \l\a\s H:i') . '.',
            route('dashboard'),
            'reminder'
        );

        // Notificación en tiempo real al Administrador
        \App\Models\AdminNotification::create([
            'type'            => 'new_appointment',
            'title'           => "📅 Nueva reserva ({$modLabel}): {$professional->full_name}",
            'message'         => "{$patientDisplay} agendó sesión para el " . $slotStart->format('d/m/Y H:i') . '.',
            'professional_id' => $professional->id,
            'action_tab'      => 'citas',
        ]);

        return redirect()->route('citas.confirmada', $appointment->id)
                         ->with('success', '¡Cita confirmada con éxito!');
    }

    public function confirmed($id)
    {
        $appointment = Appointment::with(['professional', 'patient'])->findOrFail($id);
        return view('appointments.confirmed', compact('appointment'));
    }
}
