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

@push('scripts')
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery.mask/1.14.16/jquery.mask.min.js"></script>
<script>
    $(document).ready(function(){
        $('#price_mask').mask('000.000.000.000.000,00', {reverse: true, placeholder: "0,00"});
    });
</script>
@endpush