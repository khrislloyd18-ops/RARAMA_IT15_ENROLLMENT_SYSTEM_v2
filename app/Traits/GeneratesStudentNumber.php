<?php

namespace App\Traits;

use App\Models\Student;

trait GeneratesStudentNumber
{
    /**
     * Generate a unique 6-digit student number between 140000-190000
     *
     * @return string
     */
    protected function generateUniqueStudentNumber()
    {
        $min = 140000;
        $max = 190000;
        $maxAttempts = 100;
        
        for ($attempt = 1; $attempt <= $maxAttempts; $attempt++) {
            $studentNumber = rand($min, $max);
            
            if (!Student::where('student_number', $studentNumber)->exists()) {
                return (string) $studentNumber;
            }
        }
        
        return $this->generateSequentialStudentNumber($min, $max);
    }
    
    /**
     * Generate sequential student number as fallback
     *
     * @param int $min
     * @param int $max
     * @return string
     */
    protected function generateSequentialStudentNumber($min, $max)
    {
        $existingNumbers = Student::pluck('student_number')->toArray();
        
        for ($i = $min; $i <= $max; $i++) {
            if (!in_array((string)$i, $existingNumbers)) {
                return (string)$i;
            }
        }
        
        throw new \Exception('No available student numbers in range 140000-190000. Please expand the range.');
    }
    
    /**
     * Check if student number is within valid range
     *
     * @param string $studentNumber
     * @return bool
     */
    protected function isValidStudentNumber($studentNumber)
    {
        $number = (int) $studentNumber;
        return $number >= 140000 && $number <= 190000 && strlen($studentNumber) === 6;
    }
}