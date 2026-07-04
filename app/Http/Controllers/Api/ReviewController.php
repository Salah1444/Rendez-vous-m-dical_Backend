<?php
// ══════════════════════════════════════════════════════════
// ReviewController.php
// ══════════════════════════════════════════════════════════
 
namespace App\Http\Controllers\Api;
 
use App\Http\Controllers\Controller;
use App\Models\Review;
use App\Models\Appointment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
 
class ReviewController extends Controller
{
    // ── POST /api/reviews ──────────────────────────────────
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'appointment_id' => 'required|exists:appointments,id',
            'rating'         => 'required|integer|min:1|max:5',
            'comment'        => 'nullable|string|max:1000',
        ]);
 
        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }
 
        $appointment = Appointment::findOrFail($request->appointment_id);
 
        // Only the patient of this appointment
        if ($appointment->patient->user_id !== $request->user()->id) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }
 
        // Appointment must be completed
        if ($appointment->status !== 'completed') {
            return response()->json(['message' => 'Can only review completed appointments'], 422);
        }
 
        // Prevent double review
        if ($appointment->review) {
            return response()->json(['message' => 'Review already submitted'], 409);
        }
 
        $review = Review::create([
            'appointment_id' => $request->appointment_id,
            'patient_id'     => $appointment->patient_id,
            'doctor_id'      => $appointment->doctor_id,
            'rating'         => $request->rating,
            'comment'        => $request->comment,
            'is_published'   => false, // needs moderation
        ]);
 
        return response()->json(['message' => 'Review submitted, pending moderation', 'review' => $review], 201);
    }
 
    // ── GET /api/doctors/{id}/reviews ─────────────────────
    public function doctorReviews($doctorId)
    {
        $reviews = Review::with('patient.user')
            ->where('doctor_id', $doctorId)
            ->where('is_published', true)
            ->orderByDesc('created_at')
            ->paginate(10);
 
        return response()->json($reviews);
    }
}
 