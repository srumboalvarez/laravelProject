@extends('layouts.app')
@vite(['resources/css/app.css', 'resources/js/app.js'])
@section('content')
    <div class="m-5">
        <h1>Ticket: {{ $ticket->codi_ticket }}</h1>
    </div>
    <talbe class="table table-striped text-center">
        <thead>
        <tr>
            <td>Projecte Id</td>
            <td>Creador Id</td>
            <td>Titol</td>
            <td>Descripcio</td>
            <td>Hores Estimades</td>
            <td>Hores Reals</td>
            <td>Data Creacio</td>
            <td>Data Deadline</td>
            <td>Data Tancament</td>
        </tr>
        </thead>
        <tbody>
        <tr style="cursor: pointer" onclick="window.location=''">
            <td>{{ $ticket->projecte_id }}</td>
            <td>{{ $ticket->creador_id }}</td>
            <td>{{ $ticket->titol }}</td>
            <td>{{ $ticket->hores_estimades }}</td>
            <td>{{ $ticket->hores_reals }}</td>
            <td>{{ $ticket->data_creacio }}</td>
            <td>{{ $ticket->daa_deadline }}</td>
            <td>{{ $ticket->data_creament }}</td>
        </tr>
        </tbody>
    </talbe>
@endsection
