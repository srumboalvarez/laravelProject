<!DOCTYPE html>
<html>
<head>
    <title>Crear Client</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="m-5">
<div>
    <h2>Crear client</h2>

    <form action="{{ route('clients.store') }}" method="POST" class="container mt-4">
        @csrf
        @include('clients.form', ['client' => null, 'buttonText' => 'Guardar'])
    </form>
</div>

</body>
</html>
