<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginChoiceController;
use App\Http\Controllers\Auth\StudentLoginController;
use App\Http\Controllers\Auth\TeacherLoginController;
use App\Http\Controllers\Auth\AdminLoginController;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\Auth\ForgotPasswordController;
use App\Http\Controllers\Auth\ResetPasswordController;
use App\Http\Controllers\Student\DashboardController as StudentDashboard;
use App\Http\Controllers\Student\EnrollmentRequestController;
use App\Http\Controllers\Student\PasswordController as StudentPasswordController;
use App\Http\Controllers\Teacher\DashboardController as TeacherDashboard;
use App\Http\Controllers\Teacher\CourseController as TeacherCourseController;
use App\Http\Controllers\Teacher\EnrollmentApprovalController;
use App\Http\Controllers\Teacher\StudentManagementController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboard;
use App\Http\Controllers\PublicCourseController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\EnrollmentController;

/*
|--------------------------------------------------------------------------
| Public Routes
|--------------------------------------------------------------------------
*/
Route::get('/', function () {
    return view('welcome');
})->name('home');

/*
|--------------------------------------------------------------------------
| Public Course Routes (Viewable by everyone)
|--------------------------------------------------------------------------
*/
Route::get('/courses', [PublicCourseController::class, 'index'])->name('courses.index');
Route::get('/courses/{course}', [PublicCourseController::class, 'show'])->name('courses.show');

/*
|--------------------------------------------------------------------------
| Student Public Routes (Viewable by everyone)
|--------------------------------------------------------------------------
*/
Route::get('/students', [StudentController::class, 'index'])->name('students.index');
Route::get('/students/{student}', [StudentController::class, 'show'])->name('students.show');

/*
|--------------------------------------------------------------------------
| Login Choice Page
|--------------------------------------------------------------------------
*/
Route::get('/login', [LoginChoiceController::class, 'showChoice'])->name('login.choice');

/*
|--------------------------------------------------------------------------
| Registration Routes
|--------------------------------------------------------------------------
*/
Route::get('/register', [RegisteredUserController::class, 'create'])->name('register');
Route::post('/register', [RegisteredUserController::class, 'store']);

/*
|--------------------------------------------------------------------------
| Password Reset Routes (For all users)
|--------------------------------------------------------------------------
*/
Route::get('/forgot-password', [ForgotPasswordController::class, 'showLinkRequestForm'])
    ->middleware('guest')
    ->name('password.request');

Route::post('/forgot-password', [ForgotPasswordController::class, 'sendResetLinkEmail'])
    ->middleware('guest')
    ->name('password.email');

Route::get('/reset-password/{token}', [ResetPasswordController::class, 'showResetForm'])
    ->middleware('guest')
    ->name('password.reset');

Route::post('/reset-password', [ResetPasswordController::class, 'reset'])
    ->middleware('guest')
    ->name('password.update');

