<?php

namespace App\Http\Controllers;

use Exception;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Hash;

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

        return view('pages.employee.employee', compact('employees'));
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
}
