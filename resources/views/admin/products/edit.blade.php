@extends('layouts.admin')

@section('title', 'Editar produto | Meu Cardápio')

@section('admin-content')
    <div class="admin-heading">
        <div>
            <p class="admin-eyebrow">SEU CARDÁPIO</p>
            <h1>Editar produto</h1>
            <p>Atualize os dados de “{{ $product->name }}”.</p>
        </div>
        <a class="button-secondary" href="{{ route('admin.products.index') }}">Voltar aos produtos</a>
    </div>

    <section class="manager-card">
        <form class="manager-form" method="POST" action="{{ route('admin.products.update', $product) }}" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            @include('admin.products._form-fields', ['product' => $product])
            <div class="row-actions">
                <button class="button-primary" type="submit">Salvar alterações</button>
                <a class="button-secondary" href="{{ route('admin.products.index') }}">Cancelar</a>
            </div>
        </form>
    </section>
@endsection
