<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class LoginChoiceController extends Controller
{
    public function showChoice()
    {
        return view('auth.login-choice');
    }
}