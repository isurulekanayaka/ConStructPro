<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class EmployeeController extends Controller
{
        // Show all employees
    public function index()
    {
        return view('pages.employee');
    }

    public function create()
    {
        return view('pages.employee-create');
    }
}
