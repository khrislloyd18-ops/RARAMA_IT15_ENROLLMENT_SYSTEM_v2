<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('courses', function (Blueprint $table) {
            if (!Schema::hasColumn('courses', 'program_type')) {
                $table->enum('program_type', [
                    'nursing',
                    'midwifery',
                    'business_admin',
                    'elementary_ed',
                    'secondary_ed',
                    'technology_livelihood'
                ])->nullable()->after('description');
            }
            
            if (!Schema::hasColumn('courses', 'specialization')) {
                $table->string('specialization')->nullable()->after('program_type');
            }
            
            if (!Schema::hasColumn('courses', 'year_level')) {
                $table->integer('year_level')->nullable()->after('specialization');
            }
            
            if (!Schema::hasColumn('courses', 'semester')) {
                $table->enum('semester', ['1st', '2nd', 'summer'])->nullable()->after('year_level');
            }
        });
    }

    public function down(): void
    {
        Schema::table('courses', function (Blueprint $table) {
            $table->dropColumn(['program_type', 'specialization', 'year_level', 'semester']);
        });
    }
};