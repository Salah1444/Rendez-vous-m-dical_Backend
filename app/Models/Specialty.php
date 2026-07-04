<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
// ══════════════════════════════════════════════════════════
// app/Models/Specialty.php
// ══════════════════════════════════════════════════════════
class Specialty extends Model
{
    use HasFactory;
 
    protected $fillable = ['name', 'name_ar', 'name_fr', 'slug', 'icon'];
 
    public function doctors()
    {
        return $this->belongsToMany(Doctor::class, 'doctor_specialties');
    }
}