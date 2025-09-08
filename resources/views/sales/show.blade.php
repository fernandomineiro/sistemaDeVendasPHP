@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-10">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h2>Detalhes da Venda #{{ $sale->id }}</h2>
                    <a href="{{ route('sales.index') }}" class="btn btn-secondary">Voltar</a>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <strong>Vendedor:</strong> {{ $sale->user?->name ?? 'N/A' }}
                    </div>
                    <div class="mb-3">
                        <strong>Cliente:</strong> {{ $sale->client->name ?? 'N/A' }}
                    </div>
                    <div class="mb-3">
                        <strong>Valor Total:</strong> R$ {{ number_format($sale->total_amount, 2, ',', '.') }}
                    </div>
                    <div class="mb-3">
                        <strong>Forma de Pagamento:</strong> {{ ucfirst(str_replace('_', ' ', $sale->payment_method)) }}
                    </div>

                    <hr>

                    <h4>Itens da Venda</h4>
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>Produto</th>
                                <th>Preço (R$)</th>
                                <th>Quantidade</th>
                                <th>Subtotal (R$)</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($sale->saleItems as $item)
                                <tr>
                                    <td>{{ $item->product->name }}</td>
                                    <td>{{ number_format($item->price, 2, ',', '.') }}</td>
                                    <td>{{ $item->quantity }}</td>
                                    <td>{{ number_format($item->price * $item->quantity, 2, ',', '.') }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection