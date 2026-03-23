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

        return view('tickets.form', compact('projectes'));
    }

    public function show(Ticket $ticket)
    {
        $ticket->load('comentaris.autor', 'developer', 'pare', 'fills', 'registresTemps.user');
        return view('tickets.show', compact('ticket'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'projecte_id'     => ['required', 'exists:projectes,id'],
            'titol'           => ['required'],
            'descripcio'      => ['required'],
            'hores_estimades' => ['nullable', 'integer', 'gt:0'],
            'data_creacio'    => ['nullable', 'date'],
            'data_deadline'   => ['nullable', 'date'],
            'ticket_pare_id'  => ['nullable', 'exists:tickets,id'],
        ]);

        // Validacio Bloc C: el pare ha de ser del mateix projecte
        if (! empty($validated['ticket_pare_id'])) {
            $pare = Ticket::findOrFail($validated['ticket_pare_id']);
            if ($pare->projecte_id != $validated['projecte_id']) {
                return back()
                    ->withErrors(['ticket_pare_id' => 'El ticket pare ha de pertànyer al mateix projecte.'])
                    ->withInput();
            }
        }

        $validated['creador_id'] = Auth::id();

        Ticket::create(array_merge($validated, ['estat' => EstatTicketEnum::NOU]));
        return redirect()->route('projectes.index')->with('success', 'Ticket creat');
    }

    public function edit(Ticket $ticket)
    {
        $user = Auth::user();

        if ($user->isAdmin() || $user->isGestor()) {
            $projectes = Projecte::all();
        } else {
            $projectes = Projecte::whereHas('desenvolupadors', function ($q) use ($user) {
                $q->where('users.id', $user->id);
            })->get();
        }

        // Tickets del mateix projecte per seleccionar com a pare (excloent el propi i els seus fills)
        $ticketsPare = Ticket::where('projecte_id', $ticket->projecte_id)
            ->where('id', '!=', $ticket->id)
            ->whereNull('ticket_pare_id')
            ->get();

        return view('tickets.form', compact('ticket', 'projectes', 'ticketsPare'));
    }

    public function update(Request $request, Ticket $ticket)
    {
        $validated = $request->validate([
            'projecte_id'     => ['required', 'exists:projectes,id'],
            'titol'           => ['required'],
            'descripcio'      => ['required'],
            'hores_estimades' => ['nullable', 'integer', 'gt:0'],
            'data_creacio'    => ['nullable', 'date'],
            'data_deadline'   => ['nullable', 'date'],
            'ticket_pare_id'  => ['nullable', 'exists:tickets,id'],
        ]);

        // Validacio Bloc C: el pare ha de ser del mateix projecte
        if (! empty($validated['ticket_pare_id'])) {
            $pare = Ticket::findOrFail($validated['ticket_pare_id']);
            if ($pare->projecte_id != $validated['projecte_id']) {
                return back()
                    ->withErrors(['ticket_pare_id' => 'El ticket pare ha de pertànyer al mateix projecte.'])
                    ->withInput();
            }
        }

        $ticket->update($validated);

        return redirect()->route('projectes.index')->with('success', 'Ticket editat');
    }

    // ASSIGNAR DEV A TICKET - Bloc A
    public function assignar(Request $request, Ticket $ticket)
    {
        $this->authorize('update', $ticket);

        $request->validate([
            'developer_id' => ['required', 'exists:users,id'],
        ]);

        $dev = User::findOrFail($request->developer_id);

        // El dev ha de ser membre del projecte
        $esMembre = $ticket->projecte->desenvolupadors()
            ->where('users.id', $dev->id)
            ->exists();

        if (! $esMembre) {
            return back()->withErrors(['developer_id' => 'El desenvolupador no és membre d\'aquest projecte.']);
        }

        $ticket->update([
            'developer_id' => $dev->id,
            'estat'        => EstatTicketEnum::ASSIGNAT,
        ]);

        return back()->with('success', 'Ticket assignat a ' . $dev->name);
    }

    // CANVIAR ESTAT - Bloc B
    public function canviarEstat(Request $request, Ticket $ticket)
    {
        $this->authorize('update', $ticket);

        $request->validate([
            'estat' => ['required', 'string'],
        ]);

        $user = Auth::user();
        $estatActual = $ticket->estat;
        $nouEstat = EstatTicketEnum::from($request->estat);

        // Regles de transicio per rol
        $transicionsPermeses = match($estatActual) {
            EstatTicketEnum::NOU        => [],
            EstatTicketEnum::ASSIGNAT   => ($user->isDev() && $ticket->developer_id === $user->id)
                                            ? [EstatTicketEnum::EN_PROGRES]
                                            : [],
            EstatTicketEnum::EN_PROGRES => ($user->isDev() && $ticket->developer_id === $user->id)
                                            ? [EstatTicketEnum::EN_REVISIO]
                                            : [],
            EstatTicketEnum::EN_REVISIO => ($user->isGestor() || $user->isAdmin())
                                            ? [EstatTicketEnum::TANCAT]
                                            : [],
            EstatTicketEnum::TANCAT     => [],
        };

        if (! in_array($nouEstat, $transicionsPermeses, true)) {
            return back()->withErrors(['estat' => 'Transició d\'estat no permesa.']);
        }

        // Bloc C: no es pot tancar un ticket pare amb fills oberts
        if ($nouEstat === EstatTicketEnum::TANCAT) {
            $fillsOberts = $ticket->fills()
                ->where('estat', '!=', EstatTicketEnum::TANCAT->value)
                ->exists();
            if ($fillsOberts) {
                return back()->withErrors(['estat' => 'No es pot tancar un ticket amb subtasques obertes.']);
            }
            $ticket->update(['estat' => $nouEstat, 'data_tancament' => now()->toDateString()]);
            return back()->with('success', 'Ticket tancat.');
        }

        $ticket->update(['estat' => $nouEstat]);

        return back()->with('success', 'Estat actualitzat.');
    }
}
