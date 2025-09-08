<!DOCTYPE html>
<html>
<head>
    <title>Venda #{{ $sale->id }}</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
        }
        .header {
            text-align: center;
            margin-bottom: 20px;
        }
        .header h1 {
            margin: 0;
            font-size: 24px;
        }
        .details {
            margin-bottom: 20px;
        }
        .details table {
            width: 100%;
            border-collapse: collapse;
        }
        .details th, .details td {
            padding: 8px;
            border: 1px solid #ddd;
            text-align: left;
        }
        .items table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        .items th, .items td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
        }
        .total {
            margin-top: 20px;
            text-align: right;
            font-size: 16px;
        }
    </style>
</head>
<body>

    <div class="header">
        <h1>Detalhes da Venda</h1>
        <p>Venda #{{ $sale->id }}</p>
    </div>

    <div class="details">
        <table>
            <tr>
                <th>Cliente:</th>
                <td>{{ $sale->client->name ?? 'N/A' }}</td>
            </tr>
            <tr>
                <th>Data:</th>
                <td>{{ $sale->created_at->format('d/m/Y H:i:s') }}</td>
            </tr>
            <tr>
                <th>Método de Pagamento:</th>
                <td>{{ $sale->payment_method }}</td>
            </tr>
        </table>
    </div>

    <div class="items">
        <h3>Itens da Venda</h3>
        <table>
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

    <div class="total">
        <p><strong>Total da Venda: R$ {{ number_format($sale->total_amount, 2, ',', '.') }}</strong></p>
    </div>

</body>
</html>