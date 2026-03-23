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

                        @if($errors->any())
                            <div class="alert alert-danger">
                                <ul class="mb-0">
                                    @foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach
                                </ul>
                            </div>
                        @endif

                        <form method="POST" action="{{isset($ticket) ? route('tickets.update', $ticket) : route('tickets.store')}}">
                            @csrf
                            @if(isset($ticket))
                                @method('PUT')
                            @endif
                            <div class="mb-3">
                                <label>Projecte</label>
                                <select name="projecte_id" class="form-select">
                                    <option value="">--- Selecciona un projecte ---</option>
                                    @foreach($projectes as $projecte)
                                        <option value="{{ $projecte->id }}" {{(int) old('projecte_id', $ticket->projecte_id ?? 0) === $projecte->id ? 'selected' : ''}}>
                                            {{ $projecte->nom }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Titol</label>
                                <input name="titol" type="text" class="form-control"
                                value="{{ old('titol', $ticket->titol ?? '') }}">
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Descripcio</label>
                                <input name="descripcio" type="text" class="form-control"
                                value="{{ old('descripcio', $ticket->descripcio ?? '') }}">
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Hores estimades</label>
                                <input name="hores_estimades" type="number" min="1" class="form-control"
                                value="{{ old('hores_estimades', $ticket->hores_estimades ?? '') }}">
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Data Creació</label>
                                <input name="data_creacio" type="date" class="form-control"
                                       value="{{ old('data_creacio', $ticket->data_creacio ?? '') }}">
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Deadline</label>
                                <input name="data_deadline" type="date" class="form-control"
                                       value="{{ old('data_deadline', $ticket->data_deadline ?? '') }}">
                            </div>
                            {{-- Ticket Pare - Bloc C (only on edit) --}}
                            @if(isset($ticket) && isset($ticketsPare) && $ticketsPare->count() > 0)
                            <div class="mb-3">
                                <label class="form-label">Ticket Pare (opcional)</label>
                                <select name="ticket_pare_id" class="form-select">
                                    <option value="">-- Sense pare --</option>
                                    @foreach($ticketsPare as $pare)
                                        <option value="{{ $pare->id }}" {{ (int) old('ticket_pare_id', $ticket->ticket_pare_id ?? 0) === $pare->id ? 'selected' : '' }}>
                                            {{ $pare->codi_ticket }} - {{ $pare->titol }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            @endif

                            <button type="submit" class="btn btn-primary">Guardar</button>
                            <a href="{{ route('projectes.index') }}" class="btn btn-danger">Cancel·lar</a>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
