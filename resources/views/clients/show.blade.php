@extends('layouts.app')
@vite(['resources/css/app.css', 'resources/js/app.js'])
@section('content')
    <div class="m-5">
    <h1>{{ $client->nom }}</h1>

    <div>
        <strong>Email: </strong>{{ $client->email_contacte }}<br>
        <strong>Telefon: </strong>{{ $client->telefon ?? 'No especificat'}}<br>
        <strong>Direccio: </strong>{{ $client->direccio ?? 'No especificat'}}<br>
        <strong>Actiu: </strong>
        @if($client->esta_actiu())
            <td class="fw-bold text-success">ACTIU</td>
        @else
            <td class="fw-bold text-danger">INACTIU</td>
        @endif
    </div>

    <h2>Projectes {{ $client->numero_projectes() }}</h2>

    @if($client->numero_projectes() > 0)
        <table class="table table-striped text-center w">
            <thead>
            <tr>
                <th>Codi</th>
                <th>Nom</th>
                <th>Estat</th>
                <th>Data Inici</th>
                <th>Data fi prevista</th>
                <th>Data fi real</th>
            </tr>
            </thead>
            <tbody>
            @foreach($client->projectes as $projecte)
                <tr style="cursor: pointer" onclick="window.location='{{route('projectes.show', $projecte)}}'">
                    <td>{{ $projecte->codi_projecte }}</td>
                    <td>{{ $projecte->nom }}</td>
                    <td>{{ $projecte->estat }}</td>
                    <td>{{ $projecte->data_inici }}</td>
                    <td>{{ $projecte->data_fi_prevista }}</td>
                    <td>{{ $projecte->data_fi_real }}</td>
                </tr>
            @endforeach
            </tbody>
        </table>
    @else
        <p>No hi ha projectes per aquest client.</p>
    @endif
    <br>
    <a class="btn btn-primary" href="{{ route('clients.index') }}">← Tornar</a>
    @can('update', $client)
        <a class="btn btn-danger" href="{{ route('clients.edit', $client) }}">Editar</a>
    @endcan
    </div>
@endsection

