@extends('layouts.app')
@vite(['resources/css/app.css', 'resources/js/app.js'])
@section('content')
    <div class="container m-5">
        <div class="row justify-content-center">
            <div class="col-md-7">
                <div class="card shadow">
                    <div class="card-body">
                        <h4 class="mb-4 text-center">Registrar Hores - {{ $ticket->codi_ticket }}</h4>

                        @if($errors->any())
                            <div class="alert alert-danger">
                                <ul class="mb-0">
                                    @foreach($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <form method="POST" action="{{ route('registres.store', $ticket) }}">
                            @csrf
                            <div class="mb-3">
                                <label class="form-label">Data</label>
                                <input name="data" type="date" class="form-control" value="{{ old('data', date('Y-m-d')) }}">
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Hores</label>
                                <input name="hores" type="number" step="0.5" min="0.5" max="24" class="form-control" value="{{ old('hores') }}">
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Descripció</label>
                                <input name="descripcio" type="text" class="form-control" value="{{ old('descripcio') }}">
                            </div>
                            <button type="submit" class="btn btn-primary">Guardar</button>
                            <a href="{{ route('tickets.show', $ticket) }}" class="btn btn-danger">Cancel·lar</a>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
