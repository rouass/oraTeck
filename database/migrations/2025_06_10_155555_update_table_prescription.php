<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateTablePrescription extends Migration
{
    public function up()
    {
        Schema::table('prescriptions', function (Blueprint $table) {
            if (Schema::hasColumn('prescriptions', 'end_date')) {
                $table->dropColumn('end_date');
            }
        });
        Schema::table('medication_prescriptions', function (Blueprint $table) {
            $table->string('duration', 100)->nullable()->change();
        });
    }

    public function down()
    {
        Schema::table('prescriptions', function (Blueprint $table) {
            $table->unsignedBigInteger('end_date')->nullable()->after('start_date');
        });
         Schema::table('medication_prescriptions', function (Blueprint $table) {
            $table->integer('duration')->nullable()->change();
        });
    }
}
