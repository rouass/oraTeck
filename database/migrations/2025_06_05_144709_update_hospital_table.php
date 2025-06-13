<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateHospitalTable extends Migration
{
    public function up()
    {
        Schema::table('hospitals', function (Blueprint $table) {
            $table->string('city')->after('address');
            $table->string('state')->after('city');
            $table->string('postal_code', 20)->after('state');
            $table->string('country')->after('postal_code');
            $table->integer('bed_capacity')->unsigned()->after('country');
            $table->string('phone_number', 20)->nullable()->after('email');
            $table->string('website')->nullable()->after('phone_number');
        });
    }

    public function down()
    {
        Schema::table('hospitals', function (Blueprint $table) {
            $table->dropColumn(['city','state','postal_code', 'country','bed_capacity','phone_number','website',]);
        });
    }
}