@extends('layouts.app')
@vite(['resources/css/app.css', 'resources/js/app.js'])
@section('content')
    <div class="container m-5">
        <div class="row justify-content-center">
            <div class="col-md-7">
                <div class="card shadow">
                    <div class="card-body">
                        <h4 class="mb-4 text-center">
                            {{ isset($client) ? 'Editar Client' : 'Crear Client'}}
                        </h4>

                        <form method="POST" action="{{ isset($client) ? route('clients.update', $client) : route('clients.store') }}">
                            @csrf
                            @if(isset($client))
                                @method('PUT')
                            @endif
                            <div class="mb-3">
                                <label class="form-label">Nom</label>
                                <input name="nom" type="text" class="form-control"
                                       value="{{ old('nom', $client->nom ?? '') }}">
                            </div>

                            <div class="mb-3">
                                <label class="form-label">CIF</label>
                                <input name="cif" type="text" class="form-control"
                                       value="{{ old('cif', $client->cif ?? '') }}">
                            </div>

                            <div class="mb-3">
                                <label class="form-label">E-mail</label>
                                <input name="email_contacte" type="email" class="form-control"
                                       value="{{ old('email_contacte', $client->email_contacte ?? '') }}">
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Telefon</label>
                                <input name="telefon" type="text" class="form-control"
                                       value="{{ old('telefon', $client->telefon ?? '') }}">
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Direccio</label>
                                <input name="direccio" type="text" class="form-control"
                                       value="{{ old('direccio', $client->direccio ?? '') }}">
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Actiu</label>
                                <input
                                    name="actiu"
                                    type="checkbox"
                                    class="form-check-input"
                                    value="1"
                                    {{ old('actiu', $client->actiu ?? true) ? 'checked' : '' }}
                                >
                            </div>

                            <button type="submit" class="btn btn-primary">
                                Guardar
                            </button>
                            <a href="{{ route('clients.index') }}" class="btn btn-danger">Cancel·lar</a>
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

