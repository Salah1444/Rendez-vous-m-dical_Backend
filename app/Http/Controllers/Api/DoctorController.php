<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Doctor;
use App\Models\Availability;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class DoctorController extends Controller
{
    // ── GET /api/doctors ───────────────────────────────────
    // Search doctors with filters
    public function index(Request $request)
    {
        $query = Doctor::with(['user', 'specialties', 'clinic'])
            ->where('is_active', true)
            ->where('is_verified', true);

        // Filter by specialty
        if ($request->specialty_id) {
            $query->whereHas('specialties', fn($q) =>
                $q->where('specialties.id', $request->specialty_id)
            );
        }

        // Filter by city
        if ($request->city) {
            $query->whereHas('clinic', fn($q) =>
                $q->where('city', 'like', '%' . $request->city . '%')
            );
        }

        // Filter by consultation mode
        if ($request->mode) {
            $query->where(fn($q) =>
                $q->where('consultation_mode', $request->mode)
                  ->orWhere('consultation_mode', 'both')
            );
        }

        // Filter by language
        if ($request->language) {
            $query->whereJsonContains('languages', $request->language);
        }

        // Sort
        $sortBy = $request->sort_by ?? 'rating_avg';
        $query->orderBy($sortBy, 'desc');

        return response()->json($query->paginate(12));
    }

    // ── GET /api/doctors/{id} ──────────────────────────────
    public function show($id)
    {
        $doctor = Doctor::with(['user', 'specialties', 'clinic', 'reviews' => fn($q) =>
            $q->where('is_published', true)->with('patient.user')->latest()->take(10)
        ])->findOrFail($id);

        return response()->json(['doctor' => $doctor]);
    }

    // ── GET /api/doctors/{id}/slots?date=2025-05-20 ────────
    public function slots(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'date' => 'required|date|after_or_equal:today',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $doctor   = Doctor::findOrFail($id);
        $date     = $request->date;
        $dayName  = strtolower(Carbon::parse($date)->format('l')); // monday, tuesday...

        $availability = Availability::where('doctor_id', $id)
            ->where('day_of_week', $dayName)
            ->where('is_active', true)
            ->first();

        if (!$availability) {
            return response()->json(['slots' => [], 'message' => 'Doctor not available this day']);
        }

        $slots = $availability->generateSlots($date);

        return response()->json([
            'date'   => $date,
            'doctor' => $doctor->user->name,
            'slots'  => $slots,
        ]);
    }

    // ── PUT /api/doctors/profile ───────────────────────────
    // Doctor updates their own profile
    public function updateProfile(Request $request)
    {
        $doctor = $request->user()->doctor;

        $validator = Validator::make($request->all(), [
            'bio'               => 'nullable|string',
            'consultation_fee'  => 'nullable|numeric|min:0',
            'consultation_mode' => 'nullable|in:in_person,online,both',
            'languages'         => 'nullable|array',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $doctor->update($request->only([
            'bio', 'consultation_fee', 'consultation_mode', 'languages'
        ]));

        // Update name on user
        if ($request->name) {
            $request->user()->update(['name' => $request->name]);
        }

        return response()->json(['message' => 'Profile updated', 'doctor' => $doctor->fresh('user', 'specialties')]);
    }

    // ── POST /api/doctors/availabilities ──────────────────
    public function setAvailability(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'availabilities'                    => 'required|array',
            'availabilities.*.day_of_week'      => 'required|in:monday,tuesday,wednesday,thursday,friday,saturday,sunday',
            'availabilities.*.start_time'       => 'required|date_format:H:i',
            'availabilities.*.end_time'         => 'required|date_format:H:i|after:availabilities.*.start_time',
            'availabilities.*.slot_duration_min'=> 'required|integer|in:15,20,30,45,60',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $doctor = $request->user()->doctor;

        // Delete old and recreate
        $doctor->availabilities()->delete();

        foreach ($request->availabilities as $slot) {
            $doctor->availabilities()->create($slot);
        }

        return response()->json([
            'message'       => 'Availability updated',
            'availabilities'=> $doctor->availabilities,
        ]);
    }
}