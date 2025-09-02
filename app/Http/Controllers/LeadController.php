<?php

namespace App\Http\Controllers;

use App\Models\Lead;
use App\Models\Member;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class LeadController extends Controller
{
    public function index(Request $request)
    {
        $query = Lead::query();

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

        if ($request->filled('lead_type')) {
            $query->where('lead_type', $request->lead_type);
        }

        if (auth()->user()->role === 'franchise') {
            $query->where('user_id', auth()->id());
        }

        $perPage = $request->get('per_page', 15);
        $staff = $query->orderBy('created_at', 'desc')->paginate($perPage);
        $staff->appends(['per_page' => $perPage, 'search' => $request->search, 'status' => $request->status]);

        $stats = [
            'total_leads' => Lead::count(),
            'new_leads_today' => Lead::whereDate('created_at', today())->count(),
            'converted_leads' => Lead::where('status', 'converted')->count(),
            'pending_leads' => Lead::where('status', 'pending')->count(),
        ];

        if (auth()->user()->role === 'franchise') {
            $stats = [
                'total_leads' => Lead::where('user_id', auth()->id())->count(),
                'new_leads_today' => Lead::where('user_id', auth()->id())->whereDate('created_at', today())->count(),
                'converted_leads' => Lead::where('user_id', auth()->id())->where('status', 'converted')->count(),
                'pending_leads' => Lead::where('user_id', auth()->id())->where('status', 'pending')->count(),
            ];
        }

        return view('lead.index', compact('staff', 'stats', 'perPage'));
    }


    public function create()
    {

        $clients = Lead::select('id', 'name', 'email')->get();

        return view('lead.create', compact('clients'));
    }


    public function store(Request $request)
    {

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:leads,email',
            'phone' => 'nullable|string|max:20',
            'date_of_birth' => 'nullable',
            'gender' => 'nullable',
            'address' => 'nullable',
            'emergency_contact_phone' => 'nullable',
            'receive_date' => 'nullable',
            'child_name' => 'nullable',

            'status' => 'nullable',
            'notes' => 'nullable',
            'avatar' => 'nullable',
            'user_id' => 'nullable',
            'member_id' => 'nullable',

        ]);
        if ($request->hasFile('avatar')) {
            $validated['avatar'] = $request->file('avatar')->store('lead-profiles', 'public');
        }

        $validated['user_id'] = auth()->user()->id;


        Lead::create($validated);

        return redirect()->route('lead.index')
            ->with('success', 'Lead created successfully!');
    }

    public function show($id)
    {
        $member = Lead::find($id); // if you use member relation
        return view('lead.show', compact('member'));
    }

    public function edit(Lead $lead)
    {
        $clients = Member::select('id', 'name', 'email')->get();
        return view('lead.edit', compact('lead', 'clients'));
    }

    public function update(Request $request, Lead $lead)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => ['required', 'email', Rule::unique('leads')->ignore($lead->id)],
            'phone' => 'nullable|string|max:20',
            'date_of_birth' => 'nullable|date|before:today',
            'gender' => 'nullable|in:male,female,other',
            'address' => 'nullable|string',
            'emergency_contact_phone' => 'nullable|string|max:20',
            'receive_date' => 'nullable|date',
            'child_name' => 'nullable|string|max:255',
            'status' => 'nullable|string',
            'notes' => 'nullable|string',
            'avatar' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'member_id' => 'nullable|exists:members,id',
            'lead_src' => 'nullable|string|max:255',
        ]);

        if ($request->hasFile('avatar')) {
            if ($lead->avatar) {
                Storage::disk('public')->delete($lead->avatar);
            }
            $validated['avatar'] = $request->file('avatar')->store('lead-profiles', 'public');
        }

        $lead->update($validated);

        return redirect()->route('lead.index')
            ->with('success', 'Lead updated successfully!');
    }

    public function destroy(Member $member)
    {
        // Delete profile image if exists
        if ($member->profile_image) {
            Storage::disk('public')->delete($member->profile_image);
        }

        $member->delete();

        return redirect()->route('members.index')
            ->with('success', 'Member deleted successfully!');
    }

    // API endpoints for AJAX requests
    public function updateStatus(Request $request, Member $member)
    {
        $member->update(['status' => $request->status]);
        return response()->json(['success' => true]);
    }

    public function updateLastActivity(Member $member)
    {
        $member->update(['last_activity' => now()]);
        return response()->json(['success' => true]);
    }
}
