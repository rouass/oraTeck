<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePrescriptionRemindersTable extends Migration
{
   public function up()
    {
        Schema::create('prescription_reminders', function (Blueprint $table) {
            $table->id();
            $table->foreignId('prescription_id')->constrained()->onDelete('cascade');
            $table->foreignId('patient_id')->constrained()->onDelete('cascade');
            $table->foreignId('medication_id')->constrained()->onDelete('cascade');
            $table->unsignedBigInteger('reminder_time');
            $table->boolean('is_sent')->default(false);
            $table->boolean('is_active')->default(true);
            $table->unsignedBigInteger('notification_sent_at')->nullable();
            $table->unsignedBigInteger('created_at');
            $table->unsignedBigInteger('updated_at');
            $table->unsignedBigInteger('deleted_at')->nullable();
            
            $table->index(['reminder_time', 'is_sent', 'is_active']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('prescription_reminders');
    }
}