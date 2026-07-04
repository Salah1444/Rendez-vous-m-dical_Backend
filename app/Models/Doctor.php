<?php
namespace App\Models;
 
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
 
// ══════════════════════════════════════════════════════════
// app/Models/Doctor.php
// ══════════════════════════════════════════════════════════
class Doctor extends Model
{
    use HasFactory;
 
    protected $fillable = [
        'user_id', 'clinic_id', 'license_number', 'bio',
        'consultation_fee', 'consultation_mode', 'rating_avg',
        'rating_count', 'languages', 'profile_photo',
        'is_verified', 'is_active',
    ];
 
    protected $casts = [
        'languages'   => 'array',
        'is_verified' => 'boolean',
        'is_active'   => 'boolean',
        'rating_avg'  => 'float',
    ];
 
    // ── Relations ──────────────────────────────────────────
    public function user()
    {
        return $this->belongsTo(User::class);
    }
 
    public function clinic()
    {
        return $this->belongsTo(Clinic::class);
    }
 
    public function specialties()
    {
        return $this->belongsToMany(Specialty::class, 'doctor_specialties');
    }
 
    public function availabilities()
    {
        return $this->hasMany(Availability::class);
    }
 
    public function appointments()
    {
        return $this->hasMany(Appointment::class);
    }
 
    public function reviews()
    {
        return $this->hasMany(Review::class);
    }
 
    // ── Helpers ────────────────────────────────────────────
    public function updateRating(): void
    {
        $avg = $this->reviews()->where('is_published', true)->avg('rating');
        $count = $this->reviews()->where('is_published', true)->count();
        $this->update(['rating_avg' => round($avg, 2), 'rating_count' => $count]);
    }
}