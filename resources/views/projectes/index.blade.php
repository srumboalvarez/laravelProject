@extends('layouts.app')
@vite(['resources/css/app.css', 'resources/js/app.js'])

@section('content')
    <div class="m-5">
        <a href="{{ route('projectes.create') }}" class="btn btn-primary">Crear Projecte</a>
        <h1 class="my-4">Llistat de Projectes</h1>

        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        <table class="table table-striped text-center w">
            <thead>
            <tr class="border-0">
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
            @foreach($projectes as $projecte)
                <tr style="cursor: pointer" onclick="window.location='{{route('projectes.show', [$projecte, $projecte->client->getId()])}}'">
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
            @endforeach
            </tbody>
        </table>
    </div>
@endsection


