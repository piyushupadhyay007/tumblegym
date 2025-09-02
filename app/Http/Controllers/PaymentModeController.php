<?php

namespace App\Http\Controllers;

use App\Models\PaymentMode;
use Illuminate\Http\Request;

class PaymentModeController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $query = new PaymentMode();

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
        $paymentmodes = $query->orderBy('created_at', 'desc')->paginate(10);
        if (auth()->user()->role == 'franchise') {
            $paymentmodes = $query->where('user_id', auth()->user()->id)->orderBy('created_at', 'desc')->paginate(10);
        }
        return view('paymentmodes.index', compact('paymentmodes'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('paymentmodes.create');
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
            'name' => 'required',
            'user_id' => 'nullable',
        ]);
        $validated['user_id'] = auth()->user()->id;
        PaymentMode::create($validated);

        return redirect()->route('paymentmodes.index')
            ->with('success', 'Payment modes created successfully!');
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
    public function edit(PaymentMode $paymentmode)
    {
        return view('paymentmodes.edit', compact('paymentmode'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, PaymentMode $paymentmode)
    {
        $validated = $request->validate([
            'name' => 'required',
        ]);

        $paymentmode->update($validated);

        return redirect()->back()
            ->with('success', 'Payment mode updated successfully!');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy(PaymentMode $paymentmode)
    {
        $paymentmode->delete();
        return redirect()->back()
            ->with('success', 'Payment mode deleted successfully!');
    }
}
