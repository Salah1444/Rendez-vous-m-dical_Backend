<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
// ══════════════════════════════════════════════════════════
// app/Models/Review.php
// ══════════════════════════════════════════════════════════
class Review extends Model
{
    protected $fillable = [
        'appointment_id', 'patient_id', 'doctor_id',
        'rating', 'comment', 'is_moderated', 'is_published',
    ];
 
    protected $casts = [
        'rating'       => 'integer',
        'is_moderated' => 'boolean',
        'is_published' => 'boolean',
    ];
 
    public function appointment() { return $this->belongsTo(Appointment::class); }
    public function patient()     { return $this->belongsTo(Patient::class); }
    public function doctor()      { return $this->belongsTo(Doctor::class); }
 
    // Auto update doctor rating after save
    protected static function booted(): void
    {
        static::saved(function (Review $review) {
            $review->doctor->updateRating();
        });
    }
}
 