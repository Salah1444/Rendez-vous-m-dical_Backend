<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('appointments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('patient_id')->constrained()->cascadeOnDelete();
            $table->foreignId('doctor_id')->constrained()->cascadeOnDelete();
            $table->dateTime('scheduled_at');
            $table->enum('status', [
                'pending',
                'confirmed',
                'cancelled_by_patient',
                'cancelled_by_doctor',
                'completed',
                'no_show'
            ])->default('pending');
            $table->enum('mode', ['in_person', 'online'])->default('in_person');
            $table->string('video_link')->nullable();
            $table->text('notes')->nullable();         // patient notes before RDV
            $table->text('cancellation_reason')->nullable();
            $table->timestamps();

            // important indexes
            $table->index(['doctor_id', 'scheduled_at']);
            $table->index(['patient_id', 'status']);
        });
    }

    public function down(): void {
        Schema::dropIfExists('appointments');
    }
};