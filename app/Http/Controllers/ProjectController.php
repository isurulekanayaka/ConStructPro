<?php

namespace App\Http\Controllers;

use Exception;
use App\Models\User;
use App\Models\Client;
use App\Models\Employee;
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
    public function index(Request $request)
    {
        $searchComplete = $request->input('complete_search');
        $searchOngoing  = $request->input('ongoing_search');
        $searchOverdue  = $request->input('overdue_search');

        $sort = $request->input('sort', 'desc'); // default descending

        // Completed projects
        $completes = Project::where('status', 'complete')
            ->when($searchComplete, function ($query, $searchComplete) {
                $query->where('project_name', 'like', "%{$searchComplete}%");
            })
            ->orderBy('created_at', $sort)
            ->take(5)
            ->get();

        // Ongoing projects
        $ongoing = Project::where('status', 'ongoing')
            ->when($searchOngoing, function ($query, $searchOngoing) {
                $query->where('project_name', 'like', "%{$searchOngoing}%");
            })
            ->orderBy('created_at', $sort)
            ->take(5)
            ->get();

        // Overdue projects
        $overdue = Project::where('status', 'overdue')
            ->when($searchOverdue, function ($query, $searchOverdue) {
                $query->where('project_name', 'like', "%{$searchOverdue}%");
            })
            ->orderBy('created_at', $sort)
            ->take(5)
            ->get();

        return view('pages.project.project', compact('completes', 'ongoing', 'overdue', 'sort', 'searchComplete', 'searchOngoing', 'searchOverdue'));
    }

    public function create()
    {
        $members = User::whereIn('position', ['quality_supervisor', 'supervisor'])->get();
        $clients = Client::get();
        return view('pages.project.project-create', compact('members', 'clients'));
    }

    public function store(Request $request)
    {
        // dd($request);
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
            'members.*' => 'exists:employees,id',
            'activities' => 'nullable|array',
            'activities.*' => 'string|max:255',
            'documents.*' => 'nullable|file',
        ]);

        try {
            DB::beginTransaction(); // Start transaction

            // Get the last project
            $lastProject = Project::orderBy('id', 'desc')->first();

            if ($lastProject) {
                // Extract numeric part and increment
                $number = (int) str_replace('P', '', $lastProject->project_id) + 1;
                $projectId = 'P' . str_pad($number, 4, '0', STR_PAD_LEFT); // P0002, P0003...
            } else {
                // First project
                $projectId = 'P0001';
            }

            // Create project
            $project = Project::create([
                'project_id' => $projectId,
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
                        'document_name'     => $originalName,
                        'document_path'     => $path,
                        'document_type'     => $file->extension(),
                        'document_category' => 'plan',
                        'created_by'        => auth()->user()->employee->id,
                    ]);
                }
            }

            DB::commit(); // Commit transaction

            return redirect()->back()->with('success', 'Project created successfully!');
        } catch (Exception $e) {
            // dd($e);
            DB::rollBack(); // Rollback transaction on error
            Log::error('Project creation failed: ' . $e->getMessage()); // Log the error

            return redirect()->back()->with('error', 'Failed to create project. Please try again.');
        }
    }

    public function view($id)
    {
        // Find the project by ID or throw a 404 error if not found
        $project = Project::findOrFail($id);

        // Return the view and pass the project data
        return view('pages.project.project-view', compact('project'));
    }

    public function plan($id)
    {
        // Find the project by ID or throw a 404 error if not found
        $project = Project::findOrFail($id);

        // Return the view and pass the project data
        return view('pages.project.project-plan', compact('project'));
    }

    public function uploadEstimate(Request $request, $id){}

}
