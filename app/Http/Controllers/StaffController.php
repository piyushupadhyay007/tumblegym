<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Hash;

class StaffController extends Controller
{
    public function index(Request $request)
    {
        $query = User::query();

        if (auth()->user()->role == 'admin') {
            $query->where('user_id', 1);
        } else {
            $query->where('user_id', auth()->user()->id);
        }

        if ($request->has('search') && $request->search != '') {
            $searchTerm = $request->search;
            $query->where(function ($q) use ($searchTerm) {
                $q->where('name', 'like', "%{$searchTerm}%")
                    ->orWhere('email', 'like', "%{$searchTerm}%")
                    ->orWhere('phone', 'like', "%{$searchTerm}%");
            });
        }

        if ($request->has('role') && $request->role != '') {
            $query->where('role', $request->role);
        }

        if ($request->has('status') && $request->status != '') {
            $query->where('status', $request->status);
        }

        $perPage = $request->get('per_page', 5);
        $staff = $query->orderBy('created_at', 'desc')->paginate($perPage);
        $staff->appends(['per_page' => $perPage]);

        return view('staff.index', compact('staff', 'perPage'));
    }


    public function create()
    {
        return view('staff.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'phone' => 'nullable|string|max:20',
            'password' => 'required|string|max:255',
            'date_of_birth' => 'nullable',
            'gender' => 'nullable',
            'address' => 'nullable',
            'emergency_contact_phone' => 'nullable',
            'documents' => 'nullable',
            'role' => 'nullable',
            'access_level' => 'nullable',
            'specialization' => 'nullable',
            'year_of_exp' => 'nullable',
            'joining_date' => 'nullable',
            'shift_start' => 'nullable',
            'shift_end' => 'nullable',
            'notes' => 'nullable',
            'avatar' => 'nullable',
            'user_id' => 'nullable',
        ]);

        if ($request->hasFile('avatar')) {
            $validated['avatar'] = $request->file('avatar')->store('staff-profiles', 'public');
        }
        if ($request->hasFile('documents')) {
            $validated['documents'] = $request->file('documents')->store('staff-profiles', 'public');
        }
        $validated['password'] = Hash::make($request->password);
        $validated['user_id'] = auth()->user()->id;

        User::create($validated);

        return redirect()->route('staff.index')
            ->with('success', 'Member created successfully!');
    }

    public function show(User $staff)
    {
        return view('staff.show', compact('staff'));
    }

    public function edit(User $staff)
    {
        return view('staff.edit', compact('staff'));
    }

    public function update(Request $request, User $staff)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email',
            'phone' => 'nullable|string|max:20',
            'date_of_birth' => 'nullable',
            'gender' => 'nullable',
            'address' => 'nullable',
            'emergency_contact_phone' => 'nullable',
            'documents' => 'nullable',
            'role' => 'nullable',
            'access_level' => 'nullable',
            'specialization' => 'nullable',
            'year_of_exp' => 'nullable',
            'joining_date' => 'nullable',
            'shift_start' => 'nullable',
            'shift_end' => 'nullable',
            'notes' => 'nullable',
            'avatar' => 'nullable',
        ]);

        if ($request->hasFile('avatar')) {
            // Delete old image if exists
            if ($staff->avatar) {
                Storage::disk('public')->delete($staff->avatar);
            }
            $validated['avatar'] = $request->file('avatar')->store('staff-profiles', 'public');
        }

        if ($request->hasFile('documents')) {
            // Delete old image if exists
            if ($staff->documents) {
                Storage::disk('public')->delete($staff->documents);
            }
            $validated['documents'] = $request->file('documents')->store('staff-profiles', 'public');
        }
        if (!empty($request->password)) {
            $validated['password'] = Hash::make($request->password);
        }

        $staff->update($validated);

        return redirect()->route('staff.index')
            ->with('success', 'Staff updated successfully!');
    }

    public function destroy(User $staff)
    {
        // Delete profile image if exists
        if ($staff->avatar) {
            Storage::disk('public')->delete($staff->avatar);
        }

        $staff->delete();

        return redirect()->route('staff.index')
            ->with('success', 'Staff deleted successfully!');
    }

    // API endpoints for AJAX requests
    public function updateStatus(Request $request, User $staff)
    {
        $staff->update(['status' => $request->status]);
        return response()->json(['success' => true]);
    }

    public function updateLastActivity(User $staff)
    {
        $staff->update(['last_activity' => now()]);
        return response()->json(['success' => true]);
    }
}
