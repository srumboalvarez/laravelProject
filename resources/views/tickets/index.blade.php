@vite(['resources/css/app.css', 'resources/js/app.js'])
@extends('layouts.app')
@section('content')

    <div class="m-5">
        <h1>Llista de Tickets</h1>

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
                            <td class="fw-bold text-success">{{ $ticket->estat }}</td>
                            @break
                        @case(\App\EstatTicketEnum::OBERT)
                            <td class="fw-bold text-info">{{ $ticket->estat }}</td>
                            @break
                        @case(\App\EstatTicketEnum::TANCAT)
                            <td class="fw-bold text-warning">{{ $ticket->estat }}</td>
                            @break
                    @endswitch
                    <td>{{ $ticket->hores_extres }}</td>
                    <td>{{ $ticket->hores_reals }}</td>
                    <td>{{ $ticket->data_creacio }}</td>
                    <td>{{ $ticket->data_deadline }}</td>
                    <td>{{ $ticket->data_tancament }}</td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>
@endsection
