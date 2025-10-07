<?php

namespace App\Http\Controllers;

use Exception;
use App\Models\User;
use App\Models\Client;
use App\Models\Project;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Models\ProjectMember;
use App\Models\ProjectActivity;
use App\Models\ProjectDocument;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class ProjectController extends Controller
{
    public function index()
    {
        return view('pages.project.project');
    }

    public function create()
    {
        $members = User::whereIn('position', ['quality_supervisor', 'supervisor'])->get();
        $clients = Client::get();
        return view('pages.project.project-create', compact('members', 'clients'));
    }

    public function store(Request $request)
    {
        // 1️⃣ Validate the request
        $request->validate([
            'project_name' => 'required|string|max:255',
            'client_name' => 'required|exists:clients,id',
            'project_type' => 'required|string|max:255',
            'project_location' => 'required|string|max:255',
            'start_date' => 'required|date',
            'finish_date' => 'required|date|after_or_equal:start_date',
            'project_size' => 'nullable|numeric',
            'contract_value' => 'nullable|numeric',
            'members' => 'nullable|array',
            'members.*' => 'exists:users,id',
            'activities' => 'nullable|array',
            'activities.*' => 'string|max:255',
            'documents.*' => 'nullable|file|max:10240', // 10MB max
        ]);

        try {
            DB::beginTransaction(); // Start transaction

            // 2️⃣ Create the project
            $project = Project::create([
                'project_name' => $request->project_name,
                'client_id' => $request->client_name,
                'project_type' => $request->project_type,
                'project_location' => $request->project_location,
                'start_date' => $request->start_date,
                'finish_date' => $request->finish_date,
                'project_size' => $request->project_size,
                'contract_value' => $request->contract_value,
            ]);

            // 3️⃣ Attach members
            if ($request->has('members')) {
                $project->members()->attach($request->members);
            }

            // 4️⃣ Add activities
            if ($request->has('activities')) {
                foreach ($request->activities as $activity) {
                    if (!empty($activity)) {
                        $project->activities()->create(['activity' => $activity]);
                    }
                }
            }

            // 5️⃣ Upload and save documents
            if ($request->hasFile('documents')) {
                foreach ($request->file('documents') as $file) {
                    $originalName = $file->getClientOriginalName();
                    $fileName = Str::uuid() . '_' . $originalName;
                    $path = $file->storeAs('projects/documents', $fileName, 'public');

                    $project->documents()->create([
                        'document_name' => $originalName,
                        'document_path' => $path,
                        'document_type' => $file->extension(),
                    ]);
                }
            }

            DB::commit(); // Commit transaction

            return redirect()->back()->with('success', 'Project created successfully!');
        } catch (Exception $e) {
            DB::rollBack(); // Rollback transaction on error
            Log::error('Project creation failed: ' . $e->getMessage()); // Log the error

            return redirect()->back()->with('error', 'Failed to create project. Please try again.');
        }
    }
}
