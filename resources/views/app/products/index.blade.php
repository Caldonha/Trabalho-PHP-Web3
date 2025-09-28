@extends('app.layouts.template')

@section('title', 'Visualizar Produtos')

@section('content')
    @component('app.components.table-product-index', ['products' => $products])
    @endcomponent
@endsection