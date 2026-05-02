<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $tables = [
            'users', 'academic_years', 'terms', 'class_levels', 'subjects',
            'students', 'staff', 'exams', 'fee_structures', 'fee_payments',
            'announcements', 'timetables', 'student_attendances', 'staff_attendances',
            'exam_results', 'audit_logs',
        ];

        foreach ($tables as $table) {
            if (Schema::hasTable($table) && !Schema::hasColumn($table, 'school_id')) {
                Schema::table($table, function (Blueprint $t) {
                    $t->unsignedBigInteger('school_id')->nullable()->after('id');
                });
            }
        }
    }

    public function down(): void
    {
        $tables = [
            'users', 'academic_years', 'terms', 'class_levels', 'subjects',
            'students', 'staff', 'exams', 'fee_structures', 'fee_payments',
            'announcements', 'timetables', 'student_attendances', 'staff_attendances',
            'exam_results', 'audit_logs',
        ];
        foreach ($tables as $table) {
            if (Schema::hasTable($table) && Schema::hasColumn($table, 'school_id')) {
                Schema::table($table, fn (Blueprint $t) => $t->dropColumn('school_id'));
            }
        }
    }
};
