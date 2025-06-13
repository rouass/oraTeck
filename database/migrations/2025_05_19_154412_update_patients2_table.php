<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdatePatients2Table extends Migration {
    public function up()
    {
        Schema::table('patients', function (Blueprint $table) {
        $table->boolean('reminders_enabled')->default(true);
        $table->json('notification_preferences')->nullable();
        $table->boolean('sms_notifications_enabled')->default(true);
        $table->boolean('web_notifications_enabled')->default(true);
    });
    }    
    public function down()
    {
    }
}
