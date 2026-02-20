<?php

namespace App\Http\Controllers;

use App\Models\Client;
use App\Models\Projecte;
use Illuminate\Http\Request;

class ClientController extends Controller
{

    // LLISTA CLIENTS
    public function index(){
        $clients = Client::all();
        return view('clients.index', compact('clients'));
    }

    // CREAR CLIENT
    public function create(){
        return view('clients.create');
    }

    // GUARDAR CLIENT
    public function store(Request $request){
        $validated = $request->validate([
            'nom' => ['required', 'string', 'max:255'],
            'cif' => ['required', 'string', 'max:255', 'unique:clients'],
            'email_contacte' => ['required', 'email', 'max:255'],
            'telefon' => ['nullable', 'string'],
            'direccio' => ['nullable', 'string'],
        ]);

        Client::create($validated);

        return redirect()->route('clients.index');
    }

    public function show(Client $client){

        $client->load('projectes');

        return view('clients.show', compact('client'));
    }

    public function edit(Client $client){

    }

    public function update(Request $request, Client $client){

    }

    public function projectes(Client $client)
    {

    }

}
