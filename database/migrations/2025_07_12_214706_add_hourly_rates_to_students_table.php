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
        Schema::table('students', function (Blueprint $table) {
            $table->decimal('teacher_hourly_rate', 8, 2)->nullable()->after('teacher');
            $table->decimal('student_hourly_rate', 8, 2)->nullable()->after('teacher_hourly_rate');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('students', function (Blueprint $table) {
            $table->dropColumn(['teacher_hourly_rate', 'student_hourly_rate']);
        });
    }
};
