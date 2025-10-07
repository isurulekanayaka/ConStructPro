<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SettingController extends Controller
{
    public function index()
    {
        $user = Auth::user(); // Get the currently logged-in user
        return view('pages.setting.setting', compact('user'));
    }

    public function support()
    {
        return view('pages.support.support');
    }
}
