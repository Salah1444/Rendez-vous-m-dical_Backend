<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Doctor;
use App\Models\Patient;
use App\Models\Clinic;
use App\Models\Specialty;
use App\Models\Availability;
use Illuminate\Support\Facades\Hash;

class DoctorSeeder extends Seeder
{
    public function run(): void
    {
        // Create clinics
        $clinics = [
            Clinic::firstOrCreate(['name' => 'Clinique Al Shifa'], [
                'address'   => 'Avenue Mohammed V',
                'city'      => 'Casablanca',
                'region'    => 'Grand Casablanca',
                'latitude'  => 33.5731,
                'longitude' => -7.5898,
                'phone'     => '0522000001',
            ]),
            Clinic::firstOrCreate(['name' => 'Cabinet Médical Agadir'], [
                'address'   => 'Rue Prince Moulay Abdallah',
                'city'      => 'Agadir',
                'region'    => 'Souss-Massa',
                'latitude'  => 30.4278,
                'longitude' => -9.5981,
                'phone'     => '0528000002',
            ]),
            Clinic::firstOrCreate(['name' => 'Polyclinique Rabat'], [
                'address'   => 'Avenue Fal Ould Oumeir',
                'city'      => 'Rabat',
                'region'    => 'Rabat-Salé',
                'latitude'  => 34.0209,
                'longitude' => -6.8416,
                'phone'     => '0537000003',
            ]),
        ];

        $doctors = [
            [
                'name'    => 'Khalid Amrani',
                'email'   => 'khalid@doctor.com',
                'phone'   => '0611111111',
                'specialties' => ['general', 'cardiology'],
                'clinic'  => $clinics[0],
                'fee'     => 150,
                'mode'    => 'both',
                'bio'     => 'Cardiologue avec 15 ans d\'expérience à Casablanca.',
                'license' => 'MED-2010-001',
                'langs'   => ['ar', 'fr'],
            ],
            [
                'name'    => 'Fatima Zahra Bennani',
                'email'   => 'fatima@doctor.com',
                'phone'   => '0622222222',
                'specialties' => ['pediatrics', 'general'],
                'clinic'  => $clinics[1],
                'fee'     => 120,
                'mode'    => 'in_person',
                'bio'     => 'Pédiatre dédiée à la santé des enfants à Agadir.',
                'license' => 'MED-2012-002',
                'langs'   => ['ar', 'fr', 'en'],
            ],
            [
                'name'    => 'Youssef El Mansouri',
                'email'   => 'youssef@doctor.com',
                'phone'   => '0633333333',
                'specialties' => ['dermatology'],
                'clinic'  => $clinics[2],
                'fee'     => 200,
                'mode'    => 'both',
                'bio'     => 'Dermatologue spécialisé en dermatologie esthétique à Rabat.',
                'license' => 'MED-2008-003',
                'langs'   => ['ar', 'fr'],
            ],
            [
                'name'    => 'Layla Idrissi',
                'email'   => 'layla@doctor.com',
                'phone'   => '0644444444',
                'specialties' => ['gynecology'],
                'clinic'  => $clinics[0],
                'fee'     => 180,
                'mode'    => 'in_person',
                'bio'     => 'Gynécologue-obstétricienne expérimentée.',
                'license' => 'MED-2015-004',
                'langs'   => ['ar', 'fr'],
            ],
            [
                'name'    => 'Omar Tazi',
                'email'   => 'omar@doctor.com',
                'phone'   => '0655555555',
                'specialties' => ['neurology'],
                'clinic'  => $clinics[2],
                'fee'     => 250,
                'mode'    => 'online',
                'bio'     => 'Neurologue spécialisé en maladies neurodégénératives.',
                'license' => 'MED-2007-005',
                'langs'   => ['ar', 'fr', 'en'],
            ],
        ];

        $days = ['monday', 'tuesday', 'wednesday', 'thursday', 'friday'];

        foreach ($doctors as $d) {
            $user = User::firstOrCreate(['email' => $d['email']], [
                'name'        => $d['name'],
                'phone'       => $d['phone'],
                'password'    => Hash::make('password'),
                'role'        => 'doctor',
                'is_verified' => true,
            ]);

            $doctor = Doctor::firstOrCreate(['user_id' => $user->id], [
                'clinic_id'         => $d['clinic']->id,
                'license_number'    => $d['license'],
                'bio'               => $d['bio'],
                'consultation_fee'  => $d['fee'],
                'consultation_mode' => $d['mode'],
                'languages'         => $d['langs'],
                'is_verified'       => true,
                'is_active'         => true,
                'rating_avg'        => round(rand(35, 50) / 10, 1),
                'rating_count'      => rand(5, 100),
            ]);

            // Attach specialties
            $specialtyIds = Specialty::whereIn('slug', $d['specialties'])->pluck('id');
            $doctor->specialties()->syncWithoutDetaching($specialtyIds);

            // Create availabilities (Mon-Fri 09:00-17:00, 30min slots)
            foreach ($days as $day) {
                Availability::firstOrCreate(
                    ['doctor_id' => $doctor->id, 'day_of_week' => $day],
                    ['start_time' => '09:00', 'end_time' => '17:00', 'slot_duration_min' => 30, 'is_active' => true]
                );
            }
        }

        // Create a test patient
        $patientUser = User::firstOrCreate(['email' => 'patient@test.com'], [
            'name'        => 'Ahmed Bennani',
            'phone'       => '0666666666',
            'password'    => Hash::make('password'),
            'role'        => 'patient',
            'is_verified' => true,
        ]);
        Patient::firstOrCreate(['user_id' => $patientUser->id], [
            'date_of_birth'      => '1990-05-15',
            'gender'             => 'male',
            'blood_type'         => 'O+',
            'insurance_provider' => 'cnss',
        ]);
    }
}