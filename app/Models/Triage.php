<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
// ══════════════════════════════════════════════════════════
// app/Models/Triage.php
// ══════════════════════════════════════════════════════════
class Triage extends Model
{
    protected $fillable = [
        'appointment_id', 'symptom_answers', 'risk_score',
        'urgency_level', 'recommendation', 'doctor_reviewed',
    ];
 
    protected $casts = [
        'symptom_answers' => 'array',
        'risk_score'      => 'integer',
        'doctor_reviewed' => 'boolean',
    ];
 
    public function appointment() { return $this->belongsTo(Appointment::class); }
 
    public function getUrgencyColorAttribute(): string
    {
        return match($this->urgency_level) {
            'low'       => 'green',
            'medium'    => 'yellow',
            'high'      => 'orange',
            'emergency' => 'red',
            default     => 'gray',
        };
    }
}