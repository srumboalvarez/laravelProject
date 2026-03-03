@vite(['resources/css/app.css', 'resources/js/app.js'])
@extends('layouts.app')
@section('content')
<div class="m-5">
<h1>Llistat de Clients</h1>

<a href="{{ route('clients.create') }}" class="btn btn-primary">Crear Client</a>

@if(session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif
<table class="table table-striped text-center w">
    <thead>
    <tr class="border-0">
        <th>Nom</th>
        <th>CIF</th>
        <th>Email</th>
        <th>Telefon</th>
        <th>Nº Projectes</th>
        <th>Accions</th>
        <th>Actiu</th>
    </tr>
    </thead>
    <tbody>
    @foreach($clients as $client)
        <tr style="cursor: pointer" onclick="window.location='{{route('clients.show', $client)}}'">
            <td class="text-start">{{ $client->nom }}</td>
            <td>{{ $client->cif }}</td>
            <td>{{ $client->email_contacte }}</td>
            <td>{{ $client->telefon }}</td>
            <td>{{ $client->numero_projectes() }}</td>
            <td>No Actions</td>
            @if($client->esta_actiu())
                <td class="fw-bold text-success">ACTIU</td>
            @else
                <td class="fw-bold text-danger">INACTIU</td>
            @endif
        </tr>
    @endforeach
    </tbody>
</table>
</div>
@endsection

