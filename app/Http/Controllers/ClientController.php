<?php

namespace App\Http\Controllers;

use Exception;
use App\Models\Client;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class ClientController extends Controller
{
    public function index(Request $request)
    {
        $clients = Client::query();

        if ($request->filled('search')) {
            $clients->where(function ($q) use ($request) {
                $q->where('f_name', 'like', '%' . $request->search . '%')
                    ->orWhere('l_name', 'like', '%' . $request->search . '%')
                    ->orWhere('email', 'like', '%' . $request->search . '%')
                    ->orWhere('nic_no', 'like', '%' . $request->search . '%');
            });
        }

        // Handle sorting
        $sort = $request->get('sort', 'desc'); // default: desc
        $clients = $clients->orderBy('f_name', $sort)->paginate(10);

        return view('pages.client.client', compact('clients'));
    }

    public function create()
    {
        return view('pages.client.client-create');
    }

    public function store(Request $request)
    {
        try {
            $request->validate([
                'nic_no'            => 'nullable|string|max:50',
                'f_name'            => 'required|string|max:100',
                'l_name'            => 'required|string|max:100',
                'dob'               => 'nullable|date',
                'address'           => 'nullable|string|max:255',
                'gender'            => 'nullable|in:male,female',
                'primary_contact'   => 'nullable|string|max:20',
                'secondary_contact' => 'nullable|string|max:20',
                'email'             => 'nullable|email|max:150',

                'profile_img'       => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
                'nic_img'           => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:4096',
                'bank_img'          => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:4096',
                'agreement'         => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:4096',
                'site_plan'         => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:4096',
                'note'              => 'nullable|string',
            ]);

            // 1. Collect request data
            $data = $request->except(['profile_img', 'nic_img', 'bank_img', 'agreement', 'site_plan']);

            // 2. Generate client_id
            $lastClient = Client::latest('id')->first();
            $nextNumber = $lastClient ? ((int) str_replace('CLI_', '', $lastClient->client_id)) + 1 : 1;
            $data['client_id'] = 'CLI_' . str_pad($nextNumber, 3, '0', STR_PAD_LEFT);

            // 3. Handle file uploads
            if ($request->hasFile('profile_img')) {
                $data['profile_img'] = $request->file('profile_img')->store('uploads/clients/profile', 'public');
            }
            if ($request->hasFile('nic_img')) {
                $data['nic_img'] = $request->file('nic_img')->store('uploads/clients/nic', 'public');
            }
            if ($request->hasFile('bank_img')) {
                $data['bank_img'] = $request->file('bank_img')->store('uploads/clients/bank', 'public');
            }
            if ($request->hasFile('agreement')) {
                $data['agreement'] = $request->file('agreement')->store('uploads/clients/agreement', 'public');
            }
            if ($request->hasFile('site_plan')) {
                $data['site_plan'] = $request->file('site_plan')->store('uploads/clients/siteplan', 'public');
            }

            // 4. Save client
            Client::create($data);

            return redirect()->route('clients')->with('success', 'Client created successfully.');
        } catch (Exception $e) {
            Log::error('Client store error: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Something went wrong while saving the client. Please try again.');
        }
    }

    public function view($id)
    {
        try {
            $client = Client::findOrFail($id); // throws ModelNotFoundException if not found

            return view('pages.client.client-view', compact('client'));
        } catch (Exception $e) {
            // Catch any other unexpected errors
            return redirect()->route('employees')
                ->with('error', 'Something went wrong. Please try again.');
        }
    }

    public function update(Request $request)
    {
        try {
            $request->validate([
                'id'                => 'required|exists:clients,id',
                'nic_no'            => 'nullable|string|max:50',
                'f_name'            => 'required|string|max:100',
                'l_name'            => 'required|string|max:100',
                'dob'               => 'nullable|date',
                'address'           => 'nullable|string|max:255',
                'gender'            => 'nullable|in:male,female',
                'primary_contact'   => 'nullable|string|max:20',
                'secondary_contact' => 'nullable|string|max:20',
                'email'             => 'nullable|email|max:150',

                'profile_img'       => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
                'nic_img'           => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:4096',
                'bank_img'          => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:4096',
                'agreement'         => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:4096',
                'site_plan'         => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:4096',
                'note'              => 'nullable|string',
            ]);

            // Find client
            $client = Client::findOrFail($request->id);

            // Update basic fields
            $fields = ['nic_no', 'f_name', 'l_name', 'dob', 'address', 'gender', 'primary_contact', 'secondary_contact', 'email', 'note'];
            foreach ($fields as $field) {
                $client->$field = $request->$field;
            }

            // Handle file uploads
            $fileFields = [
                'profile_img' => 'uploads/clients/profile',
                'nic_img'     => 'uploads/clients/nic',
                'bank_img'    => 'uploads/clients/bank',
                'agreement'   => 'uploads/clients/agreement',
                'site_plan'   => 'uploads/clients/siteplan',
            ];

            foreach ($fileFields as $field => $path) {
                if ($request->hasFile($field)) {
                    // Delete old file if exists
                    if ($client->$field && Storage::disk('public')->exists($client->$field)) {
                        Storage::disk('public')->delete($client->$field);
                    }
                    // Store new file
                    $client->$field = $request->file($field)->store($path, 'public');
                }
            }

            $client->save();

            return redirect()->route('clients')->with('success', 'Client updated successfully.');
        } catch (\Exception $e) {
            Log::error('Client update error: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Something went wrong while updating the client. Please try again.');
        }
    }

    public function delete($id)
    {
        try {
            $client = Client::findOrFail($id);
            $client->delete();

            return redirect()->route('clients') // change to your listing route
                ->with('success', 'Client deleted successfully.');
        } catch (Exception $e) {
            return redirect()->route('clients')
                ->with('error', 'Something went wrong. Please try again.');
        }
    }

    public function getClient($id)
    {
        $client = Client::find($id);

        if (!$client) {
            return response()->json(['error' => 'Client not found'], 404);
        }

        return response()->json($client);
    }
}
