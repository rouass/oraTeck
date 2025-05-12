<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateMedicationPrescriptionTable extends Migration
{
    public function up()
    {
        Schema::create('medication_prescriptions', function (Blueprint $table) {
            $table->foreignId('medication_id')->constrained()->onDelete('cascade');
            $table->foreignId('prescription_id')->constrained()->onDelete('cascade');
            $table->string('dosage');
            $table->string('frequency');
            $table->integer('duration');
            $table->unsignedBigInteger('created_at')->nullable();
            $table->unsignedBigInteger('updated_at')->nullable();
            $table->unsignedBigInteger('deleted_at')->nullable();
        });
    }

    public function down()
    {
        Schema::dropIfExists('medication_prescriptions');
    }
}