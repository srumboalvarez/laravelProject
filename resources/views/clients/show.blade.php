<!DOCTYPE html>
<html>
<head>
    <title>Detall Client: {{ $client->nom }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="m-5">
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
            <tr>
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
<a href="{{ route('clients.index') }}">← Tornar</a>
<a href="{{ route('clients.edit', $client) }}">Editar</a>
</body>
</html>
