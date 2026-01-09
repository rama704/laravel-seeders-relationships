<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\DentalAppointment;

class DentalAppointmentController extends Controller
{
    public function store(Request $request)
    {
        // validation
        $request->validate([
            'patient_name' => 'required|string|max:255',
            'appointment_date' => 'required|date|after:now',
            'dental_clinic_id' => 'required|exists:dental_clinics,id',
            'dentist_id' => 'required|exists:dentists,id',
        ]);

        // إذا البيانات صح، نحفظها
        DentalAppointment::create([
            'patient_name' => $request->patient_name,
            'appointment_date' => $request->appointment_date,
            'dental_clinic_id' => $request->dental_clinic_id,
            'dentist_id' => $request->dentist_id,
        ]);

        return redirect()->back()->with('success', 'Appointment booked!');
    }
}
