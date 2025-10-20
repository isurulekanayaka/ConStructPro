<?php

namespace App\Http\Controllers;

use App\Models\Project;
use Illuminate\Http\Request;

class InvoiceController extends Controller
{
    public function index($id)
    {
        $project = Project::findOrFail($id);
        return view('pages.invoice.invoive', compact('project'));
    }
}
