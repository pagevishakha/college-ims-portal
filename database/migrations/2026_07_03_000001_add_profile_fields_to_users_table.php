<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->enum('role', ['student', 'faculty', 'admin'])->default('student')->after('email');
            $table->string('roll_number')->nullable()->unique()->after('role');
            $table->string('branch')->nullable()->after('roll_number');
            $table->string('year')->nullable()->after('branch');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['role', 'roll_number', 'branch', 'year']);
        });
    }
};
