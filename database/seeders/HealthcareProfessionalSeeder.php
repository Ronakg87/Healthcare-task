<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\HealthcareProfessional;

class HealthcareProfessionalSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $healthcareProfessionals = [
            [
                'name' => 'Dr. Sarah Johnson',
                'specialty' => 'Cardiology',
                'email' => 'sarah.johnson@healthcare.com',
                'phone' => '+1-555-0101',
                'is_active' => true,
            ],
            [
                'name' => 'Dr. Michael Chen',
                'specialty' => 'Dermatology',
                'email' => 'michael.chen@healthcare.com',
                'phone' => '+1-555-0102',
                'is_active' => true,
            ],
            [
                'name' => 'Dr. Emily Rodriguez',
                'specialty' => 'Pediatrics',
                'email' => 'emily.rodriguez@healthcare.com',
                'phone' => '+1-555-0103',
                'is_active' => true,
            ],
            [
                'name' => 'Dr. James Wilson',
                'specialty' => 'Orthopedics',
                'email' => 'james.wilson@healthcare.com',
                'phone' => '+1-555-0104',
                'is_active' => true,
            ],
            [
                'name' => 'Dr. Lisa Thompson',
                'specialty' => 'Neurology',
                'email' => 'lisa.thompson@healthcare.com',
                'phone' => '+1-555-0105',
                'is_active' => true,
            ],
            [
                'name' => 'Dr. Robert Brown',
                'specialty' => 'Internal Medicine',
                'email' => 'robert.brown@healthcare.com',
                'phone' => '+1-555-0106',
                'is_active' => true,
            ],
            [
                'name' => 'Dr. Maria Garcia',
                'specialty' => 'Gynecology',
                'email' => 'maria.garcia@healthcare.com',
                'phone' => '+1-555-0107',
                'is_active' => true,
            ],
            [
                'name' => 'Dr. David Lee',
                'specialty' => 'Psychiatry',
                'email' => 'david.lee@healthcare.com',
                'phone' => '+1-555-0108',
                'is_active' => true,
            ],
            [
                'name' => 'Dr. Jennifer Davis',
                'specialty' => 'Ophthalmology',
                'email' => 'jennifer.davis@healthcare.com',
                'phone' => '+1-555-0109',
                'is_active' => true,
            ],
            [
                'name' => 'Dr. Christopher Taylor',
                'specialty' => 'Emergency Medicine',
                'email' => 'christopher.taylor@healthcare.com',
                'phone' => '+1-555-0110',
                'is_active' => true,
            ],
            [
                'name' => 'Dr. Amanda White',
                'specialty' => 'Endocrinology',
                'email' => 'amanda.white@healthcare.com',
                'phone' => '+1-555-0111',
                'is_active' => true,
            ],
            [
                'name' => 'Dr. Kevin Martinez',
                'specialty' => 'Urology',
                'email' => 'kevin.martinez@healthcare.com',
                'phone' => '+1-555-0112',
                'is_active' => true,
            ],
        ];

        foreach ($healthcareProfessionals as $professional) {
            HealthcareProfessional::create($professional);
        }
    }
}
