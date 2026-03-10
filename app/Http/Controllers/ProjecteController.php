<?php

namespace App\Http\Controllers;

use App\EstatsEnum;
use App\Models\Client;
use App\Models\Projecte;
use App\Models\User;
use App\RolsEnum;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProjecteController extends Controller
{

    // LLISTA PROJECTES
    public function index(){
        $projectes = Projecte::with(['client', 'gestor'])->get();
        return view('projectes.index', compact('projectes'));
    }

    // DETALL PROJECTE
    public function show(Projecte $projecte){
        $projecte->load('client', 'gestor', 'tickets');
        return view('projectes.show', compact('projecte'));
    }

    // CREAR PROJECTE
    public function create(){
        $clients = Client::where('actiu', true)->get();
        $gestors = User::where('rol', RolsEnum::GESTOR)->get();
        return view('projectes.form', compact('clients', 'gestors'));
    }

    // GUARDAR PROJECTE
    public function store(Request $request){
        $validated = $request->validate([
            'client_id' => ['required', 'exists:clients,id'],
            'gestor_id' => ['nullable', 'exists:users,id'],
            'nom' => ['required', 'string' ,'max:255'],
            'descripcio' => ['nullable', 'string', 'max:255'],
            'data_inici' => ['nullable', 'date', 'before_or_equal:data_inici'],
            'data_fi_prevista' => ['nullable', 'date', 'after:data_inici'],
            'data_fi_real' => ['nullable', 'date', 'after_or_equal:data_fi_prevista'],
            'pressupost_hores_estimades' => ['nullable', 'integer', 'gt:0'],
            'pressupost_hores_reals' => ['nullable', 'integer', 'gt:0'],
        ]);

        $client = Client::findOrFail($validated['client_id']);
        if (! $client->actiu) {
            return back()
                ->withErrors(['client_id' => 'El client seleccionat està inactiu.'])
                ->withInput();
        }

        Projecte::create($validated);

        return redirect()->route('projectes.index')->with('success', 'Projecte creat');
    }

    public function edit(Projecte $projecte){
        $clients = Client::where('actiu', true)->get();
        $gestors = User::where('rol', RolsEnum::GESTOR)->get();

        return view('projectes.form', compact('projecte', 'clients', 'gestors'));
    }

    public function update(Request $request, Projecte $projecte){
        $validated = $request->validate([
            'client_id' => ['required', 'exists:clients,id'],
            'gestor_id' => ['nullable', 'exists:users,id'],
            'nom' => ['required', 'string' ,'max:255'],
            'descripcio' => ['nullable', 'string', 'max:255'],
            'data_inici' => ['nullable', 'date', 'before_or_equal:data_inici'],
            'data_fi_prevista' => ['nullable', 'date', 'after:data_inici'],
            'data_fi_real' => ['nullable', 'date', 'after_or_equal:data_fi_prevista'],
            'pressupost_hores_estimades' => ['nullable', 'integer', 'gt:0'],
            'pressupost_hores_reals' => ['nullable', 'integer', 'gt:0'],
        ]);

        $client = Client::findOrFail($validated['client_id']);
        if (! $client->actiu) {
            return back()
                ->withErrors(['client_id' => 'El client seleccionat està inactiu.'])
                ->withInput();
        }

        $projecte->update($validated);

        return redirect()->route('projectes.index')->with('success', 'Projecte actualitzat');

    }
}

/**
 * public function index(){
 * // 1. Creamos un Query Builder limpio
 * $query = Projecte::query();
 *
 * // 2. Filtramos por cliente
 * if(request('client_id')){
 * $query->where('client_id', request('client_id'));
 * }
 *
 * // 3. Filtramos por estado
 * if(request('estat')){
 * $query->where('estat', request('estat'));
 * }
 *
 * // Cargamos las relaciones
 * $projectes = $query->with(['client', 'gestor'])
 * ->paginate(10);
 *
 * $clients = Client::where('actiu', true)->get();
 * $estats = collect(EstatsEnum::cases());
 *
 * return view('projectes.index', compact('projectes', 'clients', 'estats'));
 * }
 */
