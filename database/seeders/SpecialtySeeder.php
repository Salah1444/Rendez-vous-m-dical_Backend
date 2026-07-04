<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Specialty;

class SpecialtySeeder extends Seeder
{
    public function run(): void
    {
        $specialties = [
            ['name' => 'General Medicine',    'name_ar' => 'طب عام',          'name_fr' => 'Médecine Générale',  'slug' => 'general'],
            ['name' => 'Cardiology',          'name_ar' => 'أمراض القلب',     'name_fr' => 'Cardiologie',        'slug' => 'cardiology'],
            ['name' => 'Dermatology',         'name_ar' => 'أمراض الجلد',     'name_fr' => 'Dermatologie',       'slug' => 'dermatology'],
            ['name' => 'Pediatrics',          'name_ar' => 'طب الأطفال',      'name_fr' => 'Pédiatrie',          'slug' => 'pediatrics'],
            ['name' => 'Gynecology',          'name_ar' => 'أمراض النساء',    'name_fr' => 'Gynécologie',        'slug' => 'gynecology'],
            ['name' => 'Orthopedics',         'name_ar' => 'جراحة العظام',    'name_fr' => 'Orthopédie',         'slug' => 'orthopedics'],
            ['name' => 'Ophthalmology',       'name_ar' => 'طب العيون',       'name_fr' => 'Ophtalmologie',      'slug' => 'ophthalmology'],
            ['name' => 'Neurology',           'name_ar' => 'أمراض الأعصاب',  'name_fr' => 'Neurologie',         'slug' => 'neurology'],
            ['name' => 'Psychiatry',          'name_ar' => 'الطب النفسي',     'name_fr' => 'Psychiatrie',        'slug' => 'psychiatry'],
            ['name' => 'Dentistry',           'name_ar' => 'طب الأسنان',      'name_fr' => 'Dentisterie',        'slug' => 'dentistry'],
            ['name' => 'ENT',                 'name_ar' => 'أنف وأذن وحنجرة', 'name_fr' => 'ORL',               'slug' => 'ent'],
            ['name' => 'Endocrinology',       'name_ar' => 'الغدد الصماء',    'name_fr' => 'Endocrinologie',     'slug' => 'endocrinology'],
        ];

        foreach ($specialties as $s) {
            Specialty::firstOrCreate(['slug' => $s['slug']], $s);
        }
    }
}