<div class="form-group mb-3">
    <label for="name">Nome do Cliente</label>
    <input type="text" name="name" id="name" class="form-control" value="{{ old('name', $client->name ?? '') }}" required>
</div>

<div class="form-group mb-3">
    <label for="email">E-mail (Opcional)</label>
    <input type="email" name="email" id="email" class="form-control" value="{{ old('email', $client->email ?? '') }}">
</div>

<div class="form-group mb-3">
    <label for="phone">Telefone (Opcional)</label>
    <input type="text" name="phone" id="phone" class="form-control" value="{{ old('phone', $client->phone ?? '') }}">
</div>