<?php

namespace Tests\Feature;

use App\Models\HealthcareProfessional;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HealthcareProfessionalTest extends TestCase
{
    use RefreshDatabase;

    public function test_can_list_healthcare_professionals()
    {
        HealthcareProfessional::factory()->count(5)->create();

        $response = $this->getJson('/api/healthcare-professionals');

        $response->assertStatus(200)
                ->assertJsonStructure([
                    'success',
                    'data' => [
                        'healthcare_professionals' => [
                            '*' => ['id', 'name', 'specialty', 'email', 'phone']
                        ]
                    ]
                ]);

        $this->assertCount(5, $response->json('data.healthcare_professionals'));
    }

    public function test_can_filter_healthcare_professionals_by_specialty()
    {
        HealthcareProfessional::factory()->create(['specialty' => 'Cardiology']);
        HealthcareProfessional::factory()->create(['specialty' => 'Dermatology']);
        HealthcareProfessional::factory()->create(['specialty' => 'Cardiology']);

        $response = $this->getJson('/api/healthcare-professionals?specialty=Cardiology');

        $response->assertStatus(200);
        $this->assertCount(2, $response->json('data.healthcare_professionals'));
    }

    public function test_can_search_healthcare_professionals_by_name()
    {
        HealthcareProfessional::factory()->create(['name' => 'Dr. John Smith']);
        HealthcareProfessional::factory()->create(['name' => 'Dr. Jane Doe']);
        HealthcareProfessional::factory()->create(['name' => 'Dr. John Wilson']);

        $response = $this->getJson('/api/healthcare-professionals?search=John');

        $response->assertStatus(200);
        $this->assertCount(2, $response->json('data.healthcare_professionals'));
    }

    public function test_can_get_specific_healthcare_professional()
    {
        $professional = HealthcareProfessional::factory()->create();

        $response = $this->getJson("/api/healthcare-professionals/{$professional->id}");

        $response->assertStatus(200)
                ->assertJsonStructure([
                    'success',
                    'data' => [
                        'healthcare_professional' => ['id', 'name', 'specialty', 'email', 'phone']
                    ]
                ]);
    }

    public function test_returns_404_for_nonexistent_healthcare_professional()
    {
        $response = $this->getJson('/api/healthcare-professionals/999');

        $response->assertStatus(404)
                ->assertJson([
                    'success' => false,
                    'message' => 'Healthcare professional not found'
                ]);
    }

    public function test_can_get_available_slots()
    {
        $professional = HealthcareProfessional::factory()->create();
        $tomorrow = now()->addDay()->format('Y-m-d');

        $response = $this->getJson("/api/healthcare-professionals/{$professional->id}/available-slots?date={$tomorrow}");

        $response->assertStatus(200)
                ->assertJsonStructure([
                    'success',
                    'data' => [
                        'healthcare_professional' => ['id', 'name', 'specialty'],
                        'date',
                        'available_slots' => [
                            '*' => ['start_time', 'end_time', 'formatted_time']
                        ]
                    ]
                ]);
    }

    public function test_available_slots_validation()
    {
        $professional = HealthcareProfessional::factory()->create();

        $response = $this->getJson("/api/healthcare-professionals/{$professional->id}/available-slots");

        $response->assertStatus(422)
                ->assertJsonStructure([
                    'success',
                    'message',
                    'errors'
                ]);
    }
}
