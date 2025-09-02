<?php

namespace App\Http\Controllers;

use App\Models\Client;
use Illuminate\Http\Request;

class ClientController extends Controller
{
    public function index()
    {
        if (auth()->user()->role == 'franchise') {
            $clients = Client::where('user_id', auth()->user()->id)->paginate(15);
        } else {
            $clients = Client::latest()->paginate(15);
        }
        return view('clients.index', compact('clients'));
    }

    public function show(Client $client)
    {
        $client->load('invoices');
        return view('clients.show', compact('client'));
    }

    public function create()
    {
        return view('clients.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:clients',
            'phone' => 'nullable|string',
            'membership_type' => 'required|in:monthly,quarterly,yearly',
            'membership_fee' => 'required|numeric|min:0',
            'user_id' => 'nullable',
        ]);
        $request->user_id = auth()->user()->id;
        Client::create($request->all());

        return redirect()->route('clients.index')->with('success', 'Client created successfully!');
    }

}
