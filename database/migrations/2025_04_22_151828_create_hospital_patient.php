<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{

    public function up(): void
    {
        Schema::create('hospital_patient', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('hospital_id');
            $table->unsignedBigInteger('patient_id');
            $table->timestamp('registered_at')->nullable();
            $table->timestamps();

            $table->foreign('hospital_id')->references('id')->on('hospitals')
                  ->onDelete('cascade');
            $table->foreign('patient_id')->references('id')->on('patients')
                  ->onDelete('cascade');
            
            $table->unique(['hospital_id', 'patient_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('hospital_patient');
    }
};