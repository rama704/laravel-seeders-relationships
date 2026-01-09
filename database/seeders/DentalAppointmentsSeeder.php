<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DentalAppointmentsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('dental_appointments')->insert([
    ['patient_name' => 'Rama Mohammad', 'appointment_date' => '2026-01-15 10:00:00', 'dental_clinic_id' => 1, 'dentist_id' => 1],
    ['patient_name' => 'Ali Ahmad', 'appointment_date' => '2026-01-16 12:30:00', 'dental_clinic_id' => 1, 'dentist_id' => 2],
    ['patient_name' => 'Mona Saleh', 'appointment_date' => '2026-01-17 09:00:00', 'dental_clinic_id' => 2, 'dentist_id' => 3],
    ['patient_name' => 'Omar Khaled', 'appointment_date' => '2026-01-18 11:00:00', 'dental_clinic_id' => 2, 'dentist_id' => 4],
    ['patient_name' => 'Sara Fawzi', 'appointment_date' => '2026-01-19 14:30:00', 'dental_clinic_id' => 3, 'dentist_id' => 5],
]);

    }
}
