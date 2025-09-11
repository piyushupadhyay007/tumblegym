<?php
namespace App\Http\Controllers;
use App\Models\Member;
use App\Models\ChildMember;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;
class MemberController extends Controller
{
    public function index(Request $request)
    {
        $query = Member::with('childMembers');
        if ($request->has('search') && $request->search != '') {
            $searchTerm = $request->search;
            $query->where(function ($q) use ($searchTerm) {
                $q->where('name', 'like', "%{$searchTerm}%")
                    ->orWhere('email', 'like', "%{$searchTerm}%")
                    ->orWhere('phone', 'like', "%{$searchTerm}%");
            });
        }
        if ($request->has('status') && $request->status != '') {
            $query->where('status', $request->status);
        }
        if ($request->has('membership_type') && $request->membership_type != '') {
            $query->where('membership_type', $request->membership_type);
        }
        if (auth()->user()->role == 'franchise') {
            $query->where('user_id', auth()->user()->id);
        }
        $perPage = $request->get('per_page', 5);
        $members = $query->orderBy('created_at', 'desc')->paginate($perPage);
        $members->appends(['per_page' => $perPage]);
        $stats = [
            'total_members' => Member::count(),
            'active_members' => Member::active()->count(),
            'expiring_memberships' => Member::expiring(30)->count(),
            'new_members_this_month' => Member::newThisMonth()->count(),
        ];
        if (auth()->user()->role == 'franchise') {
            $stats = [
                'total_members' => Member::where('user_id', auth()->user()->id)->count(),
                'active_members' => Member::where('user_id', auth()->user()->id)->active()->count(),
                'expiring_memberships' => Member::where('user_id', auth()->user()->id)->expiring(30)->count(),
                'new_members_this_month' => Member::where('user_id', auth()->user()->id)->newThisMonth()->count(),
            ];
        }
        $stats['total_members_change'] = '+%';
        $stats['active_members_change'] = '+5%';
        $stats['expiring_memberships_change'] = '+8';
        $stats['new_members_change'] = '+5';
        return view('members.index', compact('members', 'stats', 'perPage'));
    }
    public function create()
    {
        return view('members.create');
    }
    public function store(Request $request)
    {
        // dd($request);
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:members,email',
            'phone' => 'nullable|string|max:20',
            'date_of_birth' => 'nullable|date',
            'gender' => 'required|string',
            'address' => 'nullable|string',
            'membership_type' => 'required|string',
            'status' => 'required|string',
            'membership_start_date' => 'required|date',
            'membership_end_date' => 'required|date|after:membership_start_date',
            // 'membership_fee' => 'nullable|numeric|min:0',
            'notes' => 'nullable|string',
            'profile_image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'document' => 'nullable|file|mimes:pdf,jpeg,png,jpg|max:5120',
            // Children validation
            'children.*.first_name' => 'required|string|max:255',
            'children.*.last_name' => 'required|string|max:255',
            'children.*.age' => 'nullable|numeric|min:0',
            'children.*.date_of_birth' => 'nullable|date',
            'children.*.gender' => 'required|string',
            'children.*.school' => 'nullable|string',
            'children.*.grade' => 'nullable|string',
            'children.*.membership_type' => 'required|string',
            'children.*.membership_start_date' => 'nullable|date',
            'children.*.membership_end_date' => 'nullable|date|after:children.*.membership_start_date',
            // 'children.*.membership_fee' => 'nullable|numeric|min:0',
            'children.*.status' => 'required|string',
            'children.*.last_activity' => 'nullable|date',
            'children.*.notes' => 'nullable|string',
            'children.*.profile_image' => 'nullable|image|mimes:jpeg,png,jpg',
            'children.*.guardian_first_name' => 'required|string|max:255',
            'children.*.guardian_last_name' => 'required|string|max:255',
            'children.*.relationship' => 'required|string|max:100',
            'children.*.phone_number' => 'required|string|max:20',
            'children.*.emergency_contact' => 'required|string|max:20',
            'children.*.email' => 'required|email',
            'children.*.address' => 'required|string',
            'children.*.guardian_photo' => 'nullable|image|mimes:jpeg,png,jpg',
            'children.*.id_proof' => 'nullable|file|mimes:pdf,jpeg,png,jpg',
        ]);
        DB::beginTransaction();
        try {
            // Save parent member
            $member = new Member();
            $member->name = $request->name;
            $member->email = $request->email;
            $member->phone = $request->phone;
            $member->date_of_birth = $request->date_of_birth;
            $member->gender = $request->gender;
            $member->address = $request->address;
            $member->membership_type = $request->membership_type;
            $member->status = $request->status;
            $member->membership_start_date = $request->membership_start_date;
            $member->membership_end_date = $request->membership_end_date;
            // $member->membership_fee = $request->membership_fee;
            $member->user_id = auth()->user()->id;
            $member->notes = $request->notes;
            // Profile image upload
            if ($request->hasFile('profile_image')) {
                $path = $request->file('profile_image')->store('members/profile_images', 'public');
                $member->profile_image = $path;
            }
            // Document upload
            if ($request->hasFile('document')) {
                $path = $request->file('document')->store('members/documents', 'public');
                $member->document = $path;
            }
            $member->save();
            // Save child members if any
            if ($request->has('children')) {
                foreach ($request->children as $childData) {
                    $child = new ChildMember();
                    $child->member_id = $member->id;
                    $child->first_name = $childData['first_name'];
                    $child->last_name = $childData['last_name'];
                    $child->age = $childData['age'] ?? null;
                    $child->date_of_birth = $childData['date_of_birth'] ?? null;
                    $child->gender = $childData['gender'];
                    $child->school = $childData['school'] ?? null;
                    $child->grade = $childData['grade'] ?? null;
                    $child->membership_type = $childData['membership_type'];
                    $child->membership_start_date = $childData['membership_start_date'] ?? null;
                    $child->membership_end_date = $childData['membership_end_date'] ?? null;
                    // $child->membership_fee = $childData['membership_fee'] ?? null;
                    $child->status = $childData['status'];
                    $child->last_activity = $childData['last_activity'] ?? null;
                    $child->notes = $childData['notes'] ?? null;
                    $child->guardian_first_name = $childData['guardian_first_name'];
                    $child->guardian_last_name = $childData['guardian_last_name'];
                    $child->relationship = $childData['relationship'];
                    $child->phone_number = $childData['phone_number'];
                    $child->emergency_contact = $childData['emergency_contact'];
                    $child->email = $childData['email'];
                    $child->address = $childData['address'];
                    // Profile image
                    if (!empty($childData['profile_image'])) {
                        $file = $childData['profile_image'];
                        if (is_object($file) && method_exists($file, 'store')) {
                            $path = $file->store('children/profile_images', 'public');
                            $child->profile_image = $path;
                        }
                    }
                    // Guardian photo
                    if (!empty($childData['guardian_photo'])) {
                        $file = $childData['guardian_photo'];
                        if (is_object($file) && method_exists($file, 'store')) {
                            $path = $file->store('children/guardian_photos', 'public');
                            $child->guardian_photo = $path;
                        }
                    }
                    // ID proof
                    if (!empty($childData['id_proof'])) {
                        $file = $childData['id_proof'];
                        if (is_object($file) && method_exists($file, 'store')) {
                            $path = $file->store('children/id_proofs', 'public');
                            $child->id_proof = $path;
                        }
                    }
                    $child->save();
                }
            }
            DB::commit();
            return redirect()->route('members.index')->with('success', 'Member and Children added successfully.');
        } catch (\Exception $e) {
            DB::rollBack();
            dd($e);
            return back()->withErrors(['error' => 'Something went wrong: ' . $e->getMessage()])->withInput();
        }
    }
    public function show(Member $member)
    {
        $member->load('childMembers');
        return view('members.show', compact('member'));
    }
    public function edit(Member $member)
    {
        $member->load('childMembers');
        return view('members.edit', compact('member'));
    }
    public function update(Request $request, Member $member)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:members,email,' . $member->id,
            'phone' => 'nullable|string|max:20',
            'date_of_birth' => 'nullable|date|before:today',
            'gender' => 'nullable|in:male,female,other',
            'address' => 'nullable|string',
            'emergency_contact_name' => 'nullable|string|max:255',
            'emergency_contact_phone' => 'nullable|string|max:20',
            'membership_type' => 'required|in:Trial,Basic,Standard,Premium',
            'membership_start_date' => 'required|date',
            'membership_end_date' => 'required|date|after:membership_start_date',
            // 'membership_fee' => 'required|numeric|min:0',
            'status' => 'required|in:ACTIVE,INACTIVE,PENDING,EXPIRED',
            'notes' => 'nullable|string',
            'profile_image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'document' => 'nullable|file',
            // Child members update rules can be added similarly
        ]);
        DB::transaction(function () use ($request, $validated, $member) {
            if ($request->hasFile('profile_image')) {
                if ($member->profile_image) {
                    Storage::disk('public')->delete($member->profile_image);
                }
                $validated['profile_image'] = $request->file('profile_image')->store('member-profiles', 'public');
            }
            if ($request->hasFile('document')) {
                if ($member->document) {
                    Storage::disk('public')->delete($member->document);
                }
                $validated['document'] = $request->file('document')->store('member-documents', 'public');
            }
            $member->update($validated);
            // Update or create child members
            if ($request->has('children')) {
                foreach ($request->children as $childData) {
                    if (isset($childData['id'])) {
                        $child = ChildMember::find($childData['id']);
                        if ($child) {
                            $child->update($childData);
                        }
                    } else {
                        $childData['member_id'] = $member->id;
                        ChildMember::create($childData);
                    }
                }
            }
        });
        return redirect()->route('members.index')
            ->with('success', 'Member and child members updated successfully!');
    }
    public function destroy(Member $member)
    {
        DB::transaction(function () use ($member) {
            if ($member->profile_image) {
                Storage::disk('public')->delete($member->profile_image);
            }
            if ($member->document) {
                Storage::disk('public')->delete($member->document);
            }
            // Delete associated child members
            foreach ($member->childMembers as $child) {
                $child->delete();
            }
            $member->delete();
        });
        return redirect()->route('members.index')
            ->with('success', 'Member and associated child members deleted successfully!');
    }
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
    // public function getRegistrationFee($id)
    // {
    //     $member = Member::findOrFail($id);
    //     return response()->json([
    //         'registration_fee' => $member->membership_fee,
    //     ]);
    // }
}
