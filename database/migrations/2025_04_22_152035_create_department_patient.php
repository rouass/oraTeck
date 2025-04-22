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
        Schema::create('department_patient', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('department_id');
            $table->unsignedBigInteger('patient_id');
            $table->timestamp('registered_at')->nullable();
            $table->timestamps();

            $table->foreign('department_id')->references('id')->on('departments')
                  ->onDelete('cascade');
            $table->foreign('patient_id')->references('id')->on('patients')
                  ->onDelete('cascade');
            
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('department_patient');
    }
};