/*
|--------------------------------------------------------------------------
| STUDENT AUTHENTICATION ROUTES
|--------------------------------------------------------------------------
*/
Route::prefix('student')->name('student.')->group(function () {
    // Guest routes (no login required)
    Route::get('/login', [StudentLoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [StudentLoginController::class, 'login']);
    
    // Protected routes (require student login)
    Route::middleware(['auth:student'])->group(function () {
        // Dashboard
        Route::get('/dashboard', [StudentDashboard::class, 'index'])->name('dashboard');
        
        // Course browsing and enrollment requests
        Route::get('/available-courses', [EnrollmentRequestController::class, 'availableCourses'])->name('courses.available');
        Route::post('/enrollment-request', [EnrollmentRequestController::class, 'requestEnrollment'])->name('enrollment.request');
        Route::get('/my-enrollments', [EnrollmentRequestController::class, 'myEnrollments'])->name('enrollments');
        Route::delete('/enrollment-request/{enrollmentRequest}', [EnrollmentRequestController::class, 'cancelRequest'])->name('enrollment.cancel');
        
        // Password Change Routes
        Route::get('/change-password', [StudentPasswordController::class, 'edit'])->name('password.edit');
        Route::put('/change-password', [StudentPasswordController::class, 'update'])->name('password.update');
        
        // Logout
        Route::post('/logout', [StudentLoginController::class, 'logout'])->name('logout');
    });
});

/*
|--------------------------------------------------------------------------
| TEACHER AUTHENTICATION ROUTES - FIXED VERSION
|--------------------------------------------------------------------------
*/
Route::prefix('teacher')->name('teacher.')->group(function () {
    // Guest routes (no middleware)
    Route::get('/login', [TeacherLoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [TeacherLoginController::class, 'login']);
    
    // Protected routes (require teacher login)
    Route::middleware(['auth:teacher'])->group(function () {
        // Dashboard - MUST BE FIRST
        Route::get('/dashboard', [TeacherDashboard::class, 'index'])->name('dashboard');
        
        // Course Management
        Route::get('/courses', [TeacherCourseController::class, 'index'])->name('courses.index');
        Route::get('/courses/create', [TeacherCourseController::class, 'create'])->name('courses.create');
        Route::post('/courses', [TeacherCourseController::class, 'store'])->name('courses.store');
        Route::get('/courses/{course}', [TeacherCourseController::class, 'show'])->name('courses.show');
        Route::get('/courses/{course}/edit', [TeacherCourseController::class, 'edit'])->name('courses.edit');
        Route::put('/courses/{course}', [TeacherCourseController::class, 'update'])->name('courses.update');
        Route::delete('/courses/{course}', [TeacherCourseController::class, 'destroy'])->name('courses.destroy');
        
        // Student removal from courses
        Route::delete('/courses/{course}/remove-student/{student}', 
                    [TeacherCourseController::class, 'removeStudent'])
                    ->name('courses.remove-student');
        
        // Enrollment Approval
        Route::get('/pending-requests', [EnrollmentApprovalController::class, 'pendingRequests'])->name('enrollment.pending');
        Route::put('/enrollment-approve/{enrollmentRequest}', [EnrollmentApprovalController::class, 'approveRequest'])->name('enrollment.approve');
        Route::put('/enrollment-reject/{enrollmentRequest}', [EnrollmentApprovalController::class, 'rejectRequest'])->name('enrollment.reject');
        Route::get('/processed-requests', [EnrollmentApprovalController::class, 'processedRequests'])->name('enrollment.processed');
        
        // Student Management (Teachers can update year levels)
        Route::get('/students', [StudentManagementController::class, 'index'])->name('students.index');
        Route::get('/students/{student}/edit-year', [StudentManagementController::class, 'editYearLevel'])->name('students.edit-year');
        Route::put('/students/{student}/year-level', [StudentManagementController::class, 'updateYearLevel'])->name('students.update-year');
        Route::post('/students/bulk-update-year', [StudentManagementController::class, 'bulkUpdateYearLevel'])->name('students.bulk-update-year');
        Route::get('/students/program/{program}', [StudentManagementController::class, 'byProgram'])->name('students.by-program');
        
        // Logout
        Route::post('/logout', [TeacherLoginController::class, 'logout'])->name('logout');
    });
});

/*
|--------------------------------------------------------------------------
| ADMIN AUTHENTICATION ROUTES
|--------------------------------------------------------------------------
*/
Route::prefix('admin')->name('admin.')->middleware(['auth:admin'])->group(function () {
    Route::get('/dashboard', [AdminDashboard::class, 'index'])->name('dashboard');
    Route::post('/logout', [AdminLoginController::class, 'logout'])->name('logout');
});

/*
|--------------------------------------------------------------------------
| Enrollment Routes (Protected)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth'])->group(function () {
    Route::get('/enrollments', [EnrollmentController::class, 'index'])->name('enrollments.index');
    Route::get('/enrollments/create', [EnrollmentController::class, 'create'])->name('enrollments.create');
    Route::post('/enrollments', [EnrollmentController::class, 'store'])->name('enrollments.store');
    Route::delete('/enrollments/{student}/{course}', [EnrollmentController::class, 'destroy'])->name('enrollments.destroy');
});

// Debug route (remove after testing)
Route::get('/debug-teacher', function() {
    if (Auth::guard('teacher')->check()) {
        $teacher = Auth::guard('teacher')->user();
        return "✅ Teacher is logged in: " . $teacher->email . "<br>ID: " . $teacher->id;
    } else {
        return "❌ No teacher logged in";
    }
});

// Fallback route
Route::fallback(function () {
    return redirect()->route('home');
});