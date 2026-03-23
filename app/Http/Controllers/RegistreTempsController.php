<?php

namespace App\Http\Controllers;

use App\Models\RegistreTemps;
use App\Models\Ticket;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RegistreTempsController extends Controller
{
    // Formulari per afegir hores a un ticket
    public function create(Ticket $ticket)
    {
        $this->authorize('view', $ticket);
        return view('registres_temps.form', compact('ticket'));
    }

    // Guardar registre de temps - Bloc D
    public function store(Request $request, Ticket $ticket)
    {
        $this->authorize('view', $ticket);

        $validated = $request->validate([
            'data'      => ['required', 'date', 'before_or_equal:today'],
            'hores'     => ['required', 'numeric', 'gt:0', 'max:24'],
            'descripcio' => ['nullable', 'string', 'max:255'],
        ]);

        $validated['ticket_id'] = $ticket->id;
        $validated['user_id']   = Auth::id();

        RegistreTemps::create($validated);

        // Bloc E: recalcular hores_reals del ticket
        $ticket->hores_reals = $ticket->registresTemps()->sum('hores');
        $ticket->save();

        // Bloc E: recalcular pressupost_hores_reals del projecte
        $projecte = $ticket->projecte;
        $projecte->pressupost_hores_reals = $projecte->tickets()->sum('hores_reals');
        $projecte->save();

        return redirect()->route('tickets.show', $ticket)->with('success', 'Hores registrades correctament.');
    }

    // Eliminar registre de temps
    public function destroy(RegistreTemps $registreTemps)
    {
        $ticket = $registreTemps->ticket;
        $this->authorize('view', $ticket);

        // Només el propi usuari o admin/gestor pot eliminar
        $user = Auth::user();
        if (! ($user->isAdmin() || $user->isGestor() || $registreTemps->user_id === $user->id)) {
            abort(403);
        }

        $registreTemps->delete();

        // Bloc E: recalcular hores_reals del ticket
        $ticket->hores_reals = $ticket->registresTemps()->sum('hores');
        $ticket->save();

        // Bloc E: recalcular pressupost_hores_reals del projecte
        $projecte = $ticket->projecte;
        $projecte->pressupost_hores_reals = $projecte->tickets()->sum('hores_reals');
        $projecte->save();

        return back()->with('success', 'Registre eliminat.');
    }
}
