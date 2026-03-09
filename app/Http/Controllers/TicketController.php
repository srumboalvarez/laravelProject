<?php

namespace App\Http\Controllers;

use App\Models\Ticket;

class TicketController extends Controller
{
    public function index()
    {
        $tickets = Ticket::all();
        return view('tickets.index', compact('tickets'));
    }

    public function create(){

    }

    public function show(Ticket $ticket)
    {
        $ticket = Ticket::with('comentaris');

        return view('tickets.show', compact('ticket'));
    }

}
