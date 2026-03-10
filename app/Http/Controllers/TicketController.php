<?php

namespace App\Http\Controllers;

use App\EstatTicketEnum;
use App\Models\Projecte;
use App\Models\Ticket;
use App\Models\User;
use App\RolsEnum;
use Illuminate\Http\Request;

class TicketController extends Controller
{
    public function index()
    {
        $tickets = Ticket::all();
        return view('tickets.index', compact('tickets'));
    }

    public function create(){
        $projectes =  Projecte::all();
        $devs = User::where('rol', RolsEnum::DESENVOLUPADOR)->get();
        return view('tickets.form', compact('projectes', 'devs'));
    }

    public function show(Ticket $ticket)
    {
        $ticket->with('comentaris');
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
        $projectes = Projecte::findOrFail($ticket->projecte_id);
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
