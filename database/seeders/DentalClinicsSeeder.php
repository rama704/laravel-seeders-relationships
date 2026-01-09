<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DentalClinicsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('dental_clinics')->insert([
    ['name' => 'Al Hayat Dental Clinic', 'address' => 'Abdali, Amman, Jordan', 'phone' => '0795123456', 'supports_insurance' => true],
    ['name' => 'Smile Experts Center', 'address' => 'Sweifieh, Amman, Jordan', 'phone' => '0789876543', 'supports_insurance' => true],
    ['name' => 'Bright Dental Care', 'address' => 'Irbid, Jordan', 'phone' => '0771234567', 'supports_insurance' => false],
]);

    }
}
