<?php

namespace Tests\Feature;

use App\Models\Appointment;
use App\Models\HealthcareProfessional;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AppointmentTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_book_appointment()
    {
        $user = User::factory()->create();
        $professional = HealthcareProfessional::factory()->create();
        $token = $user->createToken('test-token')->plainTextToken;

        $appointmentData = [
            'healthcare_professional_id' => $professional->id,
            'appointment_start_time' => now()->addDay()->setHour(10)->format('Y-m-d H:i:s'),
            'notes' => 'Regular checkup',
        ];

        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $token,
        ])->postJson('/api/appointments', $appointmentData);

        $response->assertStatus(201)
                ->assertJsonStructure([
                    'success',
                    'message',
                    'data' => [
                        'appointment' => [
                            'id',
                            'healthcare_professional' => ['id', 'name', 'specialty'],
                            'appointment_start_time',
                            'appointment_end_time',
                            'status',
                            'notes',
                            'can_be_cancelled',
                        ]
                    ]
                ]);

        $this->assertDatabaseHas('appointments', [
            'user_id' => $user->id,
            'healthcare_professional_id' => $professional->id,
            'status' => 'booked',
        ]);
    }

    public function test_user_cannot_book_appointment_in_past()
    {
        $user = User::factory()->create();
        $professional = HealthcareProfessional::factory()->create();
        $token = $user->createToken('test-token')->plainTextToken;

        $appointmentData = [
            'healthcare_professional_id' => $professional->id,
            'appointment_start_time' => now()->subDay()->format('Y-m-d H:i:s'),
        ];

        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $token,
        ])->postJson('/api/appointments', $appointmentData);

        $response->assertStatus(422);
    }

    public function test_user_cannot_book_appointment_outside_business_hours()
    {
        $user = User::factory()->create();
        $professional = HealthcareProfessional::factory()->create();
        $token = $user->createToken('test-token')->plainTextToken;

        $appointmentData = [
            'healthcare_professional_id' => $professional->id,
            'appointment_start_time' => now()->addDay()->setHour(20)->format('Y-m-d H:i:s'),
        ];

        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $token,
        ])->postJson('/api/appointments', $appointmentData);

        $response->assertStatus(422)
                ->assertJson([
                    'success' => false,
                    'message' => 'Appointments can only be booked between 9 AM and 5 PM'
                ]);
    }

    public function test_user_cannot_double_book_healthcare_professional()
    {
        $user = User::factory()->create();
        $professional = HealthcareProfessional::factory()->create();
        $token = $user->createToken('test-token')->plainTextToken;

        $appointmentTime = now()->addDay()->setHour(10);

        // Create first appointment
        Appointment::create([
            'user_id' => $user->id,
            'healthcare_professional_id' => $professional->id,
            'appointment_start_time' => $appointmentTime,
            'appointment_end_time' => $appointmentTime->copy()->addHour(),
            'status' => 'booked',
        ]);

        // Try to book second appointment at same time
        $appointmentData = [
            'healthcare_professional_id' => $professional->id,
            'appointment_start_time' => $appointmentTime->format('Y-m-d H:i:s'),
        ];

        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $token,
        ])->postJson('/api/appointments', $appointmentData);

        $response->assertStatus(422)
                ->assertJson([
                    'success' => false,
                    'message' => 'The healthcare professional is not available at this time'
                ]);
    }

    public function test_user_can_view_their_appointments()
    {
        $user = User::factory()->create();
        $professional = HealthcareProfessional::factory()->create();
        $token = $user->createToken('test-token')->plainTextToken;

        // Create appointments for this user
        Appointment::factory()->count(3)->create(['user_id' => $user->id]);
        // Create appointments for another user
        Appointment::factory()->count(2)->create();

        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $token,
        ])->getJson('/api/appointments');

        $response->assertStatus(200)
                ->assertJsonStructure([
                    'success',
                    'data' => [
                        'appointments' => [
                            '*' => [
                                'id',
                                'healthcare_professional' => ['id', 'name', 'specialty'],
                                'appointment_start_time',
                                'appointment_end_time',
                                'status',
                                'can_be_cancelled',
                            ]
                        ]
                    ]
                ]);

        $this->assertCount(3, $response->json('data.appointments'));
    }

    public function test_user_can_cancel_appointment()
    {
        $user = User::factory()->create();
        $professional = HealthcareProfessional::factory()->create();
        $token = $user->createToken('test-token')->plainTextToken;

        $appointment = Appointment::create([
            'user_id' => $user->id,
            'healthcare_professional_id' => $professional->id,
            'appointment_start_time' => now()->addDays(3)->setHour(10),
            'appointment_end_time' => now()->addDays(3)->setHour(11),
            'status' => 'booked',
        ]);

        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $token,
        ])->patchJson("/api/appointments/{$appointment->id}/cancel");

        $response->assertStatus(200)
                ->assertJson([
                    'success' => true,
                    'message' => 'Appointment cancelled successfully'
                ]);

        $this->assertDatabaseHas('appointments', [
            'id' => $appointment->id,
            'status' => 'cancelled',
        ]);
    }

    public function test_user_cannot_cancel_appointment_within_24_hours()
    {
        $user = User::factory()->create();
        $professional = HealthcareProfessional::factory()->create();
        $token = $user->createToken('test-token')->plainTextToken;

        $appointment = Appointment::create([
            'user_id' => $user->id,
            'healthcare_professional_id' => $professional->id,
            'appointment_start_time' => now()->addHours(12),
            'appointment_end_time' => now()->addHours(13),
            'status' => 'booked',
        ]);

        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $token,
        ])->patchJson("/api/appointments/{$appointment->id}/cancel");

        $response->assertStatus(422)
                ->assertJson([
                    'success' => false,
                    'message' => 'Appointment cannot be cancelled within 24 hours of the appointment time'
                ]);
    }

    public function test_user_can_mark_appointment_as_completed()
    {
        $user = User::factory()->create();
        $professional = HealthcareProfessional::factory()->create();
        $token = $user->createToken('test-token')->plainTextToken;

        $appointment = Appointment::create([
            'user_id' => $user->id,
            'healthcare_professional_id' => $professional->id,
            'appointment_start_time' => now()->subDay(),
            'appointment_end_time' => now()->subDay()->addHour(),
            'status' => 'booked',
        ]);

        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $token,
        ])->patchJson("/api/appointments/{$appointment->id}/complete");

        $response->assertStatus(200)
                ->assertJson([
                    'success' => true,
                    'message' => 'Appointment marked as completed'
                ]);

        $this->assertDatabaseHas('appointments', [
            'id' => $appointment->id,
            'status' => 'completed',
        ]);
    }

    public function test_user_cannot_access_other_users_appointments()
    {
        $user1 = User::factory()->create();
        $user2 = User::factory()->create();
        $professional = HealthcareProfessional::factory()->create();
        $token1 = $user1->createToken('test-token')->plainTextToken;

        $appointment = Appointment::create([
            'user_id' => $user2->id,
            'healthcare_professional_id' => $professional->id,
            'appointment_start_time' => now()->addDay(),
            'appointment_end_time' => now()->addDay()->addHour(),
            'status' => 'booked',
        ]);

        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $token1,
        ])->getJson("/api/appointments/{$appointment->id}");

        $response->assertStatus(404);
    }
}
