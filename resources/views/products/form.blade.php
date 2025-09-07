<div class="form-group mb-3">
    <label for="name">Nome do Produto</label>
    <input type="text" name="name" id="name" class="form-control" value="{{ old('name', $product->name ?? '') }}" required>
</div>

<div class="form-group mb-3">
    <label for="description">Descrição</label>
    <textarea name="description" id="description" class="form-control">{{ old('description', $product->description ?? '') }}</textarea>
</div>

<div class="form-group mb-3">
    <label for="price">Preço</label>
    <input type="number" name="price" id="price" class="form-control" value="{{ old('price', $product->price ?? '') }}" step="0.01" required>
</div>