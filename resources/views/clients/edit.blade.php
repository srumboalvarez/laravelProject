<!DOCTYPE html>
<html>
<head>
    <title>Editar Client</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="m-5">
<div>
    <h2>Editar client</h2>

    <form action="{{ route('clients.update', $client) }}" method="POST" class="container mt-4">
        @csrf
        @method('PUT')
        @include('clients.form', ['client' => $client, 'buttonText' => 'Guardar'])
    </form>
</div>
</body>
</html>
