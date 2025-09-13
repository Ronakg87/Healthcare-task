<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('appointments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('healthcare_professional_id')->constrained()->onDelete('cascade');
            $table->datetime('appointment_start_time');
            $table->datetime('appointment_end_time');
            $table->enum('status', ['booked', 'completed', 'cancelled'])->default('booked');
            $table->text('notes')->nullable();
            $table->timestamps();

            // Add indexes for better performance
            $table->index(['user_id', 'appointment_start_time'], 'appointments_user_time_idx');
            $table->index(['healthcare_professional_id', 'appointment_start_time'], 'appointments_prof_time_idx');
            $table->index(['status', 'appointment_start_time'], 'appointments_status_time_idx');
            
            // Ensure no double booking for healthcare professionals
            $table->unique(['healthcare_professional_id', 'appointment_start_time'], 'unique_healthcare_professional_time');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('appointments');
    }
};
