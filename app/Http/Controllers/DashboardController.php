<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Project;
use App\Models\Equipment;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        switch ($user->position) {
            case 'admin':
                return redirect()->route('admin.dashboard');
            case 'quality_supervisor':
                return redirect()->route('quality_supervisor.dashboard');
            case 'supervisor':
                return redirect()->route('supervisor.dashboard');
            case 'client':
                return redirect()->route('user.dashboard');
            default:
                return redirect()->route('')->with('error', 'Unauthorized access');
        }
    }

    public function admin()
    {
        $projectCount = Project::count();
        $contract = Project::sum('contract_value');
        $actual = Project::sum('actual_value');
        $revenue = $contract - $actual;

        $adminCount = User::where('position', 'admin')->count();
        $supervisorCount = User::where('position', 'supervisor')->count();
        $qualitySupervisorCount = User::where('position', 'quality_supervisor')->count();
        $clientCount = User::where('position', 'client')->count();

        // Count by each condition
        $excellentCount = Equipment::where('equipment_condition', 'Excellent')->count();
        $goodCount      = Equipment::where('equipment_condition', 'Good')->count();
        $poorCount      = Equipment::where('equipment_condition', 'Poor')->count();
        $brokenCount    = Equipment::where('equipment_condition', 'Broken')->count();
        return view('pages.dashboard.admin', compact(
            'projectCount',
            'contract',
            'actual',
            'revenue',
            'adminCount',
            'supervisorCount',
            'qualitySupervisorCount',
            'clientCount',
            'excellentCount',
            'goodCount',
            'poorCount',
            'brokenCount'
        ));
    }

    public function qualitySupervisor()
    {
        $employee = auth()->user()->employee;

        // Get projects assigned to this employee
        $projects = $employee->projects;

        // Calculate metrics based on these projects
        $projectCount = $projects->count();
        $contract = $projects->sum('contract_value');
        $actual = $projects->sum('actual_value');
        $revenue = $contract - $actual;

        return view('pages.dashboard.quality_supervisor', compact(
            'projectCount',
            'contract',
            'actual',
            'revenue'
        ));
    }

    public function supervisor()
    {
        $employee = auth()->user()->employee;

        // Get projects assigned to this employee
        $projects = $employee->projects;

        // Calculate metrics based on these projects
        $projectCount = $projects->count();
        $contract = $projects->sum('contract_value');
        $actual = $projects->sum('actual_value');
        $revenue = $contract - $actual;

        $complete = $projects->where('status', 'complete')->count();
        $ongoing  = $projects->where('status', 'ongoing')->count();
        $overdue  = $projects->where('status', 'overdue')->count();

        // Count by each condition
        $excellentCount = Equipment::where('equipment_condition', 'Excellent')->count();
        $goodCount      = Equipment::where('equipment_condition', 'Good')->count();
        $poorCount      = Equipment::where('equipment_condition', 'Poor')->count();
        $brokenCount    = Equipment::where('equipment_condition', 'Broken')->count();

        return view('pages.dashboard.supervisor', compact(
            'projectCount',
            'contract',
            'actual',
            'revenue',
            'complete',
            'ongoing',
            'overdue',
            'excellentCount',
            'goodCount',
            'poorCount',
            'brokenCount',
        ));
    }
}
