@extends('app.layouts.template')

@section('title', 'Detalhes do Produto')

@section('content')
<div class="row mt-5">
    <div class="col-12 col-md-8 offset-md-2">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">{{ $product->name }}</h5>
                <div>
                    <a href="{{ route('products.edit', $product->id) }}" class="btn btn-sm btn-primary">Editar</a>
                    <form action="{{ route('products.destroy', $product->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Tem certeza que deseja excluir este produto?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-danger">Excluir</button>
                    </form>
                </div>
            </div>
            <div class="card-body">
                <p><strong>Nome:</strong> {{ $product->name }}</p>
                <p><strong>Categoria:</strong> {{ optional($product->category)->title ?? '—' }}</p>
                <p><strong>Preço:</strong> {{ $product->price !== null ? 'R$ ' . number_format($product->price, 2, ',', '.') : '—' }}</p>
                <p><strong>Status:</strong> {{ $product->active ? 'Ativo' : 'Inativo' }}</p>
                <p><strong>Descrição:</strong> {{ $product->description ?? '—' }}</p>
                <p><strong>Quantidade:</strong> {{ $product->quantity ?? '—' }}</p>
            </div>
            <div class="card-footer text-end">
                <a href="{{ route('products.index') }}" class="btn btn-secondary">Voltar</a>
            </div>
        </div>
    </div>
</div>
@endsection