
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('user_invitations', function (Blueprint $table) {
            $table->id();
            $table->string('email')->index();
            $table->string('token');
            $table->unsignedBigInteger('expires_at');
            $table->enum('status', array_values(config('constants.invitation_status')))
                ->default(config('constants.invitation_status.pending'));
            $table->enum('invitation_type', array_values(config('constants.roles')))->nullable();
            $table->unsignedBigInteger('created_at')->nullable();
            $table->unsignedBigInteger('updated_at')->nullable();
            $table->unsignedBigInteger('deleted_at')->nullable();

        });
    }

    public function down()
    {
        Schema::dropIfExists('user_invitations');
    }
};