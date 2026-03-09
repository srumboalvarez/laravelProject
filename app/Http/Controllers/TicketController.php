<?php

namespace App\Http\Controllers;

use App\Models\Projecte;
use App\Models\Ticket;

class TicketController extends Controller
{
    public function index()
    {
        $tickets = Ticket::all();
        return view('tickets.index', compact('tickets'));
    }

    public function create(){
        $projecte =  Projecte::all();
        return view('tickets.form', compact('projecte'));
    }

    public function show(Ticket $ticket)
    {
        $ticket->with('comentaris');
        return view('tickets.show', compact('ticket'));
    }
}
