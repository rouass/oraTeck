<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateRemindersTable extends Migration
{
    public function up()
    {
        Schema::create('reminders', function (Blueprint $table) {
            $table->id();
            $table->string('type'); 
            $table->morphs('reminderable'); 
            $table->unsignedBigInteger('patient_id');
            $table->unsignedBigInteger('scheduled_at');
            $table->boolean('sent_web')->default(false);
            $table->boolean('sent_sms')->default(false);
            $table->unsignedBigInteger('web_sent_at')->nullable();
            $table->unsignedBigInteger('sms_sent_at')->nullable();
            $table->text('message');
            $table->boolean('is_active')->default(true);
            $table->unsignedBigInteger('created_at')->nullable();
            $table->unsignedBigInteger('updated_at')->nullable();
            
            $table->foreign('patient_id')->references('id')->on('patients')->onDelete('cascade');
            $table->index(['scheduled_at', 'is_active']);
            $table->index(['type', 'patient_id']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('reminders');
    }
}