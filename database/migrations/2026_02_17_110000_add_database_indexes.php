<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Add indexes to improve query performance
        
        // Students table indexes
        try {
            Schema::table('students', function (Blueprint $table) {
                $table->index('email');
            });
        } catch (\Exception $e) {
            // Index might already exist
        }

        try {
            Schema::table('students', function (Blueprint $table) {
                $table->index('student_number');
            });
        } catch (\Exception $e) {
            // Index might already exist
        }

        // Courses table indexes
        try {
            Schema::table('courses', function (Blueprint $table) {
                $table->index('course_code');
            });
        } catch (\Exception $e) {
            // Index might already exist
        }

        // Enrollments table indexes
        try {
            Schema::table('enrollments', function (Blueprint $table) {
                $table->index('student_id');
            });
        } catch (\Exception $e) {
            // Index might already exist
        }

        try {
            Schema::table('enrollments', function (Blueprint $table) {
                $table->index('course_id');
            });
        } catch (\Exception $e) {
            // Index might already exist
        }

        // Users table indexes
        try {
            Schema::table('users', function (Blueprint $table) {
                $table->index('email');
            });
        } catch (\Exception $e) {
            // Index might already exist
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Migration is safe without rollback for indexes
    }
};
