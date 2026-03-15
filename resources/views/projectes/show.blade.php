@extends('layouts.app')
@vite(['resources/css/app.css', 'resources/js/app.js'])
@section('content')
    <div class="m-5">
        @can('create', App\Models\Ticket::class)
            <a href="{{route('tickets.create')}}" class="btn btn-primary">Crear Ticket</a>
        @endcan

        <h1 class="my-4">Projecte: {{ $projecte->nom }}</h1>

        <table class="table table-striped text-center w">
            <thead>
            <tr>
                <th>Codi:</th>
                <th>Client Id:</th>
                <th>Gestor Id:</th>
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
                <td>{{$projecte->client->getId()}}</td>
                <td>{{$projecte->gestor->getId()}}</td>
                <td>{{$projecte->nom}}</td>
                <td>{{$projecte->descripcio}}</td>
                <td>{{$projecte->data_inici}}</td>
                <td>{{$projecte->data_fi_prevista}}</td>
                <td>{{$projecte->data_fi_real}}</td>
                <td>{{$projecte->pressupost_hores_estimades}}</td>
                <td>{{$projecte->pressupost_hores_reals}}</td>

                @switch($projecte->estat)
                    @case(\App\EstatsEnum::EN_CURS)
                        <td class="fw-bold text-info">{{ $projecte->estat }}</td>
                        @break
                    @case(\App\EstatsEnum::PLANIFICACIO)
                        <td class="fw-bold text-primary">{{ $projecte->estat }}</td>
                        @break
                    @case(\App\EstatsEnum::PAUSAT)
                        <td class="fw-bold text-warning">{{ $projecte->estat }}</td>
                        @break
                    @case(\App\EstatsEnum::FINALITZAT)
                        <td class="fw-bold text-success">{{ $projecte->estat }}</td>
                        @break
                    @case(\App\EstatsEnum::CANCELAT)
                        <td class="fw-bold text-danger">{{ $projecte->estat }}</td>
                        @break
                @endswitch
            </tr>
            </tbody>
        </table>

        <h2>Tickets de projecte</h2>
        @if($projecte->numero_tickets() > 0)
            <table class="table table-striped text-center">
                <thead>
                <tr>
                    <th>Codi Ticket</th>
                    <th>Titol</th>
                    <th>Descripcio</th>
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
                        <td>{{ $ticket->hores_estimades }}</td>
                        <td>{{ $ticket->hores_reals }}</td>
                        <td>{{ $ticket->data_creacio }}</td>
                        <td>{{ $ticket->data_deadline }}</td>
                        <td>{{ $ticket->data_tancament }}</td>
                        @switch($ticket->estat)
                            @case(\App\EstatTicketEnum::NOU)
                                <td class="fw-bold text-success">{{ $ticket->estat }}</td>
                                @break
                            @case(\App\EstatTicketEnum::OBERT)
                                <td class="fw-bold text-info">{{ $ticket->estat }}</td>
                                @break
                            @case(\App\EstatTicketEnum::TANCAT)
                                <td class="fw-bold text-warning">{{ $ticket->estat }}</td>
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
            <a class="btn btn-danger" href="{{ route('projectes.edit', $projecte) }}">Editar</a>
        @endcan
    </div>
@endsection

