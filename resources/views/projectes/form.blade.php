@extends('layouts.app')
@vite(['resources/css/app.css', 'resources/js/app.js'])
@section('content')
    <div class="container m-5">
        <div class="row justify-content-center">
            <div class="col-md-7">
                <div class="card shadow">
                    <div class="card-body">
                        <h4 class="mb-4 text-center">
                            {{ isset($projecte) ? 'Editar Projecte' : 'Crear Projecte'}}
                        </h4>

                        <form method="POST" action="{{ isset($projecte) ? route('projectes.update', $projecte) : route('projectes.store')}}">
                            @csrf
                            @if(isset($projecte))
                                @method('PUT')
                            @endif
                            <div class="mb-3">
                                <label class="form-label">Client</label>
                                <select name="client_id" class="form-select">
                                    <option value="-- Selecciona un client --">-- Selecciona un client --</option>
                                    @foreach($clients as $client)
                                        <option value="{{ $client->id }}" {{ (int) old('client_id', $projecte->client_id ?? 0) === $client->id ? 'selected' : '' }}>
                                            {{ $client->nom }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Gestor</label>
                                <select name="gestor_id" class="form-select">
                                    <option value="-- Selecciona un gestor --">-- Selecciona un gestor --</option>
                                    @foreach($gestors as $gestor)
                                        <option value="{{ $gestor->id }}" {{ (int) old('gestor_id', $projecte->gestor_id ?? 0) === $gestor->id ? 'selected' : '' }}>
                                            {{ $gestor->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Nom</label>
                                <input name="nom" type="text" class="form-control"
                                       value="{{ old('nom', $projecte->nom ?? '') }}">
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Descripcio</label>
                                <input name="descripcio" type="text" class="form-control"
                                       value="{{ old('nom', $projecte->descripcio ?? '') }}">
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Data Inici</label>
                                <input name="data_inici" type="text" class="form-control"
                                       value="{{ old('nom', $projecte->data_inici ?? '') }}">
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Data Fi Prevista</label>
                                <input name="data_fi_prevista" type="text" class="form-control"
                                       value="{{ old('nom', $projecte->data_fi_prevista ?? '') }}">
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Pressupost Hores Estimades</label>
                                <input name="pressupost_hores_estimades" type="text" class="form-control"
                                       value="{{ old('nom', $projecte->pressupost_hores_estimades ?? '') }}">
                            </div>

                            <button type="submit" class="btn btn-primary">
                                Guardar
                            </button>
                            <a href="{{ route('projectes.index') }}" class="btn btn-danger">Cancel·lar</a>
                        </form>


                        @if ($errors->any())
                            <div class="alert alert-danger">
                                <ul class="mb-0">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
