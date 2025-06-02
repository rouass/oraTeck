<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateDocumentsTableAddMissingColumns extends Migration
{
    public function up()
    {
        Schema::table('documents', function (Blueprint $table) {
            $table->string('original_name')->nullable()->after('file_path');
            $table->string('mime_type')->nullable()->after('original_name');
            $table->longText('extracted_text')->nullable()->after('mime_type');
            $table->longText('summary')->nullable()->after('extracted_text');
            $table->json('medical_entities')->nullable()->after('summary');
            $table->enum('processing_status', ['pending', 'processing', 'completed', 'failed'])->default('pending')->after('medical_entities');
            $table->text('processing_error')->nullable()->after('processing_status');
            $table->unsignedBigInteger('processed_at')->nullable()->after('processing_error');
            $table->json('nlp_metadata')->nullable()->after('processed_at');
        });
    }

    public function down()
    {
        Schema::table('documents', function (Blueprint $table) {
            $table->dropColumn([
                'original_name',
                'mime_type', 
                'extracted_text',
                'summary',
                'medical_entities',
                'processing_status',
                'processing_error',
                'processed_at',
                'nlp_metadata'
            ]);
        });
    }
}