<!DOCTYPE html>
<html>
<head>
    <title>{{ $projecte->nom }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="m-5">
<h1>Projecte: {{ $projecte->nom }}</h1>

<div>
    <a href="{{ route('clients.show') }}"></a><strong>Client: </strong>{{ $projecte->client_id }}<br>
    <strong>Gestor: </strong>{{ $projecte->gestor_id }}<br>
    <strong>Descripcio: </strong>{{ $projecte->descripcio }}<br>
    <strong>Data Inici: </strong>{{ $projecte->data_inici }}<br>
    <strong>Data de fi prevista: </strong>{{ $projecte->data_fi_prevista }}<br>
    <strong>Data de fi real: </strong>{{ $projecte->data_fi_real }}<br>
    <strong>Pressupost hores estimades: </strong>{{ $projecte->pressupost_hores_estimades }}<br>
    <strong>Pressupost hores reals: </strong>{{ $projecte->pressupost_hores_reals }}
</div>

</body>
</html>
