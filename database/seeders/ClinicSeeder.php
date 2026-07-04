<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Clinic;

class ClinicSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $clinics = [
            [
                'name' => 'Clinique Atlas',
                'address' => '123 Avenue Hassan II',
                'city' => 'Agadir',
                'region' => 'Souss-Massa',
                'latitude' => 30.4278,
                'longitude' => -9.5981,
                'phone' => '0528000001',
                'email' => 'atlas@clinic.com',
                'is_active' => true,
            ],
            [
                'name' => 'Clinique Al Amal',
                'address' => '45 Rue Mohammed V',
                'city' => 'Casablanca',
                'region' => 'Casablanca-Settat',
                'latitude' => 33.5731,
                'longitude' => -7.5898,
                'phone' => '0522000002',
                'email' => 'alamal@clinic.com',
                'is_active' => true,
            ],
            [
                'name' => 'Clinique Ibn Sina',
                'address' => '78 Boulevard Zerktouni',
                'city' => 'Marrakech',
                'region' => 'Marrakech-Safi',
                'latitude' => 31.6295,
                'longitude' => -7.9811,
                'phone' => '0524000003',
                'email' => 'ibnsina@clinic.com',
                'is_active' => true,
            ],
            [
                'name' => 'Clinique Noor',
                'address' => '12 Rue Tanger',
                'city' => 'Rabat',
                'region' => 'Rabat-Salé-Kénitra',
                'latitude' => 34.0209,
                'longitude' => -6.8416,
                'phone' => '0537000004',
                'email' => 'noor@clinic.com',
                'is_active' => true,
            ],
            [
                'name' => 'Clinique Chifa',
                'address' => '90 Avenue FAR',
                'city' => 'Fès',
                'region' => 'Fès-Meknès',
                'latitude' => 34.0331,
                'longitude' => -5.0003,
                'phone' => '0535000005',
                'email' => 'chifa@clinic.com',
                'is_active' => true,
            ],
        ];

        foreach ($clinics as $clinic) {
            Clinic::create($clinic);
        }
    }
}