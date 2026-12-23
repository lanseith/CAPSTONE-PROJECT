<?php

namespace App\Http\Controllers;

use App\Models\Client;
use Illuminate\Http\Request;

class ClientController extends Controller
{
    public function index()
    {
        $clients = Client::orderBy('last_name')->get();
        return view('clients.index', compact('clients'));
    }

    public function create()
    {
        return view('clients.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'first_name' => ['required'],
            'last_name' => ['required'],
            'phone' => ['nullable'],
            'email' => ['nullable', 'email'],
            'source' => ['required', 'in:walk_in,online,home_service'],
        ]);

        Client::create($data);

        return redirect('/clients')->with('success', 'Client added.');
    }
}