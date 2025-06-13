<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateDepartmentTable extends Migration
{
    public function up()
    {
        Schema::table('departments', function (Blueprint $table) {
            $table->integer('number_of_beds')->nullable()->after('name');
            $table->integer('number_of_rooms')->nullable()->after('number_of_beds');
        });
    }

    public function down()
    {
        Schema::table('departments', function (Blueprint $table) {
            $table->dropColumn(['number_of_beds', 'number_of_rooms']);
        });
    }
}