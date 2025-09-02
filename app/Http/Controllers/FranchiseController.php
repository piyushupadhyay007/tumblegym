<?php

namespace App\Http\Controllers;

use App\Models\Franchise;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Hash;

class FranchiseController extends Controller
{
    public function index(Request $request)
    {
        $query = Franchise::query();

        if ($request->filled('search')) {
            $searchTerm = $request->search;
            $query->where(function ($q) use ($searchTerm) {
                $q->where('name', 'like', "%{$searchTerm}%")
                    ->orWhere('email', 'like', "%{$searchTerm}%")
                    ->orWhere('phone', 'like', "%{$searchTerm}%");
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('franchise_type')) {
            $query->where('franchise_type', $request->franchise_type);
        }

        if (auth()->user()->role == 'franchise') {
            $query->where('user_id', auth()->user()->id);
        }

        $perPage = $request->get('per_page', 5);
        $franchises = $query->orderBy('created_at', 'desc')->paginate($perPage);
        $franchises->appends(['per_page' => $perPage]);

        $stats = [
            'total_franchises' => Franchise::count(),
            'active_franchises' => Franchise::where('status', 'active')->count(),
            'inactive_franchises' => Franchise::where('status', 'inactive')->count(),
            'new_franchises_this_month' => Franchise::whereMonth('created_at', now()->month)->count(),
        ];

        if (auth()->user()->role == 'franchise') {
            $stats = [
                'total_franchises' => Franchise::where('user_id', auth()->user()->id)->count(),
                'active_franchises' => Franchise::where('user_id', auth()->user()->id)->where('status', 'active')->count(),
                'inactive_franchises' => Franchise::where('user_id', auth()->user()->id)->where('status', 'inactive')->count(),
                'new_franchises_this_month' => Franchise::where('user_id', auth()->user()->id)->whereMonth('created_at', now()->month)->count(),
            ];
        }

        return view('franchise.index', compact('franchises', 'stats', 'perPage'));
    }

    public function create()
    {
        return view('franchise.create');
    }


    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:franchise,email',
            'phone' => 'nullable|string|max:20',
            // 'date_of_birth' => 'required|date',
            'gender' => 'nullable',
            'address' => 'nullable',
            'date_of_registration' => 'nullable',
            'documents' => 'nullable',
            'f_address' => 'nullable',
            //  'f_document' => 'nullable',
            'working_hour_from' => 'nullable',
            'working_hour_to' => 'nullable',
            'status' => 'nullable',
            'opening_date' => 'nullable',
            'profile_image' => 'nullable',
            'password' => 'nullable',
            'user_id' => 'nullable',
        ]);

        if ($request->hasFile('profile_image')) {
            $validated['profile_image'] = $request->file('profile_image')->store('member-profiles', 'public');
        }
        $validated['password'] = Hash::make($request->password);
        $validated['user_id'] = auth()->user()->id;
        $franchise = Franchise::create($validated);
        $franchise->user()->create(['name' => $request->name, 'email' => $request->email, 'password' => $validated['password'], 'phone' => $request->phone, 'address' => $request->address, 'avatar' => $validated['profile_image'] ?? '', 'role' => 'franchise']);
        $franchise->update(['user_id' => $franchise->user()->first()->id]);
        return redirect()->route('franchise.index')
            ->with('success', 'Franchise created successfully!');
    }

    public function show(Franchise $franchise)
    {
        return view('franchise.show', compact('franchise'));
    }

    public function edit(Franchise $franchise)
    {
        return view('franchise.edit', compact('franchise'));
    }

    public function update(Request $request, Franchise $franchise)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email',
            'phone' => 'nullable|string|max:20',
            // 'date_of_birth' => 'required|date',
            'gender' => 'nullable',
            'address' => 'nullable',
            'date_of_registration' => 'nullable',
            'documents' => 'nullable',
            'f_address' => 'nullable',
            //  'f_document' => 'nullable',
            'working_hour_from' => 'nullable',
            'working_hour_to' => 'nullable',
            'status' => 'nullable',
            'opening_date' => 'nullable',
            'password' => 'nullable',
            'profile_image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048'
        ]);

        if ($request->hasFile('profile_image')) {
            // Delete old image if exists
            if ($franchise->profile_image) {
                Storage::disk('public')->delete($franchise->profile_image);
            }
            $validated['profile_image'] = $request->file('profile_image')->store('member-profiles', 'public');
            $franchise->user()->update(['avatar' => $validated['profile_image']]);
        }
        if ($request->hasFile('documents')) {
            // Delete old image if exists
            if ($franchise->documents) {
                Storage::disk('public')->delete($franchise->documents);
            }
            $validated['documents'] = $request->file('documents')->store('member-profiles', 'public');
        }
        if (!empty($request->password)) {
            $validated['password'] = Hash::make($request->password);
            $franchise->user()->update(['password' => $validated['password']]);
        }
        $franchise->update($validated);
        $franchise->user()->update(['name' => $request->name, 'email' => $request->email, 'phone' => $request->phone, 'address' => $request->address, 'role' => 'franchise']);
        return redirect()->route('franchise.index')
            ->with('success', 'Franchise updated successfully!');
    }

    public function destroy(Franchise $franchise)
    {
        // Delete profile image if exists
        if ($franchise->profile_image) {
            Storage::disk('public')->delete($franchise->profile_image);
        }

        $franchise->user()->delete();
        $franchise->delete();

        return redirect()->route('franchise.index')
            ->with('success', 'Franchise deleted successfully!');
    }

    // API endpoints for AJAX requests
    public function updateStatus(Request $request, Franchise $franchise)
    {
        $franchise->update(['status' => $request->status]);
        return response()->json(['success' => true]);
    }

    public function updateLastActivity(Franchise $franchise)
    {
        $franchise->update(['last_activity' => now()]);
        return response()->json(['success' => true]);
    }
}
