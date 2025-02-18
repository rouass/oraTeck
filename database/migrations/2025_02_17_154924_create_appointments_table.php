<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
 // In create_appointments_table.php
public function up()
{
    Schema::create('appointments', function (Blueprint $table) {
        $table->id();
        $table->date('date');
        $table->time('hour');
        $table->string('status');
        $table->foreignId('doctor_id')->constrained()->onDelete('cascade');
        $table->foreignId('patient_id')->constrained()->onDelete('cascade');
        $table->foreignId('department_id')->constrained()->onDelete('cascade');
        $table->timestamps();
    });
}

    public function down(): void
    {
        Schema::dropIfExists('appointments');
    }
};
