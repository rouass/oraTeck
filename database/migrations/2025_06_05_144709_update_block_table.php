<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateBlockTable extends Migration
{
    public function up()
    {
        Schema::table('blocks', function (Blueprint $table) {
            $table->integer('floor_number')->nullable()->after('name');
            $table->integer('capacity')->nullable()->after('floor_number');
        });
    }

    public function down()
    {
        Schema::table('blocks', function (Blueprint $table) {
            $table->dropColumn(['floor_number', 'capacity']);
        });
    }
}