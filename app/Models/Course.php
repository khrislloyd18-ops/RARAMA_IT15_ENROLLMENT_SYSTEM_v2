<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Course extends Model
{
    use HasFactory;

    protected $fillable = [
        'course_code',
        'course_name',
        'capacity',
        'description',
        'teacher_id',
        'status',
        'program_type',
        'specialization',
        'year_level',
        'semester',
    ];

    protected $casts = [
        'capacity' => 'integer',
        'year_level' => 'integer',
    ];

    /**
     * Get the program type display name
     */
    public function getProgramTypeDisplayAttribute()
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
     * Check if program requires specialization
     */
    public function requiresSpecialization()
    {
        return !in_array($this->program_type, ['nursing', 'midwifery']);
    }

    /**
     * Get all available programs with their specializations
     */
    public static function getPrograms()
    {
        return [
            'nursing' => [
                'name' => 'Bachelor of Science in Nursing',
                'requires_specialization' => false,
                'specializations' => []
            ],
            'midwifery' => [
                'name' => 'Bachelor of Science in Midwifery',
                'requires_specialization' => false,
                'specializations' => []
            ],
            'business_admin' => [
                'name' => 'BS in Business Administration',
                'requires_specialization' => true,
                'specializations' => [
                    'Financial Management',
                    'Marketing Management',
                    'Human Resource Management',
                    'Operations Management'
                ]
            ],
            'elementary_ed' => [
                'name' => 'Bachelor of Elementary Education',
                'requires_specialization' => true,
                'specializations' => [
                    'Generalist',
                    'Special Education',
                    'Early Childhood Education'
                ]
            ],
            'secondary_ed' => [
                'name' => 'Bachelor of Secondary Education',
                'requires_specialization' => true,
                'specializations' => [
                    'Science - Biology',
                    'Science - Chemistry',
                    'Science - Physics',
                    'Social Studies',
                    'Mathematics',
                    'English',
                    'Filipino'
                ]
            ],
            'technology_livelihood' => [
                'name' => 'Bachelor of Technology and Livelihood Education',
                'requires_specialization' => true,
                'specializations' => [
                    'Home Economics',
                    'Industrial Arts',
                    'Information and Communication Technology',
                    'Agri-Fishery Arts'
                ]
            ],
        ];
    }

    public function teacher()
    {
        return $this->belongsTo(Teacher::class);
    }

    public function students()
    {
        return $this->belongsToMany(Student::class, 'enrollments')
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

    public function hasAvailableSlot()
    {
        return $this->students()->count() < $this->capacity;
    }

    public function availableSlots()
    {
        return max(0, $this->capacity - $this->students()->count());
    }

    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    public function scopeByProgram($query, $programType)
    {
        return $query->where('program_type', $programType);
    }

    public function scopeBySpecialization($query, $specialization)
    {
        return $query->where('specialization', $specialization);
    }
}