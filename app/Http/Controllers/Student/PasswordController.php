<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class PasswordController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:student');
    }

    public function edit()
    {
        $student = Auth::guard('student')->user();
        return view('student.change-password', compact('student'));
    }

    public function update(Request $request)
    {
        $student = Auth::guard('student')->user();

        $request->validate([
            'current_password' => ['required', 'string'],
            'new_password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        if (!Hash::check($request->current_password, $student->password)) {
            return back()->withErrors([
                'current_password' => 'The current password is incorrect.'
            ])->withInput($request->except('current_password', 'new_password', 'new_password_confirmation'));
        }

        $student->password = Hash::make($request->new_password);
        $student->save();

        return redirect()->route('student.dashboard')
            ->with('success', 'Your password has been changed successfully!');
    }
}