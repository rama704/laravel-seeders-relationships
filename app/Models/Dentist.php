<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Dentist extends Model
{
    use HasFactory;

    // الطبيب ينتمي لعيادة
    public function dentalClinic()
    {
        return $this->belongsTo(DentalClinic::class); 
        // FK موجود في dentists.dental_clinic_id
    }

    // الطبيب عنده عدة مواعيد
    public function appointments()
    {
        return $this->hasMany(DentalAppointment::class); 
        // One to Many: كل طبيب عنده عدة مواعيد
    }
}
