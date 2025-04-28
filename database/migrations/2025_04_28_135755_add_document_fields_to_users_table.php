<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddDocumentFieldsToUsersTable extends Migration
{
    public function up()
    {
        Schema::table('users', function (Blueprint $table) {
            if (!Schema::hasColumn('users', 'cin_document')) {
                $table->string('cin_document')->nullable()->after('role');
            }
            if (!Schema::hasColumn('users', 'contract_document')) {
                $table->string('contract_document')->nullable()->after('cin_document');
            }
            if (!Schema::hasColumn('users', 'contract_type')) {
                $table->unsignedTinyInteger('contract_type')->nullable()->after('contract_document');
            }
        });
    }

    public function down()
    {
        Schema::table('users', function (Blueprint $table) {
            if (Schema::hasColumn('users', 'cin_document')) {
                $table->dropColumn('cin_document');
            }
            if (Schema::hasColumn('users', 'contract_document')) {
                $table->dropColumn('contract_document');
            }
            if (Schema::hasColumn('users', 'contract_type')) {
                $table->dropColumn('contract_type');
            }
        });
    }
}
