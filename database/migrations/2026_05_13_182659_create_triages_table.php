<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('triages', function (Blueprint $table) {
            $table->id();
            $table->foreignId('appointment_id')->constrained()->cascadeOnDelete();
            $table->json('symptom_answers'); // { "question_id": "answer", ... }
            $table->unsignedSmallInteger('risk_score'); // 0-100
            $table->enum('urgency_level', ['low', 'medium', 'high', 'emergency']);
            $table->string('recommendation'); // text recommendation
            $table->boolean('doctor_reviewed')->default(false);
            $table->timestamps();
        });
    }

    public function down(): void {
        Schema::dropIfExists('triages');
    }
};