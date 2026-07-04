<?php
 
namespace App\Http\Controllers\Api;
 
use App\Http\Controllers\Controller;
use App\Models\Triage;
use App\Models\Appointment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
 
class TriageController extends Controller
{
    // ── POST /api/triages ──────────────────────────────────
    // Patient submits triage questionnaire for their appointment
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'appointment_id'  => 'required|exists:appointments,id',
            'symptom_answers' => 'required|array',
        ]);
 
        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }
 
        $appointment = Appointment::findOrFail($request->appointment_id);
 
        // Only the patient of this appointment can submit triage
        if ($appointment->patient->user_id !== $request->user()->id) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }
 
        // Prevent double triage
        if ($appointment->triage) {
            return response()->json(['message' => 'Triage already submitted'], 409);
        }
 
        // Calculate score based on answers
        $score  = $this->calculateScore($request->symptom_answers);
        $level  = $this->getUrgencyLevel($score);
        $reco   = $this->getRecommendation($level);
 
        $triage = Triage::create([
            'appointment_id'  => $request->appointment_id,
            'symptom_answers' => $request->symptom_answers,
            'risk_score'      => $score,
            'urgency_level'   => $level,
            'recommendation'  => $reco,
        ]);
 
        return response()->json([
            'message'       => 'Triage submitted',
            'triage'        => $triage,
        ], 201);
    }
 
    // ── GET /api/triages/{appointment_id} ──────────────────
    // Doctor views triage result before consultation
    public function show(Request $request, $appointmentId)
    {
        $appointment = Appointment::with('triage')->findOrFail($appointmentId);
 
        $user = $request->user();
        $isOwner = ($user->isDoctor() && $appointment->doctor->user_id === $user->id)
                || ($user->isPatient() && $appointment->patient->user_id === $user->id)
                || $user->isAdmin();
 
        if (!$isOwner) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }
 
        return response()->json(['triage' => $appointment->triage]);
    }
 
    // ── PRIVATE: Score calculation ─────────────────────────
    private function calculateScore(array $answers): int
    {
        $score = 0;
        $weights = [
            'chest_pain'         => 30,
            'difficulty_breathing'=> 25,
            'high_fever'         => 20,
            'severe_headache'    => 15,
            'vomiting'           => 10,
            'dizziness'          => 10,
            'fatigue'            => 5,
            'mild_pain'          => 5,
        ];
 
        foreach ($answers as $symptom => $value) {
            if ($value === true || $value === 'yes' || $value === 1) {
                $score += $weights[$symptom] ?? 5;
            }
        }
 
        return min($score, 100); // max 100
    }
 
    private function getUrgencyLevel(int $score): string
    {
        return match(true) {
            $score >= 81 => 'emergency',
            $score >= 61 => 'high',
            $score >= 31 => 'medium',
            default      => 'low',
        };
    }
 
    private function getRecommendation(string $level): string
    {
        return match($level) {
            'emergency' => 'Go to the emergency room immediately.',
            'high'      => 'Consult a doctor urgently today.',
            'medium'    => 'Book an appointment within 48 hours.',
            'low'       => 'A teleconsultation or standard appointment is sufficient.',
        };
    }
}