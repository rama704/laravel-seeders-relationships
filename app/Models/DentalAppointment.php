<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DentalAppointment extends Model
{
    use HasFactory;

    // الموعد ينتمي لعيادة
    public function dentalClinic()
    {
        return $this->belongsTo(DentalClinic::class); 
    }

    // الموعد ينتمي لطبيب
    public function dentist()
    {
        return $this->belongsTo(Dentist::class); 
        // FK موجود في dental_appointments.dentist_id
    }
}
