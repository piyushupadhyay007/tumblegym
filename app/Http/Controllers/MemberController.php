<?php

namespace App\Http\Controllers;

use App\Models\Member;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class MemberController extends Controller
{
    public function index(Request $request)
    {
        $query = Member::with('childMembers');

        // Search functionality
        if ($request->has('search') && $request->search != '') {
            $searchTerm = $request->search;
            $query->where(function ($q) use ($searchTerm) {
                $q->where('name', 'like', "%{$searchTerm}%")
                    ->orWhere('email', 'like', "%{$searchTerm}%")
                    ->orWhere('phone', 'like', "%{$searchTerm}%");
            });
        }

        // Filter by status
        if ($request->has('status') && $request->status != '') {
            $query->where('status', $request->status);
        }

        // Filter by membership type
        if ($request->has('membership_type') && $request->membership_type != '') {
            $query->where('membership_type', $request->membership_type);
        }
        if (auth()->user()->role == 'franchise') {
            $query->where('user_id', auth()->user()->id);
        }
        
        $perPage = $request->get('per_page', 5);
        $members = $query->orderBy('created_at', 'desc')->paginate($perPage);
        $members->appends(['per_page' => $perPage]);

        // Dashboard statistics
        $stats = [
            'total_members' => Member::count(),
            'active_members' => Member::active()->count(),
            'expiring_memberships' => Member::expiring(30)->count(),
            'new_members_this_month' => Member::newThisMonth()->count(),
        ];
        if (auth()->user()->role == 'franchise') {
            $stats = [
                'total_members' => Member::where('user_id',auth()->user()->id)->count(),
                'active_members' => Member::where('user_id',auth()->user()->id)->active()->count(),
                'expiring_memberships' => Member::where('user_id',auth()->user()->id)->expiring(30)->count(),
                'new_members_this_month' => Member::where('user_id',auth()->user()->id)->newThisMonth()->count(),
            ];
        }
        // Calculate percentage changes (you can implement this based on your needs)
        $stats['total_members_change'] = '+%'; // Example
        $stats['active_members_change'] = '+5%'; // Example
        $stats['expiring_memberships_change'] = '+8'; // Example
        $stats['new_members_change'] = '+5'; // Example
        return view('members.index', compact('members', 'stats','perPage'));
    }

    public function create()
    {
        return view('members.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:members,email',
            'phone' => 'nullable|string|max:20',
            'date_of_birth' => 'nullable|date|before:today',
            'gender' => 'nullable|in:male,female,other',
            'address' => 'nullable|string',
            'emergency_contact_name' => 'nullable|string|max:255',
            'emergency_contact_phone' => 'nullable|string|max:20',
            'membership_type' => 'required|in:Trial,Basic,Standard,Premium',
            'membership_start_date' => 'required|date',
            'membership_end_date' => 'required|date|after:membership_start_date',
            'membership_fee' => 'required|numeric|min:0',
            'status' => 'required|in:ACTIVE,INACTIVE,PENDING,EXPIRED',
            'notes' => 'nullable|string',
            'profile_image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'document' => 'nullable',
            'user_id' => 'nullable',
        ]);

        if ($request->hasFile('profile_image')) {
            $validated['profile_image'] = $request->file('profile_image')->store('member-profiles', 'public');
        }
        if ($request->hasFile('document')) {
            $validated['document'] = $request->file('document')->store('member-documents', 'public');
        }
        $validated['user_id'] = auth()->user()->id;
        // dd($validated);
        Member::create($validated);

        return redirect()->route('members.index')
            ->with('success', 'Member created successfully!');
    }

    public function show(Member $member)
    {
        $member->load('childMembers');
        return view('members.show', compact('member'));
    }

    public function edit(Member $member)
    {
        return view('members.edit', compact('member'));
    }

    public function update(Request $request, Member $member)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email',
            'phone' => 'nullable|string|max:20',
            'date_of_birth' => 'nullable|date|before:today',
            'gender' => 'nullable|in:male,female,other',
            'address' => 'nullable|string',
            'emergency_contact_name' => 'nullable|string|max:255',
            'emergency_contact_phone' => 'nullable|string|max:20',
            'membership_type' => 'required|in:Trial,Basic,Standard,Premium',
            'membership_start_date' => 'required|date',
            'membership_end_date' => 'required|date|after:membership_start_date',
            'membership_fee' => 'required|numeric|min:0',
            'status' => 'required|in:ACTIVE,INACTIVE,PENDING,EXPIRED',
            'notes' => 'nullable|string',
            'profile_image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'document' => 'nullable',
        ]);
        if ($request->hasFile('profile_image')) {
            // Delete old image if exists
            if ($member->profile_image) {
                Storage::disk('public')->delete($member->profile_image);
            }
            $validated['profile_image'] = $request->file('profile_image')->store('member-profiles', 'public');
        }

        if ($request->hasFile('document')) {
            // Delete old document if exists
            if ($member->document) {
                Storage::disk('public')->delete($member->document);
            }
            $validated['document'] = $request->file('document')->store('member-documents', 'public');
        }
        $member->update($validated);

        return redirect()->route('members.index')
            ->with('success', 'Member updated successfully!');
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
     public function getRegistrationFee($id)
    {
        $member = Member::findOrFail($id);

        return response()->json([
            'registration_fee' => $member->membership_fee,
        ]);
    }

}
