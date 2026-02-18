<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class LoginController extends Controller
{
    protected $redirectTo = '/dashboard';

    public function showLoginForm()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'login' => 'required|string',
            'password' => 'required|string',
        ]);

        $login = $request->login;
        $password = $request->password;

        // Check if input is email
        if (filter_var($login, FILTER_VALIDATE_EMAIL)) {
            // Email login
            if (Auth::attempt(['email' => $login, 'password' => $password], $request->filled('remember'))) {
                return redirect()->intended($this->redirectTo)->with('success', 'Welcome back!');
            }
        } else {
            // Student number login
            $student = Student::where('student_number', $login)->first();
            
            if ($student) {
                // Found student, try to login with their email
                if (Auth::attempt(['email' => $student->email, 'password' => $password], $request->filled('remember'))) {
                    return redirect()->intended($this->redirectTo)->with('success', 'Welcome back!');
                } else {
                    // Password is wrong for this student
                    throw ValidationException::withMessages([
                        'login' => ['The password is incorrect for this student number.'],
                    ]);
                }
            } else {
                // Student number not found
                throw ValidationException::withMessages([
                    'login' => ['This student number does not exist in our records.'],
                ]);
            }
        }

        // If we get here, login failed
        throw ValidationException::withMessages([
            'login' => [trans('auth.failed')],
        ]);
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/')->with('success', 'You have been logged out.');
    }
}