<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdatePatients1Table extends Migration {
    public function up()
    {
      Schema::table('patients', function (Blueprint $table) {
            $table->boolean('password_changed')->default(false);
        });
    }    
    public function down()
    {
        $table->dropColumn('cin');
    }
}
