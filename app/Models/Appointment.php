<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Appointment extends Model
{
    use HasFactory;

    protected $fillable = [
        'patient_id',
        'professional_id',
        'slot_start',
        'slot_end',
        'modality',
        'status',
        'room_link',
        'session_started_at',
        'virtual_minutes',
        'professional_confirmed_attendance',
        'patient_confirmed_attendance',
        'anonymous_alias',
        'notes_patient',
        'cancel_reason',
        'city_id',
        'reminder_sent',
        'reminder_at',
        'patient_deleted',
        'professional_deleted',
    ];

    protected $casts = [
        'slot_start'                        => 'datetime',
        'slot_end'                          => 'datetime',
        'session_started_at'                => 'datetime',
        'virtual_minutes'                   => 'integer',
        'professional_confirmed_attendance' => 'boolean',
        'patient_confirmed_attendance'      => 'boolean',
        'reminder_sent'                     => 'boolean',
        'reminder_at'                       => 'datetime',
        'patient_deleted'                   => 'boolean',
        'professional_deleted'              => 'boolean',
    ];

    /** Estados que mantienen ocupado un bloque horario (sin importar si es presencial o virtual). */
    public const ACTIVE_STATUSES = ['pending', 'confirmed'];

    /**
     * Citas activas que se cruzan con el rango [start, end) para un profesional,
     * sin distinguir modalidad: un especialista no puede atender dos citas a la vez.
     */
    public function scopeOverlapping($query, $start, $end)
    {
        return $query->whereIn('status', self::ACTIVE_STATUSES)
            ->where('slot_start', '<', $end)
            ->where('slot_end', '>', $start);
    }

    /**
     * Limpia datos antiguos: normaliza segundos a :00 y cancela citas que se cruzan
     * (mismo profesional o mismo paciente a la misma hora), conservando la más antigua.
     * Devuelve la cantidad de citas canceladas.
     */
    public static function resolveOverlaps(): int
    {
        $cancelled = 0;
        $legacyIds = [];

        $active = static::whereIn('status', self::ACTIVE_STATUSES)->orderBy('id')->get();
        foreach ($active as $ap) {
            if ((int) $ap->slot_start->format('s') !== 0 || (int) $ap->slot_end->format('s') !== 0) {
                $legacyIds[] = $ap->id;
                $ap->slot_start = $ap->slot_start->copy()->setSecond(0);
                $ap->slot_end   = $ap->slot_end->copy()->setSecond(0);
                $ap->saveQuietly();
            }
        }

        // Prioridad: citas actuales de demostración primero, citas antiguas (con segundos) al final
        $ordered = static::whereIn('status', self::ACTIVE_STATUSES)->orderBy('id')->get()
            ->sortBy(fn ($ap) => [in_array($ap->id, $legacyIds, true) ? 1 : 0, $ap->id]);

        $kept = [];
        foreach ($ordered as $ap) {
            $clash = false;
            foreach ($kept as $k) {
                $sameOwner = $k->professional_id === $ap->professional_id || $k->patient_id === $ap->patient_id;
                if ($sameOwner && $k->slot_start < $ap->slot_end && $k->slot_end > $ap->slot_start) {
                    $clash = true;
                    break;
                }
            }
            if ($clash) {
                $ap->status = 'cancelled';
                $ap->cancel_reason = 'Cancelada automáticamente: el horario ya estaba ocupado por otra cita.';
                $ap->saveQuietly();
                $cancelled++;
            } else {
                $kept[] = $ap;
            }
        }

        return $cancelled;
    }

    public function patient()
    {
        return $this->belongsTo(User::class, 'patient_id');
    }

    public function professional()
    {
        return $this->belongsTo(Professional::class);
    }

    public function city()
    {
        return $this->belongsTo(City::class);
    }

    public function review()
    {
        return $this->hasOne(Review::class);
    }
}
