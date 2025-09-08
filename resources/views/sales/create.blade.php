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
                    @if (session('success'))
                        <div class="alert alert-success">{{ session('success') }}</div>
                    @endif
                    @if (session('error'))
                        <div class="alert alert-danger">{{ session('error') }}</div>
                    @endif

                    <form action="{{ route('sales.addItem') }}" method="POST" class="mb-4">
                        @csrf
                        <h4>Adicionar Produto</h4>
                        <div class="row">
                            <div class="col-md-6">
                                <label for="product_id" class="form-label">Produto</label>
                                <select name="product_id" id="product_id" class="form-control" required>
                                    <option value="">Selecione um produto</option>
                                    @foreach($products as $product)
                                        <option value="{{ $product->id }}">{{ $product->name }} (R$ {{ number_format($product->price, 2, ',', '.') }})</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label for="quantity" class="form-label">Quantidade</label>
                                <input type="number" name="quantity" id="quantity" class="form-control" value="1" min="1" required>
                            </div>
                            <div class="col-md-2 d-flex align-items-end">
                                <button type="submit" class="btn btn-primary w-100">Adicionar</button>
                            </div>
                        </div>
                    </form>

                    <hr>

                    <form action="{{ route('sales.store') }}" method="POST">
                        @csrf

                        <div class="form-group mb-3">
                            <label for="client_id">Cliente (Opcional)</label>
                            <select name="client_id" id="client_id" class="form-control">
                                <option value="">Selecione um cliente</option>
                                @foreach ($clients as $client)
                                    <option value="{{ $client->id }}">{{ $client->name }}</option>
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

                        <h4>Itens da Venda</h4>
                        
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
                                @php
                                    $totalAmount = 0;
                                @endphp
                                @forelse ($saleItems as $index => $item)
                                    @php
                                        $subtotal = $item['price'] * $item['quantity'];
                                        $totalAmount += $subtotal;
                                    @endphp
                                    <tr>
                                        <td>{{ $item['name'] }}</td>
                                        <td>R$ {{ number_format($item['price'], 2, ',', '.') }}</td>
                                        <td>{{ $item['quantity'] }}</td>
                                        <td>R$ {{ number_format($subtotal, 2, ',', '.') }}</td>
                                        <td>
                                            <form action="{{ route('sales.removeItem', $index) }}" method="POST">
                                                @csrf
                                                <button type="submit" class="btn btn-danger btn-sm">Remover</button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="text-center">Nenhum item adicionado.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                        
                        <div class="form-group mb-3">
                            <label for="total_amount_display">Valor Total:</label>
                            <h3 id="total_amount_display" class="text-success">R$ {{ number_format($totalAmount, 2, ',', '.') }}</h3>
                            <input type="hidden" name="total_amount" id="total_amount_input" value="{{ $totalAmount }}">
                        </div>
                        
                        <button type="submit" class="btn btn-primary">Salvar Venda</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection