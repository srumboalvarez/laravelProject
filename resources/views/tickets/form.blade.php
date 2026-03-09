@extends('layouts.app')
@vite(['resources/css/app.css', 'resources/js/app.js'])
@section('content')
    <div class="container m-5">
        <div class="row justify-content-center">
            <div class="col-md-7">
                <div class="card shadow">
                    <div class="card-body">
                        <h4 class="mb-4 text-center">
                            {{isset($ticket) ? 'Editar Ticket' : 'Crear Ticket'}}
                        </h4>
                        <form method="POST" action="{{isset($ticket) ? route('tickets.update', $ticket) : route('tickets.store')}}">
                            @csrf
                            @if(isset($ticket))
                                @method('PUT')
                            @endif
                            <div class="mb-3">
                                <label>Projecte</label>
                                <select name="project_id" class="form-select">
                                    <option value="--- Selecciona un projecte --- ">--- Selecciona un projecte ---</option>
                                    @foreach($projectes as $projecte)
                                        <option value="{{ $projecte->id }}" {{(int) old('projecte_id', $ticket->projecte_id ?? 0) === $projecte->id ? 'selected' : ''}}>
                                            {{ $projecte->nom }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="mb-3">
                                <label>Autor</label>
                                <select name="creador_id" class="form-select">
                                    <option value="--- Selecciona un autor --- ">--- Selecciona un autor ---</option>
                                    @foreach($devs as $dev)
                                        <option value="{{ $dev->id }}" {{(int) old('creador_id', $ticket->creador_id ?? 0) === $dev->id ? 'selected' : ''}}>
                                            {{ $dev->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Titol</label>
                                <input name="titol" type="text" class="form-control"
                                value="{{ old('titol'), $ticket->titol ?? '' }}">
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Descripcio</label>
                                <input name="descripcio" type="text" class="form-control"
                                value="{{ old('descripcio', $ticket->descripcio ?? '') }}">
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Hores estimades</label>
                                <input name="hores_estimades" type="text" class="form-control"
                                value="{{ old('hores_estimades', $ticket->hores_estimades ?? '') }}">
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Deadline</label>
                                <input name="data_deadline" type="text" class="form-control"
                                       value="{{ old('data_deadline', $ticket->data_deadline ?? '') }}">
                            </div>

                            <button type="submit" class="btn btn-primary">
                                Guardar
                            </button>
                            <a href="{{ route('projectes.index') }}" class="btn btn-danger">Cancel·lar</a>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
