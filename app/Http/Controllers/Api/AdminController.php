<?php
// app/Http/Controllers/Api/AdminController.php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Doctor;
use App\Models\Appointment;
use App\Models\Review;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function stats()
    {
        return response()->json([
            'total_users'        => User::count(),
            'total_doctors'      => Doctor::count(),
            'total_appointments' => Appointment::count(),
            'completed'          => Appointment::where('status', 'completed')->count(),
            'pending_reviews'    => Review::where('is_published', false)->count(),
            'appointments_today' => Appointment::whereDate('scheduled_at', today())->count(),
        ]);
    }

    public function users(Request $request)
    {
        return response()->json(
            User::query()
                ->when($request->role,   fn($q) => $q->where('role', $request->role))
                ->when($request->search, fn($q) => $q->where('name', 'like', '%'.$request->search.'%'))
                ->with('doctor')
                ->orderByDesc('created_at')
                ->paginate(20)
        );
    }

    public function pendingReviews()
    {
        return response()->json(
            Review::with(['patient.user', 'doctor.user'])
                ->where('is_published', false)
                ->orderByDesc('created_at')
                ->paginate(20)
        );
    }

    public function verifyDoctor($id)
    {
        $doctor = Doctor::findOrFail($id);
        $doctor->update(['is_verified' => true]);
        $doctor->user->update(['is_verified' => true]);
        return response()->json(['message' => 'Doctor verified successfully']);
    }

    public function publishReview($id)
    {
        $review = Review::findOrFail($id);
        $review->update(['is_published' => true, 'is_moderated' => true]);
        return response()->json(['message' => 'Review published']);
    }

    public function deleteReview($id)
    {
        Review::findOrFail($id)->delete();
        return response()->json(['message' => 'Review deleted']);
    }

    public function deleteUser($id)
    {
        User::findOrFail($id)->delete();
        return response()->json(['message' => 'User deleted']);
    }
}