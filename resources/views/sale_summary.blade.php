<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Resumo da Venda #{{ $sale->id }}</title>
    <style>
        body { font-family: sans-serif; }
        .container { width: 80%; margin: 0 auto; }
        .header { text-align: center; margin-bottom: 30px; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        th, td { border: 1px solid #ccc; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Resumo da Venda</h1>
            <p><strong>Venda #{{ $sale->id }}</strong></p>
            <p><strong>Data:</strong> {{ $sale->created_at->format('d/m/Y H:i') }}</p>
        </div>

        <p><strong>Vendedor:</strong> {{ $sale->user->name }}</p>
        <p><strong>Cliente:</strong> {{ $sale->client->name ?? 'N/A' }}</p>
        <p><strong>Valor Total:</strong> R$ {{ number_format($sale->total_amount, 2, ',', '.') }}</p>
        <p><strong>Forma de Pagamento:</strong> {{ ucfirst(str_replace('_', ' ', $sale->payment_method)) }}</p>

        <h3>Itens da Venda</h3>
        <table>
            <thead>
                <tr>
                    <th>Produto</th>
                    <th>Preço Unitário</th>
                    <th>Quantidade</th>
                    <th>Subtotal</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($sale->items as $item)
                <tr>
                    <td>{{ $item->product->name }}</td>
                    <td>R$ {{ number_format($item->price, 2, ',', '.') }}</td>
                    <td>{{ $item->quantity }}</td>
                    <td>R$ {{ number_format($item->price * $item->quantity, 2, ',', '.') }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>

        @if ($sale->installments->count() > 0)
        <h3>Parcelas</h3>
        <table>
            <thead>
                <tr>
                    <th>Parcela</th>
                    <th>Valor</th>
                    <th>Vencimento</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($sale->installments as $key => $installment)
                <tr>
                    <td>{{ $key + 1 }}</td>
                    <td>R$ {{ number_format($installment->amount, 2, ',', '.') }}</td>
                    <td>{{ \Carbon\Carbon::parse($installment->due_date)->format('d/m/Y') }}</td>
                    <td>{{ ucfirst($installment->status) }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
        @endif
    </div>
</body>
</html>