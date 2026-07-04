<?php
// ══════════════════════════════════════════════════════════
// app/Models/Patient.php
// ══════════════════════════════════════════════════════════
namespace App\Models;
 
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
 

class Patient extends Model
{
    use HasFactory;
 
    protected $fillable = [
        'user_id', 'date_of_birth', 'gender', 'blood_type',
        'allergies', 'chronic_conditions', 'insurance_number',
        'insurance_provider', 'cin',
    ];
 
    protected $casts = [
        'date_of_birth' => 'date',
    ];
 
    // ── Relations ──────────────────────────────────────────
    public function user()
    {
        return $this->belongsTo(User::class);
    }
 
    public function appointments()
    {
        return $this->hasMany(Appointment::class);
    }
 
    public function medicalRecords()
    {
        return $this->hasMany(MedicalRecord::class);
    }
 
    public function reviews()
    {
        return $this->hasMany(Review::class);
    }
 
    // ── Helpers ────────────────────────────────────────────
    public function getAgeAttribute(): ?int
    {
        return $this->date_of_birth?->age;
    }
}
 
 