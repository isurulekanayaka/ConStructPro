<?php

namespace App\Http\Controllers;

use Exception;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class EmployeeController extends Controller
{
    // Show all employees
    public function index(Request $request)
    {
        $employees = User::query();

        if ($request->filled('search')) {
            $employees->where(function ($q) use ($request) {
                $q->where('f_name', 'like', '%' . $request->search . '%')
                    ->orWhere('l_name', 'like', '%' . $request->search . '%')
                    ->orWhere('email', 'like', '%' . $request->search . '%')
                    ->orWhere('nic', 'like', '%' . $request->search . '%');
            });
        }

        // Handle sorting
        $sort = $request->get('sort', 'desc'); // default: desc
        $employees = $employees->orderBy('f_name', $sort)->paginate(10);

        // ✅ Count employees by position
        $positionCounts = User::select('position', \DB::raw('COUNT(*) as count'))
            ->whereIn('position', ['admin', 'quality_supervisor', 'supervisor'])
            ->groupBy('position')
            ->pluck('count', 'position'); // returns: ['admin' => 5, 'quality_supervisor' => 8, 'supervisor' => 12]

        return view('pages.employee.employee', compact('employees', 'positionCounts'));
    }



    public function create()
    {
        return view('pages.employee.employee-create');
    }

    public function store(Request $request)
    {
        try {
            // ✅ Validate request
            $validated = $request->validate([
                'f_name'            => 'required|string|max:255',
                'l_name'            => 'required|string|max:255',
                'dob'               => 'nullable|date',
                'address'           => 'nullable|string',
                'primary_contact'   => 'required|string|max:20',
                'secondary_contact' => 'nullable|string|max:20',
                'nic'               => 'required|string|max:20|unique:users,nic',
                'nic_address'       => 'nullable|string',
                'hire_date'         => 'nullable|date',
                'position'          => 'required|in:admin,quality_supervisor,supervisor',
                'email'             => 'required|email|unique:users,email',
                'password'          => 'required|string|min:6',
                'profile_img'       => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
                'nic_front_image'   => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
                'nic_back_image'    => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            ]);

            // ✅ Auto-generate emp_id
            $lastUser = User::latest('id')->first();
            $nextNumber = $lastUser ? ((int) str_replace('EMP_', '', $lastUser->emp_id)) + 1 : 1;
            $validated['emp_id'] = 'EMP_' . str_pad($nextNumber, 3, '0', STR_PAD_LEFT);

            // ✅ Handle file uploads
            if ($request->hasFile('profile_img')) {
                $validated['profile_img'] = $request->file('profile_img')->store('uploads/profile', 'public');
            }
            if ($request->hasFile('nic_front_image')) {
                $validated['nic_front_image'] = $request->file('nic_front_image')->store('uploads/nic', 'public');
            }
            if ($request->hasFile('nic_back_image')) {
                $validated['nic_back_image'] = $request->file('nic_back_image')->store('uploads/nic', 'public');
            }

            // ✅ Hash password
            $validated['password'] = Hash::make($validated['password']);

            // ✅ Create user
            $user = User::create($validated);

            return redirect()->back()->with('success', 'User created successfully!');
        } catch (Exception $e) {
            Log::error('User creation failed: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Something went wrong while creating the user.');
        }
    }

    public function view($id)
    {
        try {
            $employee = User::findOrFail($id); // throws ModelNotFoundException if not found

            return view('pages.employee.employee-view', compact('employee'));
        } catch (Exception $e) {
            // Catch any other unexpected errors
            return redirect()->route('employees')
                ->with('error', 'Something went wrong. Please try again.');
        }
    }

    public function update(Request $request)
    {
        try {
            $id = $request->input('id');
            $employee = User::findOrFail($id);

            // ✅ Validate inputs
            $validated = $request->validate([
                'f_name' => 'required|string|max:255',
                'l_name' => 'required|string|max:255',
                'dob' => 'nullable|date',
                'address' => 'nullable|string',
                'primary_contact' => 'nullable|string|max:20',
                'secondary_contact' => 'nullable|string|max:20',
                'nic' => 'nullable|string|max:20',
                'nic_address' => 'nullable|string',
                'hire_date' => 'nullable|date',
                'position' => 'nullable|string',
                'email' => 'nullable|email',
                'profile_img' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
                'nic_front_image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
                'nic_back_image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            ]);

            // ✅ Update only if a new profile image is uploaded
            if ($request->hasFile('profile_img')) {
                if ($employee->profile_img && Storage::disk('public')->exists($employee->profile_img)) {
                    Storage::disk('public')->delete($employee->profile_img);
                }
                $validated['profile_img'] = $request->file('profile_img')->store('uploads/profile', 'public');
            }

            // ✅ Update NIC front
            if ($request->hasFile('nic_front_image')) {
                if ($employee->nic_front_image && Storage::disk('public')->exists($employee->nic_front_image)) {
                    Storage::disk('public')->delete($employee->nic_front_image);
                }
                $validated['nic_front_image'] = $request->file('nic_front_image')->store('uploads/nic', 'public');
            }

            // ✅ Update NIC back
            if ($request->hasFile('nic_back_image')) {
                if ($employee->nic_back_image && Storage::disk('public')->exists($employee->nic_back_image)) {
                    Storage::disk('public')->delete($employee->nic_back_image);
                }
                $validated['nic_back_image'] = $request->file('nic_back_image')->store('uploads/nic', 'public');
            }

            // ✅ Update employee with validated + new file paths
            $employee->update($validated);

            return redirect()->back()->with('success', 'Employee updated successfully!');
        } catch (Exception $e) {
            Log::error('Employee update failed: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Something went wrong while updating employee. Please try again.');
        }
    }

    public function delete($id)
    {
        try {
            $employee = User::findOrFail($id);
            $employee->delete();

            return redirect()->route('employees') // change to your listing route
                ->with('success', 'Employee deleted successfully.');
        } catch (Exception $e) {
            return redirect()->route('employees')
                ->with('error', 'Something went wrong. Please try again.');
        }
    }
}
