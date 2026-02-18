<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Teacher;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;

class TeacherRegisterController extends Controller
{
    public function __construct()
    {
        $this->middleware('guest:teacher');
    }

    public function create()
    {
        return view('auth.teacher-register');
    }

    public function store(Request $request)
    {
        $request->validate([
            'first_name' => ['required', 'string', 'max:255'],
            'last_name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:teachers'],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
            'phone' => ['nullable', 'string', 'max:20'],
            'departement' => ['nullable', 'string', 'max:255'],
        ]);

        $teacher = Teacher::create([
            'first_name' => $request->first_name,
            'last_name' => $request->last_name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'phone' => $request->phone,
            'departement' => $request->departement,
        ]);

        Auth::guard('teacher')->login($teacher);

        return redirect()->route('teacher.dashboard')->with('success', 'Registration successful! Welcome to ACFI.');
    }
}
