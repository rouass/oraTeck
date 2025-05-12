<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePatientsTable extends Migration {
    public function up()
    {
        Schema::create('patients', function (Blueprint $table) {
            $table->id();
            $table->string('gender');
            $table->string('blood_group')->nullable(); 
            $table->unsignedBigInteger('user_id');
            $table->string('emergency_contact_name');
            $table->integer('emergency_contact_phone');
            $table->string('access_key');
            $table->unsignedBigInteger('hospital_id')->nullable();
            $table->unsignedBigInteger('medical_record_id')->nullable();
            $table->foreign('hospital_id')->references('id')->on('hospitals')->onDelete('set null');
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
            $table->foreign('medical_record_id')->references('id')->on('medical_records')->onDelete('set null');
            $table->unsignedBigInteger('created_at')->nullable();
            $table->unsignedBigInteger('updated_at')->nullable();
            $table->unsignedBigInteger('deleted_at')->nullable();
            $table->unsignedBigInteger('access_key_expiry')->nullable();
        });
    }

    public function down()
    {
        Schema::dropIfExists('patients');
    }
}
