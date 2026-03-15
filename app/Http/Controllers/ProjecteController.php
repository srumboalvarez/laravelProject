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
    public function __construct()
    {
        $this->authorizeResource(Projecte::class, 'projecte');
    }

    // LLISTA PROJECTES
    public function index(){
        $user = Auth::user();

        if ($user->isAdmin() || $user->isGestor()) {
            $projectes = Projecte::with(['client', 'gestor'])->get();

        } elseif ($user->isDev()) {
            $projectes = Projecte::with(['client', 'gestor'])
                ->whereHas('desenvolupadors', function ($q) use ($user) {
                    $q->where('users.id', $user->id);
                })->get();

        } elseif ($user->isClient()) {
            $projectes = Projecte::with(['client', 'gestor'])
                ->where('client_id', $user->client_id)
                ->get();

        } else {
            $projectes = collect();
        }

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
