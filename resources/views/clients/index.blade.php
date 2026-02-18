<!DOCTYPE html>
<html>
<head>
    <title>Llistat de Projectes</title>
</head>
<body>
<h1>Llistat de Clients</h1>

<table border="1">
    <thead>
    <tr>
        <th>Nom</th>
        <th>CIF</th>
        <th>Email</th>
        <th>Telefon</th>
        <th>Nº Projectes</th>
        <th>Accions</th>
    </tr>
    </thead>
    <tbody>
    @foreach($clients as $client)
        <tr>
            <td>{{ $client->nom }}</td>
            <td>{{ $client->cif }}</td>
            <td>{{ $client->email_contacte }}</td>
            <td>{{ $client->telefon }}</td>
            <td>{{ $client->numProjectes }}</td>
        </tr>
    @endforeach
    </tbody>
</table>
</body>
