<?php

namespace App\Http\Controllers;

use App\EstatsEnum;
use App\Models\Client;
use App\Models\Projecte;
use Illuminate\Http\Request;

class ProjecteController extends Controller
{
    public function index(){
        // 1. Creamos un Query Builder limpio
        $query = Projecte::query();

        // 2. Filtramos por cliente
        if(request('client_id')){
            $query->where('client_id', request('client_id'));
        }

        // 3. Filtramos por estado
        if(request('estat')){
            $query->where('estat', request('estat'));
        }

        // Cargamos las relaciones
        $projectes = $query->with(['client', 'gestor'])
            ->paginate(10);

        $clients = Client::where('actiu', true)->get();
        $estats = collect(EstatsEnum::cases());

        return view('projectes.index', compact('projectes', 'clients', 'estats'));
    }
}
