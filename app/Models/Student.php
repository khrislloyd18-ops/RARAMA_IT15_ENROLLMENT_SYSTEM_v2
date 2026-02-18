<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use App\Traits\GeneratesStudentNumber;

class Student extends Authenticatable
{
    use Notifiable, GeneratesStudentNumber;

    protected $table = 'students';

    protected $fillable = [
        'student_number',
        'first_name',
        'last_name',
        'email',
        'password',
        'program_type',
        'year_level',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
        'year_level' => 'integer',
    ];

    /**
     * Boot the model - auto-generate student number
     */
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($student) {
            if (empty($student->student_number)) {
                $student->student_number = $student->generateUniqueStudentNumber();
            }
        });
    }

    /**
     * Get the program display name
     */
    public function getProgramDisplayAttribute()
    {
        $programs = [
            'nursing' => 'Bachelor of Science in Nursing',
            'midwifery' => 'Bachelor of Science in Midwifery',
            'business_admin' => 'BS in Business Administration',
            'elementary_ed' => 'Bachelor of Elementary Education',
            'secondary_ed' => 'Bachelor of Secondary Education',
            'technology_livelihood' => 'Bachelor of Technology and Livelihood Education',
        ];

        return $programs[$this->program_type] ?? $this->program_type;
    }

    /**
     * Get year level display
     */
    public function getYearLevelDisplayAttribute()
    {
        $levels = [
            1 => '1st Year',
            2 => '2nd Year', 
            3 => '3rd Year',
            4 => '4th Year',
        ];

        return $levels[$this->year_level] ?? 'Not Set';
    }

    /**
     * Get all available programs for registration
     */
    public static function getAvailablePrograms()
    {
        return [
            'nursing' => 'Bachelor of Science in Nursing',
            'midwifery' => 'Bachelor of Science in Midwifery',
            'business_admin' => 'BS in Business Administration',
            'elementary_ed' => 'Bachelor of Elementary Education',
            'secondary_ed' => 'Bachelor of Secondary Education',
            'technology_livelihood' => 'Bachelor of Technology and Livelihood Education',
        ];
    }

    public function getFullNameAttribute(): string
    {
        return "{$this->first_name} {$this->last_name}";
    }

    public function courses()
    {
        return $this->belongsToMany(Course::class, 'enrollments')
                    ->withTimestamps()
                    ->withPivot('created_at');
    }

    public function enrollmentRequests()
    {
        return $this->hasMany(EnrollmentRequest::class);
    }

    public function pendingRequests()
    {
        return $this->enrollmentRequests()->where('status', 'pending');
    }
}