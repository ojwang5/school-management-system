<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('students', function (Blueprint $table) {
            $table->id();
            $table->string('student_id')->unique();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('first_name');
            $table->string('last_name');
            $table->string('middle_name')->nullable();
            $table->date('date_of_birth');
            $table->enum('gender', ['male', 'female']);
            $table->string('nationality')->default('Ugandan');
            $table->string('religion')->nullable();
            $table->string('blood_group')->nullable();
            $table->text('address')->nullable();
            $table->string('photo')->nullable();
            $table->string('guardian_name');
            $table->string('guardian_phone');
            $table->string('guardian_email')->nullable();
            $table->enum('guardian_relationship', ['father', 'mother', 'uncle', 'aunt', 'sibling', 'other'])->default('father');
            $table->text('medical_conditions')->nullable();
            $table->date('admission_date');
            $table->enum('status', ['active', 'graduated', 'transferred', 'suspended', 'withdrawn'])->default('active');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('students');
    }
};
