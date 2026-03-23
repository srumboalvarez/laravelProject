@extends('layouts.app')
@vite(['resources/css/app.css', 'resources/js/app.js'])
@section('content')
    <div class="m-5">
        <h1>Ticket: {{ $ticket->codi_ticket }}</h1>

        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        @if($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach
                </ul>
            </div>
        @endif

        <table class="table table-striped text-center">
            <thead>
            <tr>
                <th>Projecte</th>
                <th>Creador</th>
                <th>Assignat a</th>
                <th>Titol</th>
                <th>Descripcio</th>
                <th>Hores Estimades</th>
                <th>Hores Reals</th>
                <th>Data Creacio</th>
                <th>Data Deadline</th>
                <th>Data Tancament</th>
                <th>Estat</th>
                <th>Ticket Pare</th>
            </tr>
            </thead>
            <tbody>
            <tr>
                <td>{{ $ticket->projecte->nom }}</td>
                <td>{{ $ticket->creador->name }}</td>
                <td>{{ $ticket->developer?->name ?? '—' }}</td>
                <td>{{ $ticket->titol }}</td>
                <td>{{ $ticket->descripcio }}</td>
                <td>{{ $ticket->hores_estimades }}</td>
                <td>{{ $ticket->hores_reals }}</td>
                <td>{{ $ticket->data_creacio }}</td>
                <td>{{ $ticket->data_deadline }}</td>
                <td>{{ $ticket->data_tancament }}</td>
                <td>{{ $ticket->estat->value }}</td>
                <td>{{ $ticket->pare?->codi_ticket ?? '—' }}</td>
            </tr>
            </tbody>
        </table>

        {{-- ASSIGNAR DEV - Bloc A --}}
        @can('update', $ticket)
            @if($ticket->estat === \App\EstatTicketEnum::NOU)
                <div class="card mb-4">
                    <div class="card-body">
                        <h5>Assignar Desenvolupador</h5>
                        <form method="POST" action="{{ route('tickets.assignar', $ticket) }}" class="row g-2">
                            @csrf
                            <div class="col-md-6">
                                <select name="developer_id" class="form-select">
                                    <option value="">-- Selecciona un dev --</option>
                                    @foreach($ticket->projecte->desenvolupadors as $dev)
                                        <option value="{{ $dev->id }}">{{ $dev->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-auto">
                                <button type="submit" class="btn btn-primary">Assignar</button>
                            </div>
                        </form>
                    </div>
                </div>
            @endif
        @endcan

        {{-- CANVIAR ESTAT - Bloc B --}}
        @can('update', $ticket)
            @php
                $user = auth()->user();
                $estat = $ticket->estat;
                $nextEstat = null;
                if ($estat === \App\EstatTicketEnum::ASSIGNAT && $user->isDev() && $ticket->developer_id === $user->id)
                    $nextEstat = \App\EstatTicketEnum::EN_PROGRES;
                elseif ($estat === \App\EstatTicketEnum::EN_PROGRES && $user->isDev() && $ticket->developer_id === $user->id)
                    $nextEstat = \App\EstatTicketEnum::EN_REVISIO;
                elseif ($estat === \App\EstatTicketEnum::EN_REVISIO && ($user->isGestor() || $user->isAdmin()))
                    $nextEstat = \App\EstatTicketEnum::TANCAT;
            @endphp
            @if($nextEstat)
                <form method="POST" action="{{ route('tickets.estat', $ticket) }}" class="mb-3">
                    @csrf
                    <input type="hidden" name="estat" value="{{ $nextEstat->value }}">
                    <button type="submit" class="btn btn-success">Avançar estat → {{ $nextEstat->value }}</button>
                </form>
            @endif
        @endcan

        {{-- SUBTASQUES (FILLS) - Bloc C --}}
        @if($ticket->fills->count() > 0)
            <h4 class="mt-4">Subtasques</h4>
            <table class="table table-sm table-bordered text-center">
                <thead><tr><th>Codi</th><th>Titol</th><th>Estat</th></tr></thead>
                <tbody>
                @foreach($ticket->fills as $fill)
                    <tr style="cursor:pointer" onclick="window.location='{{ route('tickets.show', $fill) }}'">
                        <td>{{ $fill->codi_ticket }}</td>
                        <td>{{ $fill->titol }}</td>
                        <td>{{ $fill->estat->value }}</td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        @endif

        {{-- REGISTRES DE TEMPS - Bloc D --}}
        <h4 class="mt-4">Registres de Temps</h4>
        <a href="{{ route('registres.create', $ticket) }}" class="btn btn-sm btn-outline-primary mb-2">+ Afegir hores</a>
        @if($ticket->registresTemps->count() > 0)
            <table class="table table-sm table-striped text-center">
                <thead><tr><th>Usuari</th><th>Data</th><th>Hores</th><th>Descripció</th><th></th></tr></thead>
                <tbody>
                @foreach($ticket->registresTemps as $registre)
                    <tr>
                        <td>{{ $registre->user->name }}</td>
                        <td>{{ $registre->data }}</td>
                        <td>{{ $registre->hores }}</td>
                        <td>{{ $registre->descripcio }}</td>
                        <td>
                            @if(auth()->user()->isAdmin() || auth()->user()->isGestor() || $registre->user_id === auth()->id())
                                <form method="POST" action="{{ route('registres.destroy', $registre) }}" onsubmit="return confirm('Eliminar registre?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger">Eliminar</button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        @else
            <p class="text-muted">Sense registres de temps.</p>
        @endif

        {{-- COMENTARIS --}}
        <h4 class="mt-4">Comentaris</h4>
        <table class="table table-striped text-center">
            <thead>
            <tr>
                <th>Autor</th>
                <th>Text</th>
                <th>Accions</th>
            </tr>
            </thead>
            <tbody>
            @foreach($ticket->comentaris as $comentari)
                <tr>
                    <td>{{ $comentari->autor_id }}</td>
                    <td>{{ $comentari->text }}</td>
                    <td>
                        @can('delete', $comentari)
                            <form method="POST" action="{{ route('comentaris.destroy', $comentari) }}" onsubmit="return confirm('Segur que vols eliminar aquest comentari?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger">Eliminar</button>
                            </form>
                        @endcan
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>

        <br>
        <a class="btn btn-primary" href="{{ route('projectes.index') }}">← Tornar</a>
        <a class="btn btn-primary" href="{{ route('comentaris.create', $ticket) }}">Afegir Comentari</a>
        @can('update', $ticket)
            <a class="btn btn-warning" href="{{ route('tickets.edit', $ticket) }}">Editar</a>
        @endcan
    </div>
@endsection
