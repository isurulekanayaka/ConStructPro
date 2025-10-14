<?php

namespace App\Http\Controllers;

use App\Models\Project;
use Illuminate\Http\Request;

class QuantitationController extends Controller
{
    public function index(Request $request)
    {
        $projects = Project::get();
        return view('pages.quantitation.quantitation', compact('projects'));
    }

    public function view($id)
    {
        $project = Project::findOrFail($id);
        return view('pages.quantitation.quantitation-view',compact('project'));
    }
}
