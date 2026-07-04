<?php
// ══════════════════════════════════════════════════════════
// app/Models/Availability.php
// ══════════════════════════════════════════════════════════
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;
 
class Availability extends Model
{
    protected $fillable = [
        'doctor_id', 'day_of_week', 'start_time', 'end_time',
        'slot_duration_min', 'is_active',
    ];
 
    protected $casts = ['is_active' => 'boolean'];
 
    public function doctor()
    {
        return $this->belongsTo(Doctor::class);
    }
 
    /**
     * Generate all time slots for a given date based on this availability.
     * Returns array of ['time' => '09:00', 'available' => true/false]
     */
    public function generateSlots(string $date): array
    {
        $slots = [];
        $start = Carbon::parse($date . ' ' . $this->start_time);
        $end   = Carbon::parse($date . ' ' . $this->end_time);
 
        // Get already booked appointments for this doctor/date
        $booked = Appointment::where('doctor_id', $this->doctor_id)
            ->whereDate('scheduled_at', $date)
            ->whereNotIn('status', ['cancelled_by_patient', 'cancelled_by_doctor'])
            ->pluck('scheduled_at')
            ->map(fn($dt) => Carbon::parse($dt)->format('H:i'))
            ->toArray();
 
        while ($start->lt($end)) {
            $time = $start->format('H:i');
            $slots[] = [
                'time'      => $time,
                'available' => !in_array($time, $booked),
            ];
            $start->addMinutes($this->slot_duration_min);
        }
 
        return $slots;
    }
}
 