<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EnrollmentRequest extends Model
{
    use HasFactory;

    protected $fillable = [
        'student_id',
        'course_id',
        'status',
        'notes',
        'approved_at',
        'processed_by',
    ];

    protected $casts = [
        'approved_at' => 'datetime',
    ];

    /**
     * Get the student that made the request
     */
    public function student()
    {
        return $this->belongsTo(Student::class);
    }

    /**
     * Get the course being requested
     */
    public function course()
    {
        return $this->belongsTo(Course::class);
    }

    /**
     * Get the teacher/admin who processed the request
     */
    public function processor()
    {
        return $this->belongsTo(Teacher::class, 'processed_by');
    }
}