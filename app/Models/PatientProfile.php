<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PatientProfile extends Model
{
    use HasFactory;

    protected $table = 'profiles_patient';

    protected $fillable = [
        'user_id',
        'display_name',
        'avatar_path',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
