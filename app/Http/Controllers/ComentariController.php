<?php

namespace App\Http\Controllers;

use App\Models\Comentari;
use App\Models\Ticket;
use App\Models\User;
use App\RolsEnum;
use Illuminate\Http\Request;

class ComentariController extends Controller
{
    public function create(Ticket $ticket)
    {
        // Primer verifiquem que l'usuari pot veure el ticket
        $this->authorize('view', $ticket);

        // Si pot veure el ticket, pot crear comentari
        $this->authorize('create', Comentari::class);

        $devs = $ticket->projecte->desenvolupadors()
            ->where('rol', RolsEnum::DESENVOLUPADOR)
            ->get();

        return view('comentaris.form', compact('ticket', 'devs'));
    }

    public function store(Request $request)
    {
        // Verifiquem accés al ticket abans de guardar
        $ticket = Ticket::findOrFail($request->input('ticket_id'));
        $this->authorize('view', $ticket);
        $this->authorize('create', Comentari::class);

        $data = $request->validate([
            'ticket_id' => ['required', 'exists:tickets,id'],
            'text'      => ['required', 'string'],
        ]);

        // L'autor_id sempre és l'usuari autenticat, mai del request
        $data['autor_id'] = auth()->id();

        Comentari::create($data);
        return redirect()->route('tickets.show', $ticket->id);
    }

    public function destroy(Comentari $comentari)
    {
        $this->authorize('delete', $comentari);
        $ticketId = $comentari->ticket_id;
        $comentari->delete();
        return redirect()->route('tickets.show', $ticketId);
    }
}
