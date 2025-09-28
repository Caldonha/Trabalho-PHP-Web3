@extends('app.layouts.template')

@section('title', 'Detalhes da Categoria')

@section('content')
<div class="row mt-5 pt-5">
    <div class="col">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item active" aria-current="page">Detalhes</li>
            </ol>
        </nav>
    </div>
</div>
<div class="row mt-3 mb-5">
    <div class="col-12 col-md-10 col-lg-8 mx-auto">
        <div class="card shadow-sm">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Detalhes da Categoria</h5>
                <div class="d-flex gap-2">
                    <a href="{{ route('categories.edit', $category) }}" class="btn btn-sm btn-primary">Editar</a>
                    <form action="{{ route('categories.destroy', $category) }}" method="POST" class="d-inline" onsubmit="return confirm('Tem certeza que deseja excluir?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-danger">Excluir</button>
                    </form>
                    <a href="{{ route('categories.index') }}" class="btn btn-sm btn-secondary">Voltar</a>
                </div>
            </div>
            <div class="card-body">
                <div class="row g-4">
                    <div class="col-12 col-md-8">
                        <h3 class="mb-2">{{ $category->title }}</h3>
                        @if($category->description)
                            <p class="text-muted">{{ $category->description }}</p>
                        @else
                            <p class="text-muted">— Sem descrição —</p>
                        @endif
                    </div>
                    <div class="col-12 col-md-4">
                        @php($hex = $category->color ? ('#' . ltrim($category->color, '#')) : null)
                        <div class="d-flex align-items-center gap-2 mb-2">
                            <span class="fw-semibold">Status:</span>
                            @php($isActive = ($category->active ?? true))
                            <span class="badge {{ $isActive ? 'bg-success' : 'bg-secondary' }}">{{ $isActive ? 'Ativa' : 'Inativa' }}</span>
                        </div>
                        <div class="d-flex align-items-center gap-2">
                            <span class="fw-semibold">Cor:</span>
                            <span class="d-inline-block rounded-circle" style="width: 18px; height: 18px; background-color: {{ $hex ?? 'transparent' }}; border: 1px solid #888;"></span>
                            <span class="text-muted">{{ $hex ?? '—' }}</span>
                        </div>
                    </div>
                </div>
                <hr>
                <div class="row g-3">
                    <div class="col-12 col-md-6">
                        <small class="text-muted">Criado em:</small>
                        <div>{{ $category->created_at?->format('d/m/Y H:i') }}</div>
                    </div>
                    <div class="col-12 col-md-6">
                        <small class="text-muted">Atualizado em:</small>
                        <div>{{ $category->updated_at?->format('d/m/Y H:i') }}</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection