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
        Schema::create('consent_requests', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('patient_id');
            $table->unsignedBigInteger('requesting_doctor_id');
            $table->unsignedBigInteger('requesting_hospital_id');
            $table->unsignedBigInteger('target_hospital_id');
            $table->text('request_reason')->nullable();
            $table->unsignedBigInteger('created_at');
            $table->unsignedBigInteger('updated_at');
            $table->unsignedBigInteger('deleted_at')->nullable();
            
            $table->foreign('patient_id')->references('id')->on('patients')->onDelete('cascade');
            $table->foreign('requesting_doctor_id')->references('id')->on('doctors')->onDelete('cascade');
            $table->foreign('requesting_hospital_id')->references('id')->on('hospitals')->onDelete('cascade');
            $table->foreign('target_hospital_id')->references('id')->on('hospitals')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('consent_requests');
    }
};