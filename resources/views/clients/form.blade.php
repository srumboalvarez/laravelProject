<div class="mb-3">
    <label class="form-label">Nom</label>
    <input name="nom" type="text" class="form-control"
           value="{{ old('nom', $client->nom ?? '') }}">
</div>

<div class="mb-3">
    <label class="form-label">CIF</label>
    <input name="cif" type="text" class="form-control"
           value="{{ old('cif', $client->cif ?? '') }}">
</div>

<div class="mb-3">
    <label class="form-label">E-mail</label>
    <input name="email_contacte" type="email" class="form-control"
           value="{{ old('email_contacte', $client->email_contacte ?? '') }}">
</div>

<div class="mb-3">
    <label class="form-label">Telefon</label>
    <input name="telefon" type="text" class="form-control"
           value="{{ old('telefon', $client->telefon ?? '') }}">
</div>

<div class="mb-3">
    <label class="form-label">Direccio</label>
    <input name="direccio" type="text" class="form-control"
           value="{{ old('direccio', $client->direccio ?? '') }}">
</div>

@if(isset($client))
    <div class="mb-3">
        <label class="form-label">Actiu</label>
        <select name="actiu" class="form-select">
            <option value="1" {{ old('actiu', $client->actiu ?? 1) ? 'selected' : '' }}>Si</option>
            <option value="0" {{ old('actiu', $client->actiu ?? 1) ? '' : 'selected' }}>No</option>
        </select>
    </div>
@endif

<button type="submit" class="btn btn-primary">
    {{ $buttonText ?? 'Guardar' }}
</button>

<a href="{{ route('clients.index') }}" class="btn btn-danger">Cancelar</a>
