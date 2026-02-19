<!DOCTYPE html>
<html>
<head>
    <title>Llistat de Projectes</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
<h1>Llistat de Projectes</h1>

{{-- Filtres del enunciado --}}
<form method="GET">
    <label>Filtrar per Client:</label>
    <select name="client_id">
        <option value="">Tots els clients</option>
        @foreach($clients as $client)
            <option value="{{ $client->id }}"
                {{ request('client_id') == $client->id ? 'selected' : '' }}>
                {{ $client->nom }}
            </option>
        @endforeach
    </select>

    <label>Filtrar per Estat:</label>
    <select name="estat">
        <option value="">Tots els estats</option>
        @foreach($estats as $estat)
            <option value="{{ $estat->value }}"
                {{ request('estat') == $estat->value ? 'selected' : '' }}>
                {{ $estat->value }}
            </option>
        @endforeach
    </select>

    <button type="submit">Filtrar</button>
</form>

{{-- Taula del enunciado --}}
<table border="1">
    <thead>
    <tr>
        <th>Codi Projecte</th>
        <th>Nom</th>
        <th>Client</th>
        <th>Gestor</th>
        <th>Estat</th>
        <th>Data Inici</th>
        <th>Hores Estimades</th>
        <th>Accions</th>
    </tr>
    </thead>
    <tbody>
    @forelse($projectes as $projecte)
        <tr>
            <td>{{ $projecte->codi_projecte }}</td>
            <td>{{ $projecte->nom }}</td>
            <td>{{ $projecte->client?->nom ?? 'N/A' }}</td>
            <td>{{ $projecte->gestor?->name ?? 'N/A' }}</td>
            <td>{{ $projecte->estat->value }}</td>
            <td>{{ $projecte->data_inici }}</td>
            <td>{{ $projecte->pressupost_hores_estimades }}h</td>
        </tr>
    @empty
        <tr>
            <td colspan="8">No hi ha projectes</td>
        </tr>
    @endforelse
    </tbody>
</table>

{{-- Paginació --}}
{{ $projectes->appends(request()->query())->links() }}
</body>
</html>
