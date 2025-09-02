<?php

namespace App\Http\Controllers;

use App\Models\PackageType;
use Illuminate\Http\Request;

class PackageTypeController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $query = PackageType::with('packages');

        // Search functionality
        if ($request->has('search') && $request->search != '') {
            $searchTerm = $request->search;
            $query->where(function ($q) use ($searchTerm) {
                $q->where('name', 'like', "%{$searchTerm}%");
            });
        }
        if (auth()->user()->role == 'franchise') {
            $query->where('user_id', auth()->user()->id);
        }
        $packagestype = $query->orderBy('created_at', 'desc')->paginate(10);

        return view('packagestype.index', compact('packagestype'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('packagestype.create');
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
            'name' => 'required|string|max:255',
            'user_id' => 'nullable',
        ]);
        $validated['user_id'] = auth()->user()->id;
        PackageType::create($validated);

        return redirect()->route('packagetype.index')
            ->with('success', 'Package Type created successfully!');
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
    public function edit(PackageType $packagetype)
    {
        return view('packagestype.edit', compact('packagetype'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, PackageType $packagetype)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
        ]);

        $packagetype->update($validated);
        return redirect()->route('packagetype.index')->with('success', 'Package Type updated successfully!');

    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy(PackageType $packagetype)
    {
        $packagetype->delete();
        return redirect()->route('packagetype.index')
            ->with('success', 'Package Type deleted successfully!');
    }
}
