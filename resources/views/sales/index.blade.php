@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-10">
            <div class="card">
       <div class="card-header d-flex justify-content-between align-items-center">
    <h2>Listagem de Vendas</h2>
    <a href="{{ route('sales.create') }}" class="btn btn-primary">Nova Venda</a>
</div>

<div class="card-body">
    <form action="{{ route('sales.index') }}" method="GET" class="mb-4">
        <div class="row g-3 align-items-end">
            <div class="col-md-4">
                <label for="client_id" class="form-label">Cliente</label>
                <select name="client_id" id="client_id" class="form-control">
                    <option value="">Todos os Clientes</option>
                    @foreach($clients as $client)
                        <option value="{{ $client->id }}" {{ request('client_id') == $client->id ? 'selected' : '' }}>
                            {{ $client->name }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <label for="start_date" class="form-label">Data Inicial</label>
                <input type="date" name="start_date" id="start_date" class="form-control" value="{{ request('start_date') }}">
            </div>
            <div class="col-md-3">
                <label for="end_date" class="form-label">Data Final</label>
                <input type="date" name="end_date" id="end_date" class="form-control" value="{{ request('end_date') }}">
            </div>
            <div class="col-md-2 d-grid">
                <button type="submit" class="btn btn-info">Filtrar</button>
            </div>
        </div>
    </form>
            </div>
        </div>
    </div>
</div>
@endsection