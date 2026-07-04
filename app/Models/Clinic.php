<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
// ══════════════════════════════════════════════════════════
// app/Models/Clinic.php
// ══════════════════════════════════════════════════════════
class Clinic extends Model
{
    use HasFactory;
 
    protected $fillable = [
        'name', 'address', 'city', 'region',
        'latitude', 'longitude', 'phone', 'email', 'is_active',
    ];
 
    protected $casts = [
        'latitude'  => 'float',
        'longitude' => 'float',
        'is_active' => 'boolean',
    ];
 
    public function doctors()
    {
        return $this->hasMany(Doctor::class);
    }
}