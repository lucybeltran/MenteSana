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
