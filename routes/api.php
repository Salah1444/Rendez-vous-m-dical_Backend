<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\DoctorController;
use App\Http\Controllers\Api\PatientController;
use App\Http\Controllers\Api\AppointmentController;
use App\Http\Controllers\Api\TriageController;
use App\Http\Controllers\Api\ReviewController;
use App\Http\Controllers\Api\AdminController;
use App\Http\Controllers\Api\SpecialtyController;

// PUBLIC
Route::prefix('auth')->group(function () {
    Route::post('/register', [AuthController::class, 'register']);
    Route::post('/login',    [AuthController::class, 'login']);
});

Route::get('/specialties',          [SpecialtyController::class, 'index']);
Route::get('/doctors',              [DoctorController::class, 'index']);
Route::get('/doctors/{id}',         [DoctorController::class, 'show']);
Route::get('/doctors/{id}/slots',   [DoctorController::class, 'slots']);
Route::get('/doctors/{id}/reviews', [ReviewController::class, 'doctorReviews']);

// AUTHENTICATED
Route::middleware('auth:sanctum')->group(function () {

    Route::post('/auth/logout',          [AuthController::class, 'logout']);
    Route::get('/auth/me',               [AuthController::class, 'me']);
    Route::post('/auth/change-password', [AuthController::class, 'changePassword']);

    Route::get('/appointments',                 [AppointmentController::class, 'index']);
    Route::post('/appointments',                [AppointmentController::class, 'store']);
    Route::get('/appointments/{id}',            [AppointmentController::class, 'show']);
    Route::patch('/appointments/{id}/cancel',   [AppointmentController::class, 'cancel']);
    Route::patch('/appointments/{id}/confirm',  [AppointmentController::class, 'confirm']);
    Route::patch('/appointments/{id}/complete', [AppointmentController::class, 'complete']);

    Route::post('/triages',                     [TriageController::class, 'store']);
    Route::get('/triages/{appointment_id}',     [TriageController::class, 'show']);

    Route::post('/reviews',                     [ReviewController::class, 'store']);

    Route::prefix('patient')->group(function () {
        Route::get('/profile',          [PatientController::class, 'profile']);
        Route::put('/profile',          [PatientController::class, 'updateProfile']);
        Route::get('/medical-records',  [PatientController::class, 'medicalRecords']);
    });

    Route::prefix('doctor')->group(function () {
        Route::put('/profile',          [DoctorController::class, 'updateProfile']);
        Route::post('/availabilities',  [DoctorController::class, 'setAvailability']);
    });

    Route::prefix('admin')->middleware('role:admin')->group(function () {
        Route::get('/stats',                    [AdminController::class, 'stats']);
        Route::get('/users',                    [AdminController::class, 'users']);
        Route::get('/reviews',                  [AdminController::class, 'pendingReviews']);
        Route::patch('/doctors/{id}/verify',    [AdminController::class, 'verifyDoctor']);
        Route::patch('/reviews/{id}/publish',   [AdminController::class, 'publishReview']);
        Route::delete('/reviews/{id}',          [AdminController::class, 'deleteReview']);
        Route::delete('/users/{id}',            [AdminController::class, 'deleteUser']);
    });
});