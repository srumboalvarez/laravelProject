@vite(['resources/css/app.css', 'resources/js/app.js'])
@extends('layouts.app')
@section('content')

    <div class="m-5">
        <h1>Llista de Tickets</h1>

        @can('create', App\Models\Ticket::class)
            <a href="{{ route('tickets.create') }}" class="btn btn-primary mb-3">Crear Ticket</a>
        @endcan

        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        <table class="table table-striped text-center">
            <thead>
            <tr class="border-0">
                <th>Codi Ticket</th>
                <th>Projecte Id</th>
                <th>Titol</th>
                <th>Descripcio</th>
                <th>Estat</th>
                <th>Hores Estimades</th>
                <th>Hores Reals</th>
                <th>Data Creacio</th>
                <th>Data Deadline</th>
                <th>Data Tancament</th>
                <th>Accions</th>
            </tr>
            </thead>
            <tbody>

            @foreach($tickets as $ticket)
                <tr style="cursor: pointer" onclick="window.location='{{ route('tickets.show', $ticket)}}'">
                    <td>{{ $ticket->codi_ticket }}</td>
                    <td>{{ $ticket->projecte_id }}</td>
                    <td>{{ $ticket->titol }}</td>
                    <td>{{ $ticket->descripcio }}</td>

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
                        @default
                            <td>{{ $ticket->estat->value }}</td>
                    @endswitch
                    <td>{{ $ticket->hores_estimades }}</td>
                    <td>{{ $ticket->hores_reals }}</td>
                    <td>{{ $ticket->data_creacio }}</td>
                    <td>{{ $ticket->data_deadline }}</td>
                    <td>{{ $ticket->data_tancament }}</td>
                    <td>
                        @can('update', $ticket)
                            <a href="{{ route('tickets.edit', $ticket) }}" class="btn btn-sm btn-warning" onclick="event.stopPropagation()">Editar</a>
                        @endcan
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>
@endsection
