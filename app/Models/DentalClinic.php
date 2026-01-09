<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DentalClinic extends Model
{
    use HasFactory;

    // علاقة العيادة مع الأطباء
    public function dentists()
    {
        return $this->hasMany(Dentist::class); 
        // One to Many: كل عيادة فيها عدة أطباء
    }

    // علاقة العيادة مع المواعيد
    public function appointments()
    {
        return $this->hasMany(DentalAppointment::class); 
        // One to Many: كل عيادة فيها عدة مواعيد
    }
}
