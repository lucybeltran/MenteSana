<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Professional extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'slug',
        'full_name',
        'avatar',
        'bio',
        'approach',
        'years_experience',
        'license_number',
        'university',
        'price_from',
        'price_to',
        'currency',
        'modality',
        'city_id',
        'zone',
        'gender',
        'languages',
        'verification_status',
        'national_id_verified',
        'diploma_verified',
        'registry_verified',
        'verified_at',
        'rejection_reason',
        'is_featured',
        'featured_request_status',
        'featured_requested_at',
        'featured_payment_ref',
        'featured_request_note',
        'featured_plan',
        'monthly_subscription_fee',
        'featured_until',
        'subscription_renews_at',
        'completed_appointments_count',
        'avg_rating',
        'review_count',
        'is_active',
    ];

    protected $casts = [
        'languages' => 'array',
        'is_featured' => 'boolean',
        'is_active' => 'boolean',
        'national_id_verified' => 'boolean',
        'diploma_verified' => 'boolean',
        'registry_verified' => 'boolean',
        'verified_at' => 'datetime',
        'featured_until' => 'datetime',
        'featured_requested_at' => 'datetime',
        'subscription_renews_at' => 'datetime',
        'price_from' => 'integer',
        'price_to' => 'integer',
        'completed_appointments_count' => 'integer',
        'monthly_subscription_fee' => 'float',
        'avg_rating' => 'float',
    ];

    /**
     * Comprueba si el profesional cumple los méritos para optar al Check Dorado PRO
     */
    public function getAvatarUrlAttribute(): ?string
    {
        if (!$this->avatar) {
            return null;
        }
        if (str_starts_with($this->avatar, 'http://') || str_starts_with($this->avatar, 'https://')) {
            return $this->avatar;
        }
        if (str_starts_with($this->avatar, 'uploads/') || str_starts_with($this->avatar, 'images/')) {
            return asset($this->avatar);
        }
        return \Illuminate\Support\Facades\Storage::url($this->avatar);
    }

    public function qualifiesForFeatured(): bool
    {
        return $this->verification_status === 'approved'
            && $this->completed_appointments_count >= 5
            && $this->avg_rating >= 4.7;
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function city()
    {
        return $this->belongsTo(City::class);
    }

    public function specialties()
    {
        return $this->belongsToMany(Specialty::class, 'professional_specialties')
                    ->withPivot('custom_price', 'session_duration');
    }

    public function availabilitySlots()
    {
        return $this->hasMany(AvailabilitySlot::class);
    }

    public function appointments()
    {
        return $this->hasMany(Appointment::class);
    }

    public function reviews()
    {
        return $this->hasMany(Review::class)->where('is_visible', true);
    }

    public function schedules()
    {
        return $this->hasMany(ProfessionalSchedule::class)->orderBy('day_of_week');
    }

    public function blockedDates()
    {
        return $this->hasMany(ProfessionalBlockedDate::class)->orderBy('blocked_date');
    }

    public function dayAvailabilities()
    {
        return $this->hasMany(ProfessionalDayAvailability::class)->orderBy('date');
    }

    /**
     * Genera el calendario real de los próximos 5 días con fechas exactas,
     * horas habilitadas por el profesional y horas ya ocupadas por pacientes.
     */
    public function getUpcomingFiveDaysCalendar(int $daysCount = 5): array
    {
        $standardHours = ProfessionalDayAvailability::STANDARD_HOURS;
        $defaultHours  = ['09:00', '10:00', '11:00', '14:00', '15:00', '16:00', '17:00'];

        $startDate = now('America/La_Paz')->startOfDay()->addDay();
        $endDate   = (clone $startDate)->addDays($daysCount - 1)->endOfDay();

        $overrides = $this->dayAvailabilities()
            ->whereBetween('date', [$startDate->toDateString(), $endDate->toDateString()])
            ->get()
            ->keyBy(fn($d) => $d->date->format('Y-m-d'));

        $blockedMap = $this->blockedDates()
            ->whereBetween('blocked_date', [$startDate->toDateString(), $endDate->toDateString()])
            ->get()
            ->keyBy(fn($b) => $b->blocked_date->format('Y-m-d'));

        $schedulesByDow = $this->schedules()->get()->keyBy('day_of_week');

        $appointments = $this->appointments()
            ->with('patient')
            ->whereIn('status', ['pending', 'confirmed'])
            ->whereBetween('slot_start', [$startDate, $endDate])
            ->get();

        $occupiedByDate = [];
        foreach ($appointments as $appt) {
            $dKey = $appt->slot_start->format('Y-m-d');
            $info = [
                'patient_name' => $appt->anonymous_alias
                    ? $appt->anonymous_alias . ' (Anónimo)'
                    : ($appt->patient->name ?? 'Paciente reservado'),
                'modality'     => $appt->modality,
                'status'       => $appt->status,
            ];
            // Bloquear la hora de inicio y cualquier otra hora estándar que se cruce con la cita
            // (sin importar si es presencial o virtual)
            $occupiedByDate[$dKey][$appt->slot_start->format('H:i')] = $info;
            $apptStart = $appt->slot_start->format('H:i');
            $apptEnd   = ($appt->slot_end ?? $appt->slot_start->copy()->addMinutes(50))->format('H:i');
            foreach ($standardHours as $h) {
                $hEnd = \Carbon\Carbon::createFromFormat('H:i', $h)->addMinutes(50)->format('H:i');
                if ($h < $apptEnd && $hEnd > $apptStart && !isset($occupiedByDate[$dKey][$h])) {
                    $occupiedByDate[$dKey][$h] = $info;
                }
            }
        }

        $calendar = [];
        for ($i = 0; $i < $daysCount; $i++) {
            $dayObj  = (clone $startDate)->addDays($i);
            $dateStr = $dayObj->format('Y-m-d');
            $dow     = (int) $dayObj->dayOfWeek;

            $override = $overrides->get($dateStr);
            $blocked  = $blockedMap->get($dateStr);
            $sched    = $schedulesByDow->get($dow);

            if ($blocked) {
                $isAvailable  = false;
                $enabledHours = [];
                $note         = $blocked->reason ?: 'Día bloqueado';
            } elseif ($override) {
                $isAvailable  = (bool) $override->is_available;
                $enabledHours = $isAvailable ? array_values($override->available_hours ?? []) : [];
                $note         = $override->note;
            } elseif ($sched) {
                $isAvailable = (bool) $sched->is_active;
                if ($isAvailable) {
                    $st = substr($sched->start_time, 0, 5);
                    $en = substr($sched->end_time, 0, 5);
                    $enabledHours = array_values(array_filter($standardHours, fn($h) => $h >= $st && $h < $en));
                } else {
                    $enabledHours = [];
                }
                $note = null;
            } else {
                $isAvailable  = ($dow >= 1 && $dow <= 5);
                $enabledHours = $isAvailable ? $defaultHours : [];
                $note         = !$isAvailable ? 'Fin de semana' : null;
            }

            $dayOccupied = $occupiedByDate[$dateStr] ?? [];

            // Asegurar que las horas ya ocupadas por citas aparezcan visibles en la grilla del día
            $allRelevantHours = array_values(array_unique(array_merge($enabledHours, array_keys($dayOccupied))));
            sort($allRelevantHours);

            $freeHours = array_values(array_filter($enabledHours, fn($h) => !isset($dayOccupied[$h])));
            $freeCount = $isAvailable ? count($freeHours) : 0;

            $calendar[] = [
                'date'            => $dateStr,
                'day_name'        => ucfirst($dayObj->translatedFormat('l')),
                'short_day'       => ucfirst($dayObj->translatedFormat('D')),
                'date_short'      => $dayObj->translatedFormat('d M'),
                'date_full'       => ucfirst($dayObj->translatedFormat('l d \\d\\e F, Y')),
                'is_tomorrow'     => $i === 0,
                'is_available'    => $isAvailable,
                'note'            => $note,
                'enabled_hours'   => $enabledHours,
                'occupied_map'    => $dayOccupied,
                'free_hours'      => $freeHours,
                'free_count'      => $freeCount,
                'occupied_count'  => count($dayOccupied),
                'is_fully_booked' => $isAvailable && count($allRelevantHours) > 0 && $freeCount === 0,
                'standard_hours'  => $standardHours,
            ];
        }

        return $calendar;
    }

    public function documents()
    {
        return $this->hasMany(ProfessionalDocument::class);
    }
}
