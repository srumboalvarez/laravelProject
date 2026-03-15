<?php

namespace App\Http\Controllers;

use App\Models\Client;
use Illuminate\Http\Request;

class ClientController extends Controller
{
    public function __construct()
    {
        $this->authorizeResource(Client::class, 'client');
    }

    // LLISTA CLIENTS
    public function index(){
        $clients = Client::all();
        return view('clients.index', compact('clients'));
    }

    // CREAR CLIENT
    public function create(){
        return view('clients.form');
    }

    // GUARDAR CLIENT
    public function store(Request $request){
        $validated = $request->validate([
            'nom' => ['required', 'string', 'max:255'],
            'cif' => ['required', 'string', 'max:255', 'unique:clients'],
            'email_contacte' => ['required', 'email', 'max:255'],
            'telefon' => ['nullable', 'string'],
            'direccio' => ['nullable', 'string'],
            'actiu' => ['nullable', 'boolean']

        ]);

        $validated['actiu'] = $request->has('actiu');

        Client::create($validated);

        return redirect()->route('clients.index')->with('success', 'Client creat');
    }

    public function show(Client $client){
        $client->load('projectes');
        return view('clients.show', compact('client'));
    }

    public function edit(Client $client){
        return view('clients.form', compact('client'));
    }

    public function update(Request $request, Client $client){
        $validated = $request->validate([
            'nom' => ['required', 'string', 'max:255'],
            'cif' => ['required', 'string', 'max:255'],
            'email_contacte' => ['required', 'email'],
            'telefon' => ['nullable', 'string'],
            'direccio' => ['nullable', 'string'],
            'actiu' => ['nullable'],
        ]);

        $validated['actiu'] = $request->has('actiu');
        $client->update($validated);

        return redirect()->route('clients.index')->with('success', 'Client actualitzat');
    }
}
