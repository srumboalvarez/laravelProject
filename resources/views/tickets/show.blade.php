@extends('layouts.app')
@vite(['resources/css/app.css', 'resources/js/app.js'])
@section('content')
    <div class="m-5">
        <h1>Ticket: {{ $ticket->codi_ticket }}</h1>
        <table class="table table-striped text-center">
            <thead>
            <tr>
                <th>Projecte Id</th>
                <th>Creador Id</th>
                <th>Titol</th>
                <th>Descripcio</th>
                <th>Hores Estimades</th>
                <th>Hores Reals</th>
                <th>Data Creacio</th>
                <th>Data Deadline</th>
                <th>Data Tancament</th>
            </tr>
            </thead>
            <tbody>
            <tr>
                <td>{{ $ticket->projecte_id }}</td>
                <td>{{ $ticket->creador_id }}</td>
                <td>{{ $ticket->titol }}</td>
                <td>{{ $ticket->descripcio }}</td>
                <td>{{ $ticket->hores_estimades }}</td>
                <td>{{ $ticket->hores_reals }}</td>
                <td>{{ $ticket->data_creacio }}</td>
                <td>{{ $ticket->data_deadline }}</td>
                <td>{{ $ticket->data_tancament }}</td>
            </tr>
            </tbody>
        </table>

        <h2 class="my-4">Comentaris</h2>
        <table class="table table-striped text-center">
            <thead>
            <tr>
                <th>Autor Id</th>
                <th>Text</th>
                <th>Accions</th>
            </tr>
            </thead>
            <tbody>
            @foreach($ticket->comentaris as $comentari)
                <tr>
                    <td>{{ $comentari->autor_id}}</td>
                    <td>{{ $comentari->text }}</td>
                    <td>
                        @can('delete', $comentari)
                            <form method="POST" action="{{ route('comentaris.destroy', $comentari) }}" onsubmit="return confirm('Segur que vols eliminar aquest comentari?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger">Eliminar</button>
                            </form>
                        @endcan
                    </td>
                </tr>

            @endforeach
            </tbody>
        </table>
        <br>
        <a class="btn btn-primary" href="{{ route('projectes.index') }}">← Tornar</a>
        <a class="btn btn-primary" href="{{ route('comentaris.create', $ticket) }}">Afegir Comentari</a>
        @can('update', $ticket)
            <a class="btn btn-danger" href="{{ route('tickets.edit', $ticket) }}">Editar</a>
        @endcan
    </div>
@endsection
