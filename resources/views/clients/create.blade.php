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
        <div class="mb-3">
            <label class="form-label">Nom</label>
            <input name="nom" type="text" class="form-control">
        </div>

        <div class="mb-3">
            <label class="form-label">CIF</label>
            <input name="cif" type="text" class="form-control">
        </div>

        <div class="mb-3">
            <label class="form-label">E-mail</label>
            <input name="email_contacte" type="email" class="form-control">
        </div>

        <div class="mb-3">
            <label class="form-label">Telefon</label>
            <input name="telefon" type="text" class="form-control">
        </div>

        <div class="mb-3">
            <label class="form-label">Direccio</label>
            <input name="direccio" type="text" class="form-control">
        </div>

        <button type="submit" class="btn btn-primary">
            Guardar
        </button>

        <a href="{{ route('clients.index') }}" class="btn btn-danger">Cancelar</a>
    </form>
</div>

</body>
</html>
