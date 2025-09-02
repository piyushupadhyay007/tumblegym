<?php

namespace App\Http\Controllers;

use App\Models\PackageType;
use App\Models\Package;
use Illuminate\Http\Request;

class PackageController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $query = Package::with('package_type');

        if (!empty($request->search)) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%");
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('package_type')) {
            $query->where('package_type_id', $request->package_type);
        }

        
        if (auth()->user()->role === 'franchise') {
            $query->where('user_id', auth()->id());
        }

        $perPage = $request->get('per_page', 5);
        $packages = $query->latest()->paginate($perPage);
        $packages->appends(['per_page' => $perPage]);

        return view('packages.index', compact('packages', 'perPage'));
    }


    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $packagestype = PackageType::where('user_id', auth()->user()->id)->get();
        return view('packages.create', compact('packagestype'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'package_type_id' => 'required',
            'name' => 'required|string|max:255',
            'duration' => 'required',
            'session' => 'required',
            'start_date' => 'required',
            'end_date' => 'required',
            'fees' => 'required',
            'user_id' => 'nullable',
        ]);
        $validated['user_id'] = auth()->user()->id;
        Package::create($validated);

        return redirect()->route('packages.index')
            ->with('success', 'Package created successfully!');
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit(Package $package)
    {
        $packagestype = PackageType::all();
        return view('packages.edit', compact('package', 'packagestype'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Package $package)
    {
        $validated = $request->validate([
            'package_type_id' => 'required',
            'name' => 'required|string|max:255',
            'duration' => 'required',
            'session' => 'required',
            'start_date' => 'required',
            'end_date' => 'required',
            'fees' => 'required',
        ]);

        $package->update($validated);

        return redirect()->back()
            ->with('success', 'Package updated successfully!');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy(Package $package)
    {
        $package->delete();
        return redirect()->back()
            ->with('success', 'Package updated successfully!');
    }
}
