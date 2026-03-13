<?php

namespace App\Http\Controllers;

use App\Models\Comentari;
use App\Models\Ticket;
use App\Models\User;
use App\RolsEnum;
use Illuminate\Http\Request;

class ComentariController extends Controller
{
    //
    public function create(Ticket $ticket)
    {
        $devs = $ticket->projecte->desenvolupadors()
            ->where('rol', RolsEnum::DESENVOLUPADOR)
            ->get();
        return view('comentaris.form', compact('ticket', 'devs'));
    }

    public function store(Request $request)
    {
        Comentari::create($request->all());
        return redirect()->route('tickets.show', $request->input('ticket_id'));
    }
}
