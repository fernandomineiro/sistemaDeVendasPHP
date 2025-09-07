@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h2>Editar Produto</h2>
                </div>
                <div class="card-body">
                    <form action="{{ route('products.update', $product->id) }}" method="POST">
                        @csrf
                        @method('PUT')
                        @include('products.form', ['product' => $product])
                        <button type="submit" class="btn btn-primary mt-3">Atualizar</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection