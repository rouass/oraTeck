<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateMedicationsTable extends Migration
{
    public function up()
    {
        Schema::create('medications', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->text('description');
            $table->string('brand_name')->nullable();
            $table->string('generic_name')->nullable();
            $table->string('manufacturer')->nullable();
            $table->string('drug_class')->nullable();
            $table->text('indications')->nullable();
            $table->text('contraindications')->nullable();
            $table->text('dosage_form')->nullable();
            $table->text('dosage_strength')->nullable();
            $table->text('dosage_instructions')->nullable();
            $table->string('route')->nullable();
            $table->text('side_effects')->nullable();
            $table->text('warnings')->nullable();
            $table->text('drug_interactions')->nullable();
            $table->text('storage_instructions')->nullable();
            $table->string('active_ingredients')->nullable();
            $table->boolean('prescription_required')->default(true);
            $table->unsignedBigInteger('created_at')->nullable();
            $table->unsignedBigInteger('updated_at')->nullable();
            $table->unsignedBigInteger('deleted_at')->nullable();
        });
    }

    public function down()
    {
        Schema::dropIfExists('medications');
    }
}