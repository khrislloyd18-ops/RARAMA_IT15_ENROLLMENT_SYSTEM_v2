<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('students', function (Blueprint $table) {
            if (!Schema::hasColumn('students', 'program_type')) {
                $table->enum('program_type', [
                    'nursing',
                    'midwifery',
                    'business_admin',
                    'elementary_ed',
                    'secondary_ed',
                    'technology_livelihood'
                ])->nullable()->after('email');
            }
            
            if (!Schema::hasColumn('students', 'year_level')) {
                $table->integer('year_level')->nullable()->default(1)->after('program_type');
            }
        });
    }

    public function down(): void
    {
        Schema::table('students', function (Blueprint $table) {
            $table->dropColumn(['program_type', 'year_level']);
        });
    }
};