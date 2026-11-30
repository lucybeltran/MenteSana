<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProfessionalDayAvailability extends Model
{
    public const STANDARD_HOURS = [
        '09:00',
        '10:00',
        '11:00',
        '12:00',
        '14:00',
        '15:00',
        '16:00',
        '17:00',
        '18:00',
    ];

    protected $fillable = [
        'professional_id',
        'date',
        'is_available',
        'available_hours',
        'note',
    ];

    protected $casts = [
        'date'            => 'date',
        'is_available'    => 'boolean',
        'available_hours' => 'array',
    ];

    public function professional()
    {
        return $this->belongsTo(Professional::class);
    }
}
