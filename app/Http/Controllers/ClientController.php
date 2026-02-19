<?php

namespace App\Http\Controllers;

use App\Models\Client;
use App\Models\Projecte;
use Illuminate\Http\Request;

class ClientController extends Controller
{
    public function index(){
        $clients = Client::all();
        $numProjectes = Projecte::with('client_id', request('client_id'))->count();
        return view('clients.index', compact('clients', 'numProjectes'));
    }
}
