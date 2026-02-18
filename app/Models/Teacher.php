<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Hash;

class Teacher extends Authenticatable
{
    use Notifiable;

    protected $table = 'teachers';

    protected $fillable = [
        'employee_number',
        'first_name',
        'last_name',
        'email',
        'password',
        'department',
        'specialization',
        'hire_date',
        'status',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'hire_date' => 'date',
    ];

    /**
     * Automatically hash password when set
     */
    public function setPasswordAttribute($value)
    {
        $this->attributes['password'] = Hash::make($value);
    }

    /**
     * Get the teacher's full name
     */
    public function getFullNameAttribute(): string
    {
        return "{$this->first_name} {$this->last_name}";
    }

    /**
     * Get the courses taught by the teacher
     */
    public function courses()
    {
        return $this->hasMany(Course::class, 'teacher_id');
    }

    /**
     * Get pending enrollment requests for teacher's courses
     */
    public function pendingRequests()
    {
        return EnrollmentRequest::whereHas('course', function ($query) {
            $query->where('teacher_id', $this->id);
        })->where('status', 'pending');
    }

    /**
     * Get approved enrollment requests for teacher's courses
     */
    public function approvedRequests()
    {
        return EnrollmentRequest::whereHas('course', function ($query) {
            $query->where('teacher_id', $this->id);
        })->where('status', 'approved');
    }

    /**
     * Get all enrollment requests for teacher's courses
     */
    public function allEnrollmentRequests()
    {
        return EnrollmentRequest::whereHas('course', function ($query) {
            $query->where('teacher_id', $this->id);
        });
    }

    /**
     * Check if teacher is active
     */
    public function isActive(): bool
    {
        return $this->status === 'active';
    }

    /**
     * Scope a query to only include active teachers
     */
    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    /**
     * Get total students across all teacher's courses
     */
    public function getTotalStudentsAttribute()
    {
        return $this->courses()->withCount('students')->get()->sum('students_count');
    }

    /**
     * Get total capacity across all teacher's courses
     */
    public function getTotalCapacityAttribute()
    {
        return $this->courses()->sum('capacity');
    }

    /**
     * Get available slots across all teacher's courses
     */
    public function getAvailableSlotsAttribute()
    {
        return $this->total_capacity - $this->total_students;
    }
}