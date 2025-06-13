<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdatePatientsTable extends Migration {
    
    public function up()
    {
      Schema::table('patients', function (Blueprint $table) {
            $table->unsignedBigInteger('medical_record_id')->nullable();
            $table->foreign('medical_record_id')->references('id')->on('medical_records')->onDelete('set null');
        });
    }    
    
    public function down()
    {
        $table->dropForeign(['medical_record_id']);
        $table->dropColumn('medical_record_id');
    }
}
