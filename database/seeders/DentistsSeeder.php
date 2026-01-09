<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DentistsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('dentists')->insert([
    ['name' => 'Dr. Omar Al-Khatib', 'specialization' => 'Orthodontics', 'dental_clinic_id' => 1],
    ['name' => 'Dr. Rana Al-Momani', 'specialization' => 'Surgery', 'dental_clinic_id' => 1],
    ['name' => 'Dr. Fadi Haddad', 'specialization' => 'Pediatric', 'dental_clinic_id' => 2],
    ['name' => 'Dr. Lina Samara', 'specialization' => 'Cosmetic Dentistry', 'dental_clinic_id' => 2],
    ['name' => 'Dr. Yazan Abu Omar', 'specialization' => 'Endodontics', 'dental_clinic_id' => 3],
]);

    }
}
