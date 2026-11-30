<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProfessionalBlockedDate extends Model
{
    protected $fillable = [
        'professional_id',
        'blocked_date',
        'reason',
    ];

    protected $casts = [
        'blocked_date' => 'date',
    ];

    public function professional()
    {
        return $this->belongsTo(Professional::class);
    }
}
