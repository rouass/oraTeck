<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateMedicalRecordsTableAddMissingColumns extends Migration
{
    public function up()
    {
        Schema::table('medical_records', function (Blueprint $table) {
            $table->unsignedBigInteger('summary_last_updated')->nullable()->after('description_summarization');
            $table->integer('processed_documents_count')->default(0)->after('summary_last_updated');
        });
    }

    public function down()
    {
        Schema::table('medical_records', function (Blueprint $table) {
            $table->dropColumn(['summary_last_updated', 'processed_documents_count']);
        });
    }
}