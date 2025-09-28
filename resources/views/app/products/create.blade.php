@extends('app.layouts.template')

@section('title', 'Cadastrar Produto')

@section('content')
    @component('app.components.form-product-create', ['categories' => $categories])
    @endcomponent
@endsection