@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h2>Dashboard</h2>
                </div>
                <div class="card-body">
                    <div class="row text-center mb-4">
                        <div class="col-md-3">
                            <div class="card bg-primary text-white">
                                <div class="card-body">
                                    <h5 class="card-title">Total de Vendas</h5>
                                    <h1 class="card-text">{{ $totalSalesCount }}</h1>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-md-3">
                            <div class="card bg-success text-white">
                                <div class="card-body">
                                    <h5 class="card-title">Valor Total Arrecadado</h5>
                                    <h1 class="card-text">R$ {{ number_format($totalSalesAmount, 2, ',', '.') }}</h1>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-3">
                            <div class="card bg-info text-white">
                                <div class="card-body">
                                    <h5 class="card-title">Total de Clientes</h5>
                                    <h1 class="card-text">{{ $totalClientsCount }}</h1>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-3">
                            <div class="card bg-warning text-white">
                                <div class="card-body">
                                    <h5 class="card-title">Total de Produtos</h5>
                                    <h1 class="card-text">{{ $totalProductsCount }}</h1>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <hr>

                    <h4>Últimas Vendas</h4>
                    <table class="table table-striped mt-3">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Cliente</th>
                                <th>Valor Total</th>
                                <th>Data</th>
                                <th>Ações</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($latestSales as $sale)
                            <tr>
                                <td>{{ $sale->id }}</td>
                                <td>{{ $sale->client->name ?? 'N/A' }}</td>
                                <td>R$ {{ number_format($sale->total_amount, 2, ',', '.') }}</td>
                                <td>{{ $sale->created_at->format('d/m/Y') }}</td>
                                <td>
                                    <a href="{{ route('sales.show', $sale->id) }}" class="btn btn-sm btn-info">Ver</a>
                                    <a href="{{ route('sales.edit', $sale->id) }}" class="btn btn-sm btn-warning">Editar</a>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="5" class="text-center">Nenhuma venda recente encontrada.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection