<?php
// app/Models/User.php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable, SoftDeletes;

    protected $fillable = [
        'name', 'email', 'phone', 'password', 'role',
        'is_verified', 'email_verification_token', 'phone_verification_code',
    ];

    protected $hidden = ['password', 'remember_token', 'email_verification_token', 'phone_verification_code'];

    protected $casts = [
        'email_verified_at'  => 'datetime',
        'phone_verified_at'  => 'datetime',
        'is_verified'        => 'boolean',
    ];

    // ── Relations ──────────────────────────────────────────
    public function patient()
    {
        return $this->hasOne(Patient::class);
    }

    public function doctor()
    {
        return $this->hasOne(Doctor::class);
    }

    // ── Helpers ────────────────────────────────────────────
    public function isDoctor(): bool  { return $this->role === 'doctor'; }
    public function isPatient(): bool { return $this->role === 'patient'; }
    public function isAdmin(): bool   { return $this->role === 'admin'; }
}