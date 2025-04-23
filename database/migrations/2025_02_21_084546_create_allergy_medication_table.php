<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAllergyMedicationsTable extends Migration
{
    public function up()
    {
            Schema::create('allergy_medications', function (Blueprint $table) {
                $table->unsignedBigInteger('allergy_id');
                $table->unsignedBigInteger('medication_id');
                $table->foreign('allergy_id')->references('id')->on('allergies')->onDelete('cascade');
                $table->foreign('medication_id')->references('id')->on('medications')->onDelete('cascade');
                $table->unsignedBigInteger('created_at')->nullable();
                $table->unsignedBigInteger('updated_at')->nullable();
                $table->unsignedBigInteger('deleted_at')->nullable();
            });
    }

    public function down()
    {
        Schema::dropIfExists('allergy_medications');
    }
}