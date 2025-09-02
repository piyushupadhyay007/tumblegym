<?php
namespace App\Http\Controllers;
use App\Models\Member;
use Illuminate\Support\Facades\Log;
use App\Models\ChildMember;
use App\Models\ChildGuardian;
use App\Http\Requests\StoreChildMemberRequest;
use App\Http\Requests\UpdateChildMemberRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;


use Illuminate\Support\Facades\Auth;
class ChildMemberController extends Controller
{
    public function index(Request $request, Member $member)
    {
        $childMembers = $member->childMembers()->paginate(10);
        return view('child_members.index', compact('childMembers', 'member'));
    }

    public function create(Member $member)
    {
        return view('child_members.create', ['member' => $member]);
    }



    public function store(Request $request, Member $member)
    {
        // Validate Form Data
        $validatedData = $request->validate([

            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'age' => 'required|integer|min:1|max:18',
            'date_of_birth' => 'required|date',
            'gender' => 'required|in:male,female,other',
            'school' => 'required|string|max:255',
            'grade' => 'required|string|max:50',
            'profile_image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',

            // Guardian fields
            'guardian_first_name' => 'required|string|max:255',
            'guardian_last_name' => 'required|string|max:255',
            'relationship' => 'required|in:father,mother,guardian,grandparent,other',
            'phone_number' => 'required|string|max:20',
            'emergency_contact' => 'required|string|max:20',
            'email' => 'required|email|max:255',
            'address' => 'required|string',
            'guardian_photo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'id_proof' => 'nullable|mimes:pdf,jpeg,png,jpg|max:5120'
        ]);

        try {
            DB::beginTransaction();
            if ($request->hasFile('profile_image')) {
                $validatedData['profile_image'] = $request->file('profile_image')->store('member-profiles', 'public');
            }
            if ($request->hasFile('guardian_photo')) {
                $validatedData['guardian_photo'] = $request->file('guardian_photo')->store('member-profiles', 'public');
            }
            if ($request->hasFile('id_proof')) {
                $validatedData['id_proof'] = $request->file('id_proof')->store('member-documents', 'public');
            }
            // Create Child Member Record
            $member->childMembers()->create($validatedData);

            DB::commit();

            return redirect()->route('members.child_members.index', ['member' => $member])->with('success', 'Child Member added successfully!');

        } catch (\Exception $e) {
            DB::rollback();
            Log::error('Child Member creation failed: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Failed to add child member. ' . $e->getMessage())->withInput();
        }
    }

    public function show(ChildMember $child_member)
    {
        return view('child_members.show', compact('child_member'));
    }

    public function edit(ChildMember $child_member)
    {
        return view('child_members.edit', compact('child_member'));
    }

    public function update(Request $request, ChildMember $child_member)
    {
        $validatedData = $request->validate([

            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'age' => 'required|integer|min:1|max:18',
            'date_of_birth' => 'required|date',
            'gender' => 'required|in:male,female,other',
            'school' => 'required|string|max:255',
            'grade' => 'required|string|max:50',
            'profile_image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',

            // Guardian fields
            'guardian_first_name' => 'required|string|max:255',
            'guardian_last_name' => 'required|string|max:255',
            'relationship' => 'required|in:father,mother,guardian,grandparent,other',
            'phone_number' => 'required|string|max:20',
            'emergency_contact' => 'required|string|max:20',
            'email' => 'required|email|max:255',
            'address' => 'required|string',
            'guardian_photo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'id_proof' => 'nullable|mimes:pdf,jpeg,png,jpg|max:5120'
        ]);

        if ($request->hasFile('profile_image')) {
            $validatedData['profile_image'] = $request->file('profile_image')->store('member-profiles', 'public');
        }
        if ($request->hasFile('guardian_photo')) {
            $validatedData['guardian_photo'] = $request->file('guardian_photo')->store('member-profiles', 'public');
        }
        if ($request->hasFile('id_proof')) {
            $validatedData['id_proof'] = $request->file('id_proof')->store('member-documents', 'public');
        }
        $child_member->update($validatedData);
        return redirect()->back()->with('success', 'Child Member updated successfully!');
    }

    public function destroy(ChildMember $child_member)
    {
        try {
            // Delete photos
            if ($child_member->profile_image) {
                Storage::delete($child_member->profile_image);
            }

            if ($child_member->guardian_photo) {
                Storage::delete($child_member->guardian_photo);
            }

            if ($child_member->id_proof) {
                Storage::delete($child_member->id_proof);
            }

            $child_member->delete();

            return redirect()->back()
                ->with('success', 'Child member deleted successfully!');

        } catch (\Exception $e) {
            return back()->with('error', 'Failed to delete child member. Please try again.');
        }
    }



    private function uploadFile($file, $directory)
    {
        $extension = strtolower($file->getClientOriginalExtension());
        $filename = time() . '_' . Str::random(10) . '.' . $extension;

        $path = $file->storeAs('public/' . $directory, $filename);

        if (!$path) {
            throw new \Exception('Failed to store file');
        }

        return $filename;
    }


}
