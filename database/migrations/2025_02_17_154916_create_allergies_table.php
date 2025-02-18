<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('allergies', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('severity');
            $table->string('document_path')->nullable();
            $table->bigInteger('created_at');
            $table->bigInteger('updated_at');
        });

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Drop the pivot table first
        Schema::dropIfExists('allergy_patient');

        // Drop the allergies table
        Schema::dropIfExists('allergies');
    }
};
