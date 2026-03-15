<?php

namespace App\Http\Controllers;

use App\EstatTicketEnum;
use App\Models\Projecte;
use App\Models\Ticket;
use App\Models\User;
use App\RolsEnum;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TicketController extends Controller
{
    public function __construct()
    {
        $this->authorizeResource(Ticket::class, 'ticket');
    }

    public function index()
    {
        $user = Auth::user();

        if ($user->isAdmin() || $user->isGestor()) {
            $tickets = Ticket::with('projecte')->get();

        } elseif ($user->isDev()) {
            $tickets = Ticket::with('projecte')
                ->whereHas('projecte.desenvolupadors', function ($q) use ($user) {
                    $q->where('users.id', $user->id);
                })->get();

        } elseif ($user->isClient()) {
            $tickets = Ticket::with('projecte')
                ->whereHas('projecte', function ($q) use ($user) {
                    $q->where('client_id', $user->client_id);
                })->get();

        } else {
            $tickets = collect();
        }

        return view('tickets.index', compact('tickets'));
    }

    public function create(){
        $user = Auth::user();

        if ($user->isAdmin() || $user->isGestor()) {
            $projectes = Projecte::all();
        } else {
            $projectes = Projecte::whereHas('desenvolupadors', function ($q) use ($user) {
                $q->where('users.id', $user->id);
            })->get();
        }

        $devs = User::where('rol', RolsEnum::DESENVOLUPADOR)->get();
        return view('tickets.form', compact('projectes', 'devs'));
    }

    public function show(Ticket $ticket)
    {
        $ticket->load('comentaris.autor');
        return view('tickets.show', compact('ticket'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'projecte_id' => ['required', 'exists:projectes,id'],
            'creador_id' => ['required', 'exists:users,id'],
            'titol' => ['required'],
            'descripcio' => ['required'],
            'hores_estimades' => ['nullable', 'integer', 'gt:0'],
            'data_creacio' => ['nullable', 'date'],
            'data_deadline' => ['nullable', 'date'],
        ]);
        Ticket::create(array_merge($validated, ['estat' => EstatTicketEnum::NOU]));
        return redirect()->route('projectes.index')->with('success', 'Ticket creat');
    }

    public function edit(Ticket $ticket)
    {
        $projectes = Projecte::all();
        $devs = User::where('id', $ticket->creador_id)->get();
        return view('tickets.form', compact('ticket', 'projectes', 'devs'));
    }

    public function update(Request $request, Ticket $ticket)
    {
        $validated = $request->validate([
            'projecte_id' => ['required', 'exists:projectes,id'],
            'creador_id' => ['required', 'exists:users,id'],
            'titol' => ['required'],
            'descripcio' => ['required'],
            'hores_estimades' => ['nullable', 'integer', 'gt:0'],
            'data_creacio' => ['nullable', 'date'],
            'data_deadline' => ['nullable', 'date'],
        ]);

        $ticket->update($validated);

        return redirect()->route('projectes.index')->with('success', 'Ticket editat');
    }
}
