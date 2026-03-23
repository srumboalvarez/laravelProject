@extends('layouts.app')
@vite(['resources/css/app.css', 'resources/js/app.js'])

@section('content')
    <div class="m-5">
        @can('create', App\Models\Projecte::class)
            <a href="{{ route('projectes.create') }}" class="btn btn-primary">Crear Projecte</a>
        @endcan
        <h1 class="my-4">Llistat de Projectes</h1>

        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        {{-- Filtres --}}
        <form method="GET" action="{{ route('projectes.index') }}" class="row g-2 mb-4">
            <div class="col-md-4">
                <select name="client_id" class="form-select">
                    <option value="">-- Tots els clients --</option>
                    @foreach($clients as $client)
                        <option value="{{ $client->id }}" {{ request('client_id') == $client->id ? 'selected' : '' }}>
                            {{ $client->nom }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <select name="estat" class="form-select">
                    <option value="">-- Tots els estats --</option>
                    @foreach($estats as $estat)
                        <option value="{{ $estat->value }}" {{ request('estat') === $estat->value ? 'selected' : '' }}>
                            {{ $estat->value }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-auto">
                <button type="submit" class="btn btn-secondary">Filtrar</button>
                <a href="{{ route('projectes.index') }}" class="btn btn-outline-secondary">Netejar</a>
            </div>
        </form>

        <table class="table table-striped text-center w">
            <thead>
            <tr class="border-0">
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
                <th>Accions</th>
            </tr>
            </thead>
            <tbody>
            @foreach($projectes as $projecte)
                <tr style="cursor: pointer" onclick="window.location='{{route('projectes.show', [$projecte, $projecte->client->getId()])}}'">
                    <td>{{ $projecte->codi_projecte }}</td>
                    <td>{{ $projecte->client->nom }}</td>
                    <td>{{ $projecte->gestor->name }}</td>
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
                    <td>
                        @can('update', $projecte)
                            <a href="{{ route('projectes.edit', $projecte) }}" class="btn btn-sm btn-warning" onclick="event.stopPropagation()">Editar</a>
                        @endcan
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>

        {{-- Paginacio --}}
        <div class="d-flex justify-content-center">
            {{ $projectes->links() }}
        </div>
    </div>
@endsection
