<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
// ══════════════════════════════════════════════════════════
// app/Models/Payment.php
// ══════════════════════════════════════════════════════════
class Payment extends Model
{
    protected $fillable = [
        'appointment_id', 'amount', 'status', 'provider', 'transaction_id',
    ];
 
    protected $casts = ['amount' => 'float'];
 
    public function appointment() { return $this->belongsTo(Appointment::class); }
 
    public function isPaid(): bool { return $this->status === 'paid'; }
}