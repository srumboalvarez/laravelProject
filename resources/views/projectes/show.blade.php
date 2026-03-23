@extends('layouts.app')
@vite(['resources/css/app.css', 'resources/js/app.js'])
@section('content')
    <div class="m-5">
        @can('create', App\Models\Ticket::class)
            <a href="{{route('tickets.create')}}" class="btn btn-primary">Crear Ticket</a>
        @endcan

        <h1 class="my-4">Projecte: {{ $projecte->nom }}</h1>

        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        @if($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach
                </ul>
            </div>
        @endif

        <table class="table table-striped text-center w">
            <thead>
            <tr>
                <th>Codi:</th>
                <th>Client:</th>
                <th>Gestor:</th>
                <th>Nom:</th>
                <th>Descripcio:</th>
                <th>Data Inici:</th>
                <th>Data Fi Prevista:</th>
                <th>Data Fi Real:</th>
                <th>Pressupost hores estimades:</th>
                <th>Pressupost hores reals:</th>
                <th>Estat:</th>
            </tr>
            </thead>
            <tbody>
            <tr style="cursor: pointer" onclick="window.location='{{route('clients.show', $projecte->client)}}'">
                <td>{{ $projecte->codi_projecte }}</td>
                <td>{{$projecte->client->nom}}</td>
                <td>{{$projecte->gestor->name}}</td>
                <td>{{$projecte->nom}}</td>
                <td>{{$projecte->descripcio}}</td>
                <td>{{$projecte->data_inici}}</td>
                <td>{{$projecte->data_fi_prevista}}</td>
                <td>{{$projecte->data_fi_real}}</td>
                <td>{{$projecte->pressupost_hores_estimades}}</td>
                <td>{{$projecte->pressupost_hores_reals}}</td>

                @switch($projecte->estat)
                    @case(\App\EstatsEnum::EN_CURS)
                        <td class="fw-bold text-info">{{ $projecte->estat->value }}</td>
                        @break
                    @case(\App\EstatsEnum::PLANIFICACIO)
                        <td class="fw-bold text-primary">{{ $projecte->estat->value }}</td>
                        @break
                    @case(\App\EstatsEnum::PAUSAT)
                        <td class="fw-bold text-warning">{{ $projecte->estat->value }}</td>
                        @break
                    @case(\App\EstatsEnum::FINALITZAT)
                        <td class="fw-bold text-success">{{ $projecte->estat->value }}</td>
                        @break
                    @case(\App\EstatsEnum::CANCELAT)
                        <td class="fw-bold text-danger">{{ $projecte->estat->value }}</td>
                        @break
                @endswitch
            </tr>
            </tbody>
        </table>

        {{-- GESTIO EQUIP - Bloc A --}}
        <h3 class="mt-4">Equip del Projecte</h3>
        @can('update', $projecte)
            <form method="POST" action="{{ route('projectes.equip.add', $projecte) }}" class="row g-2 mb-3">
                @csrf
                <div class="col-md-5">
                    <select name="developer_id" class="form-select">
                        <option value="">-- Afegir desenvolupador --</option>
                        @foreach(\App\Models\User::where('rol', \App\RolsEnum::DESENVOLUPADOR)->get() as $dev)
                            <option value="{{ $dev->id }}">{{ $dev->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-auto">
                    <button type="submit" class="btn btn-primary">Afegir</button>
                </div>
            </form>
        @endcan

        @if($projecte->desenvolupadors->count() > 0)
            <table class="table table-sm table-bordered w-50">
                <thead><tr><th>Nom</th><th>Email</th>@can('update', $projecte)<th></th>@endcan</tr></thead>
                <tbody>
                @foreach($projecte->desenvolupadors as $dev)
                    <tr>
                        <td>{{ $dev->name }}</td>
                        <td>{{ $dev->email }}</td>
                        @can('update', $projecte)
                            <td>
                                <form method="POST" action="{{ route('projectes.equip.remove', [$projecte, $dev]) }}">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger">Treure</button>
                                </form>
                            </td>
                        @endcan
                    </tr>
                @endforeach
                </tbody>
            </table>
        @else
            <p class="text-muted">Sense membres a l'equip.</p>
        @endif

        <h2 class="mt-4">Tickets de projecte</h2>
        @if($projecte->numero_tickets() > 0)
            <table class="table table-striped text-center">
                <thead>
                <tr>
                    <th>Codi Ticket</th>
                    <th>Titol</th>
                    <th>Descripcio</th>
                    <th>Assignat a</th>
                    <th>Hores Estimades</th>
                    <th>Hores Reals</th>
                    <th>Data Creacio</th>
                    <th>Deadline</th>
                    <th>Data Tancament</th>
                    <th>Estat</th>
                </tr>
                </thead>
                <tbody>
                @foreach($projecte->tickets as $ticket)
                    <tr style="cursor: pointer" onclick="window.location='{{route('tickets.show', $ticket)}}'">
                        <td>{{ $ticket->codi_ticket }}</td>
                        <td>{{ $ticket->titol }}</td>
                        <td>{{ $ticket->descripcio }}</td>
                        <td>{{ $ticket->developer?->name ?? '—' }}</td>
                        <td>{{ $ticket->hores_estimades }}</td>
                        <td>{{ $ticket->hores_reals }}</td>
                        <td>{{ $ticket->data_creacio }}</td>
                        <td>{{ $ticket->data_deadline }}</td>
                        <td>{{ $ticket->data_tancament }}</td>
                        @switch($ticket->estat)
                            @case(\App\EstatTicketEnum::NOU)
                                <td class="fw-bold text-secondary">{{ $ticket->estat->value }}</td>
                                @break
                            @case(\App\EstatTicketEnum::ASSIGNAT)
                                <td class="fw-bold text-primary">{{ $ticket->estat->value }}</td>
                                @break
                            @case(\App\EstatTicketEnum::EN_PROGRES)
                                <td class="fw-bold text-info">{{ $ticket->estat->value }}</td>
                                @break
                            @case(\App\EstatTicketEnum::EN_REVISIO)
                                <td class="fw-bold text-warning">{{ $ticket->estat->value }}</td>
                                @break
                            @case(\App\EstatTicketEnum::TANCAT)
                                <td class="fw-bold text-success">{{ $ticket->estat->value }}</td>
                                @break
                        @endswitch
                    </tr>
                @endforeach
                </tbody>
            </table>

        @else
            <p>No hi ha tickets per aquest projecte</p>
        @endif

        <br>
        <a class="btn btn-primary" href="{{ route('projectes.index') }}">← Tornar</a>
        @can('update', $projecte)
            <a class="btn btn-warning" href="{{ route('projectes.edit', $projecte) }}">Editar</a>
        @endcan
    </div>
@endsection
