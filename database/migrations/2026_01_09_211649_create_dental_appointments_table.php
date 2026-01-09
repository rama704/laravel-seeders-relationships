<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('dental_appointments', function (Blueprint $table) {
    $table->id();
    $table->string('patient_name');
    $table->dateTime('appointment_date');
    $table->unsignedBigInteger('dental_clinic_id');
    $table->unsignedBigInteger('dentist_id');
    $table->timestamps();

    $table->foreign('dental_clinic_id')
          ->references('id')
          ->on('dental_clinics')
          ->onDelete('cascade');

    $table->foreign('dentist_id')
          ->references('id')
          ->on('dentists')
          ->onDelete('cascade');
});

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('dental_appointments');
    }
};
