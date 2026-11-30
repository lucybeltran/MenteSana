<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Specialty extends Model
{
    use HasFactory;

    protected $fillable = ['category_id', 'name', 'slug', 'icon', 'is_active'];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function professionals()
    {
        return $this->belongsToMany(Professional::class, 'professional_specialties');
    }
}
