<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Models\Doctor;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class AppointmentController extends Controller
{
    // ── POST /api/appointments ─────────────────────────────
    // Patient books a new appointment
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'doctor_id'    => 'required|exists:doctors,id',
            'scheduled_at' => 'required|date|after:now',
            'mode'         => 'required|in:in_person,online',
            'notes'        => 'nullable|string|max:500',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $patient = $request->user()->patient;

        // Check slot is not already taken
        $conflict = Appointment::where('doctor_id', $request->doctor_id)
            ->where('scheduled_at', $request->scheduled_at)
            ->whereNotIn('status', ['cancelled_by_patient', 'cancelled_by_doctor'])
            ->exists();

        if ($conflict) {
            return response()->json(['message' => 'This slot is already booked'], 409);
        }

        $appointment = Appointment::create([
            'patient_id'   => $patient->id,
            'doctor_id'    => $request->doctor_id,
            'scheduled_at' => $request->scheduled_at,
            'mode'         => $request->mode,
            'notes'        => $request->notes,
            'status'       => 'pending',
        ]);

        return response()->json([
            'message'     => 'Appointment booked successfully',
            'appointment' => $appointment->load('doctor.user', 'patient.user'),
        ], 201);
    }

    // ── GET /api/appointments/{id} ─────────────────────────
    public function show(Request $request, $id)
    {
        $appointment = Appointment::with([
            'doctor.user', 'doctor.specialties', 'doctor.clinic',
            'patient.user', 'triage', 'review', 'payment'
        ])->findOrFail($id);

        // Only patient or doctor of this appointment can see it
        $user = $request->user();
        $isOwner = ($user->isPatient() && $appointment->patient->user_id === $user->id)
                || ($user->isDoctor() && $appointment->doctor->user_id === $user->id)
                || $user->isAdmin();

        if (!$isOwner) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        return response()->json(['appointment' => $appointment]);
    }

    // ── GET /api/appointments (patient sees their own) ─────
    public function index(Request $request)
    {
        $user = $request->user();

        if ($user->isPatient()) {
            $appointments = Appointment::with(['doctor.user', 'doctor.specialties', 'triage'])
                ->where('patient_id', $user->patient->id)
                ->orderByDesc('scheduled_at')
                ->paginate(10);
        } elseif ($user->isDoctor()) {
            $appointments = Appointment::with(['patient.user', 'triage'])
                ->where('doctor_id', $user->doctor->id)
                ->orderBy('scheduled_at')
                ->paginate(10);
        } else {
            $appointments = Appointment::with(['doctor.user', 'patient.user'])
                ->orderByDesc('scheduled_at')
                ->paginate(20);
        }

        return response()->json($appointments);
    }

    // ── PATCH /api/appointments/{id}/cancel ────────────────
    public function cancel(Request $request, $id)
    {
        $appointment = Appointment::findOrFail($id);
        $user        = $request->user();

        // Check ownership
        $isPatient = $user->isPatient() && $appointment->patient->user_id === $user->id;
        $isDoctor  = $user->isDoctor()  && $appointment->doctor->user_id  === $user->id;

        if (!$isPatient && !$isDoctor && !$user->isAdmin()) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        if (!$appointment->isCancellable()) {
            return response()->json(['message' => 'Appointment cannot be cancelled'], 422);
        }

        $status = $isPatient ? 'cancelled_by_patient' : 'cancelled_by_doctor';

        $appointment->update([
            'status'              => $status,
            'cancellation_reason' => $request->reason,
        ]);

        return response()->json(['message' => 'Appointment cancelled', 'appointment' => $appointment]);
    }

    // ── PATCH /api/appointments/{id}/confirm ───────────────
    // Doctor confirms the appointment
    public function confirm(Request $request, $id)
    {
        $appointment = Appointment::findOrFail($id);

        if ($appointment->doctor->user_id !== $request->user()->id) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $appointment->update(['status' => 'confirmed']);

        return response()->json(['message' => 'Appointment confirmed', 'appointment' => $appointment]);
    }

    // ── PATCH /api/appointments/{id}/complete ──────────────
    // Doctor marks appointment as completed
    public function complete(Request $request, $id)
    {
        $appointment = Appointment::findOrFail($id);

        if ($appointment->doctor->user_id !== $request->user()->id) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $appointment->update(['status' => 'completed']);

        return response()->json(['message' => 'Appointment completed', 'appointment' => $appointment]);
    }
}