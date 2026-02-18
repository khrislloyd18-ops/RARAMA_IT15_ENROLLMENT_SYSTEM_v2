<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Fix any plain-text passwords that aren't hashed with Bcrypt
        $students = DB::table('students')->get();
        
        foreach ($students as $student) {
            if ($student->password && !str_starts_with($student->password, '$2y$')) {
                // Password is not hashed with Bcrypt, hash it now
                DB::table('students')
                    ->where('id', $student->id)
                    ->update(['password' => Hash::make($student->password)]);
            }
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Cannot reverse password hashing
    }
};
