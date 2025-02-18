<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Add department_id to assistants table
        Schema::table('assistants', function (Blueprint $table) {
            $table->foreignId('department_id')->after('user_id')->constrained()->onDelete('cascade');
        });

        // Remove owner_id from documents table
        Schema::table('documents', function (Blueprint $table) {
            $table->dropForeign(['owner_id']); // Drop foreign key if it exists
            $table->dropColumn('owner_id'); // Remove owner_id column
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Reverse department_id addition
        Schema::table('assistants', function (Blueprint $table) {
            $table->dropForeign(['department_id']);
            $table->dropColumn('department_id');
        });

        // Reverse owner_id removal
        Schema::table('documents', function (Blueprint $table) {
            $table->foreignId('owner_id')->nullable()->constrained('users')->onDelete('cascade');
        });
    }
};
