<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\MedicalRecord;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class PatientController extends Controller
{
    // ── GET /api/patient/profile ───────────────────────────
    public function profile(Request $request)
    {
        $patient = $request->user()->patient;
        return response()->json(['patient' => $patient->load('user')]);
    }

    // ── PUT /api/patient/profile ───────────────────────────
    public function updateProfile(Request $request)
    {
        $patient = $request->user()->patient;

        $validator = Validator::make($request->all(), [
            'date_of_birth'      => 'nullable|date',
            'gender'             => 'nullable|in:male,female,other',
            'blood_type'         => 'nullable|in:A+,A-,B+,B-,AB+,AB-,O+,O-',
            'allergies'          => 'nullable|string',
            'chronic_conditions' => 'nullable|string',
            'insurance_number'   => 'nullable|string',
            'insurance_provider' => 'nullable|in:cnops,cnss,ramed,private,none',
            'cin'                => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $patient->update($request->only([
            'date_of_birth', 'gender', 'blood_type', 'allergies',
            'chronic_conditions', 'insurance_number', 'insurance_provider', 'cin',
        ]));

        if ($request->name) {
            $request->user()->update(['name' => $request->name]);
        }

        return response()->json(['message' => 'Profile updated', 'patient' => $patient->fresh('user')]);
    }

    // ── GET /api/patient/medical-records ──────────────────
    public function medicalRecords(Request $request)
    {
        $records = MedicalRecord::with(['doctor.user', 'appointment'])
            ->where('patient_id', $request->user()->patient->id)
            ->orderByDesc('created_at')
            ->paginate(10);

        return response()->json($records);
    }
}

