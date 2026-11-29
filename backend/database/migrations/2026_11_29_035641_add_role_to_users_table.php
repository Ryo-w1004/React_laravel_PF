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
        Schema::table('users', function (Blueprint $table) {
            //管制or隊員
            //在籍or休止・退職/謹慎処分中
            $table->enum('role', ['admin', 'guard'])->default('guard');
            $table->enum('employee_status', ['active', 'inactive','suspended'])->default('active');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('role','employee_status');
        });
    }
};
