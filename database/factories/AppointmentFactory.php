<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Appointment>
 */
class AppointmentFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $startTime = $this->faker->dateTimeBetween('+1 day', '+30 days');
        $startTime->setTime(rand(9, 16), 0, 0); // Business hours
        
        return [
            'user_id' => \App\Models\User::factory(),
            'healthcare_professional_id' => \App\Models\HealthcareProfessional::factory(),
            'appointment_start_time' => $startTime,
            'appointment_end_time' => (clone $startTime)->addHour(),
            'status' => $this->faker->randomElement(['booked', 'completed', 'cancelled']),
            'notes' => $this->faker->optional()->sentence,
        ];
    }
}
