@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-10">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h2>Nova Venda</h2>
                    <a href="{{ route('sales.index') }}" class="btn btn-secondary">Voltar</a>
                </div>
                <div class="card-body">
                    <form action="{{ route('sales.store') }}" method="POST">
                        @csrf
                        
                        <div class="form-group mb-3">
                            <label for="client_id">Cliente (Opcional)</label>
                            <select name="client_id" id="client_id" class="form-control">
                                <option value="">Selecione um cliente</option>
                                @foreach ($clients as $client)
                                    <option value="{{ $client->id }}" {{ old('client_id') == $client->id ? 'selected' : '' }}>
                                        {{ $client->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        
                        <div class="form-group mb-3">
                            <label for="payment_method">Forma de Pagamento</label>
                            <select name="payment_method" id="payment_method" class="form-control" required>
                                <option value="a_vista">À Vista</option>
                                <option value="cartao">Cartão de Crédito</option>
                                <option value="parcelado">Parcelado</option>
                            </select>
                        </div>

                        <div class="form-group mb-3">
                            <label for="total_amount_display">Valor Total:</label>
                            <h3 id="total_amount_display" class="text-success">R$ 0,00</h3>
                            <input type="hidden" name="total_amount" id="total_amount_input" value="0">
                        </div>
                        
                        <div id="installments_section" style="display: none;">
                            <h4>Parcelamento</h4>
                            <div class="form-group mb-3">
                                <label for="installments_count">Número de Parcelas</label>
                                <select name="installments_count" id="installments_count" class="form-control">
                                    @for ($i = 1; $i <= 12; $i++)
                                        <option value="{{ $i }}">{{ $i }}x</option>
                                    @endfor
                                </select>
                            </div>
                            <div id="installments_container"></div>
                        </div>

                        <hr>
                        
                        <h4>Itens da Venda</h4>
                        
                        <div class="form-group mb-3">
                            <label for="product_search">Buscar Produto</label>
                            <div class="input-group">
                                <input type="text" id="product_search" class="form-control" placeholder="Digite o nome do produto...">
                            </div>
                            <ul class="list-group mt-2" id="product_search_results" style="display: none; position: absolute; z-index: 1000; width: 95%;"></ul>
                        </div>
                        
                        <table class="table table-bordered" id="sale_items_table">
                            <thead>
                                <tr>
                                    <th>Produto</th>
                                    <th>Preço (R$)</th>
                                    <th>Quantidade</th>
                                    <th>Subtotal</th>
                                    <th>Ações</th>
                                </tr>
                            </thead>
                            <tbody>
                                </tbody>
                        </table>
                        
                        <button type="submit" class="btn btn-primary">Salvar Venda</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    $(document).ready(function() {
        let productRowIndex = 0;
        let timeout = null;

        // Lógica para a busca em tempo real (agora com autocomplete)
        $('#product_search').on('keyup', function() {
            clearTimeout(timeout);
            let query = $(this).val();
            let resultsContainer = $('#product_search_results');

            if (query.length > 2) {
                timeout = setTimeout(function() {
                    $.ajax({
                        url: "{{ route('products.search') }}",
                        method: "GET",
                        data: { query: query },
                        success: function(data) {
                            resultsContainer.empty();
                            if (data.length > 0) {
                                $.each(data, function(index, product) {
                                    resultsContainer.append(
                                        `<li class="list-group-item list-group-item-action product-item"
                                            data-id="${product.id}"
                                            data-name="${product.name}"
                                            data-price="${product.price}">
                                            ${product.name} - R$ ${parseFloat(product.price).toFixed(2).replace('.', ',')}
                                        </li>`
                                    );
                                });
                                resultsContainer.show();
                            } else {
                                resultsContainer.html('<li class="list-group-item">Nenhum produto encontrado.</li>').show();
                            }
                        }
                    });
                }, 500); // Espera 500ms para o usuário parar de digitar
            } else {
                resultsContainer.hide();
            }
        });

        // Lógica para Adicionar Produto à Tabela
        $(document).on('click', '.product-item', function() {
            const productId = $(this).data('id');
            const productName = $(this).data('name');
            const productPrice = $(this).data('price');
            const resultsContainer = $('#product_search_results');

            resultsContainer.hide();
            $('#product_search').val('');

            productRowIndex++;
            let newRow = `
                <tr>
                    <td><input type="hidden" name="items[${productRowIndex}][product_id]" value="${productId}">${productName}</td>
                    <td><input type="number" name="items[${productRowIndex}][price]" class="form-control product-price" value="${productPrice}" step="0.01" readonly></td>
                    <td><input type="number" name="items[${productRowIndex}][quantity]" class="form-control product-quantity" value="1" min="1"></td>
                    <td><span class="subtotal-display">R$ ${parseFloat(productPrice).toFixed(2).replace('.', ',')}</span></td>
                    <td><button type="button" class="btn btn-danger btn-sm remove-item">Remover</button></td>
                </tr>
            `;
            $('#sale_items_table tbody').append(newRow);
            calculateTotal();
        });

        // Lógica para Remover Produtos e Recalcular Total
        $(document).on('click', '.remove-item', function() {
            $(this).closest('tr').remove();
            calculateTotal();
        });

        // Lógica para Recalcular o Total da Venda
        $(document).on('change keyup', '.product-quantity', function() {
            const row = $(this).closest('tr');
            const price = parseFloat(row.find('.product-price').val() || 0);
            const quantity = parseInt(row.find('.product-quantity').val() || 0);

            const subtotal = price * quantity;
            row.find('.subtotal-display').text(`R$ ${subtotal.toFixed(2).replace('.', ',')}`);
            calculateTotal();
        });

        function calculateTotal() {
            let total = 0;
            $('#sale_items_table tbody tr').each(function() {
                const price = parseFloat($(this).find('.product-price').val() || 0);
                const quantity = parseInt($(this).find('.product-quantity').val() || 0);
                total += price * quantity;
            });
            $('#total_amount_display').text(`R$ ${total.toFixed(2).replace('.', ',')}`);
            $('#total_amount_input').val(total.toFixed(2));
            generateInstallments(total);
        }

        // Lógica para Mostrar/Esconder Seção de Parcelas
        $('#payment_method').change(function() {
            if ($(this).val() === 'parcelado') {
                $('#installments_section').show();
                generateInstallments($('#total_amount_input').val());
            } else {
                $('#installments_section').hide();
            }
        });

        // Lógica para Gerar as Parcelas
        $('#installments_count').change(function() {
            generateInstallments($('#total_amount_input').val());
        });

        function generateInstallments(total) {
            const count = parseInt($('#installments_count').val());
            const container = $('#installments_container');
            container.empty();
            if (count > 0 && total > 0) {
                const installmentAmount = total / count;
                let dueDate = new Date();
                for (let i = 1; i <= count; i++) {
                    dueDate.setMonth(dueDate.getMonth() + 1);
                    const dueDateString = dueDate.toISOString().slice(0, 10);
                    let installmentInput = `
                        <div class="form-group mb-2">
                            <label>Parcela ${i} (Vencimento)</label>
                            <input type="text" class="form-control" value="R$ ${installmentAmount.toFixed(2).replace('.', ',')}" readonly>
                            <input type="hidden" name="installments[${i}][amount]" value="${installmentAmount.toFixed(2)}">
                            <input type="date" name="installments[${i}][due_date]" class="form-control" value="${dueDateString}">
                        </div>
                    `;
                    container.append(installmentInput);
                }
            }
        }
    });
</script>
@endsection