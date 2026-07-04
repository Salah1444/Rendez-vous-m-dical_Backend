<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Model;
 
// ══════════════════════════════════════════════════════════
// app/Models/Appointment.php
// ══════════════════════════════════════════════════════════
class Appointment extends Model
{
    protected $fillable = [
        'patient_id', 'doctor_id', 'scheduled_at', 'status',
        'mode', 'video_link', 'notes', 'cancellation_reason',
    ];
 
    protected $casts = [
        'scheduled_at' => 'datetime',
    ];
 
    // ── Relations ──────────────────────────────────────────
    public function patient()   { return $this->belongsTo(Patient::class); }
    public function doctor()    { return $this->belongsTo(Doctor::class); }
    public function triage()    { return $this->hasOne(Triage::class); }
    public function review()    { return $this->hasOne(Review::class); }
    public function payment()   { return $this->hasOne(Payment::class); }
    public function medicalRecord() { return $this->hasOne(MedicalRecord::class); }
 
    // ── Scopes ─────────────────────────────────────────────
    public function scopeUpcoming($query)
    {
        return $query->where('scheduled_at', '>=', now())
                     ->whereIn('status', ['pending', 'confirmed']);
    }
 
    public function scopePast($query)
    {
        return $query->where('scheduled_at', '<', now());
    }
 
    // ── Helpers ────────────────────────────────────────────
    public function isCancellable(): bool
    {
        return in_array($this->status, ['pending', 'confirmed'])
            && $this->scheduled_at->gt(now()->addHours(2));
    }
}
 