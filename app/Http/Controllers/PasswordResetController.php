<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PasswordResetController extends Controller
{
    public function showForgotForm()
    {
        return view('auth.forgot-password');
    }

    public function sendResetLink()
    {
        return view('auth.confirmation');
    }

    public function resetPassword()
    {
        return view('auth.reset-password');
    }
}
