<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProfessionalDocument extends Model
{
    use HasFactory;

    protected $fillable = [
        'professional_id',
        'doc_type',
        'file_path',
        'reviewed_at',
        'reviewer_id',
    ];

    protected $casts = [
        'reviewed_at' => 'datetime',
    ];

    public function professional()
    {
        return $this->belongsTo(Professional::class);
    }
}
