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
    public function index(Request $request){
        $user = Auth::user();

        $query = Projecte::with(['client', 'gestor']);

        if ($user->isDev()) {
            $query->whereHas('desenvolupadors', function ($q) use ($user) {
                $q->where('users.id', $user->id);
            });
        } elseif ($user->isClient()) {
            $query->where('client_id', $user->client_id);
        } elseif (!$user->isAdmin() && !$user->isGestor()) {
            $query->whereRaw('1=0');
        }

        // Filtres
        if ($request->filled('client_id')) {
            $query->where('client_id', $request->client_id);
        }
        if ($request->filled('estat')) {
            $query->where('estat', $request->estat);
        }

        $projectes = $query->paginate(10)->withQueryString();
        $clients = Client::orderBy('nom')->get();
        $estats = EstatsEnum::cases();

        return view('projectes.index', compact('projectes', 'clients', 'estats'));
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

    // AFEGIR DEV A EQUIP - Bloc A
    public function addDev(Request $request, Projecte $projecte)
    {
        $this->authorize('update', $projecte);

        $request->validate([
            'developer_id' => ['required', 'exists:users,id'],
        ]);

        $dev = User::findOrFail($request->developer_id);
        if (! $dev->isDev()) {
            return back()->withErrors(['developer_id' => 'Només es poden afegir desenvolupadors a l\'equip.']);
        }

        $projecte->desenvolupadors()->syncWithoutDetaching([$dev->id]);

        return back()->with('success', 'Desenvolupador afegit a l\'equip.');
    }

    // TREURE DEV DE L'EQUIP - Bloc A
    public function removeDev(Projecte $projecte, User $user)
    {
        $this->authorize('update', $projecte);

        $projecte->desenvolupadors()->detach($user->id);

        return back()->with('success', 'Desenvolupador eliminat de l\'equip.');
    }
}
