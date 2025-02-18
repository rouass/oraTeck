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
        // Schema::table('allergies', function (Blueprint $table) {
        //     $table->bigInteger('created_at')->change();
        //     $table->bigInteger('updated_at')->change();
        // });
        Schema::table('appointments', function (Blueprint $table) {
            $table->bigInteger('created_at')->change();
            $table->bigInteger('updated_at')->change();
            $table->timestamp('date')->change();
            $table->timestamp('hour')->change();
        });
        Schema::table('assistants', function (Blueprint $table) {
            $table->bigInteger('created_at')->change();
            $table->bigInteger('updated_at')->change();
        });
        Schema::table('blocks', function (Blueprint $table) {
            $table->bigInteger('created_at')->change();
            $table->bigInteger('updated_at')->change();
        });
        Schema::table('departments', function (Blueprint $table) {
            $table->bigInteger('created_at')->change();
            $table->bigInteger('updated_at')->change();
        });
        Schema::table('doctors', function (Blueprint $table) {
            $table->bigInteger('created_at')->change();
            $table->bigInteger('updated_at')->change();
        });
        Schema::table('documents', function (Blueprint $table) {
            $table->bigInteger('created_at')->change();
            $table->bigInteger('updated_at')->change();
        });
        Schema::table('exams', function (Blueprint $table) {
            $table->bigInteger('created_at')->change();
            $table->bigInteger('updated_at')->change();
            $table->bigInteger('date_examen')->change();
        });
        Schema::table('hospitals', function (Blueprint $table) {
            $table->bigInteger('created_at')->change();
            $table->bigInteger('updated_at')->change();
        });
        Schema::table('medical_records', function (Blueprint $table) {
            $table->bigInteger('created_at')->change();
            $table->bigInteger('updated_at')->change();
        });
        Schema::table('medications', function (Blueprint $table) {
            $table->bigInteger('created_at')->change();
            $table->bigInteger('updated_at')->change();
        });
        Schema::table('patients', function (Blueprint $table) {
            $table->bigInteger('created_at')->change();
            $table->bigInteger('updated_at')->change();
        });
        Schema::table('prescriptions', function (Blueprint $table) {
            $table->bigInteger('created_at')->change();
            $table->bigInteger('updated_at')->change();
            $table->bigInteger('start_date')->change();
            $table->bigInteger('end_date')->change();
        });
        Schema::table('reports', function (Blueprint $table) {
            $table->bigInteger('created_at')->change();
            $table->bigInteger('updated_at')->change();
            $table->timestamp('consultation_date')->change();
        });
        Schema::table('users', function (Blueprint $table) {
            $table->bigInteger('created_at')->change();
            $table->bigInteger('updated_at')->change();
            $table->timestamp('date_of_birth')->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        //
    }
};
