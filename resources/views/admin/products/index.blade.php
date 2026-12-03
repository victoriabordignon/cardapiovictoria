@extends('layouts.admin')

@section('title', 'Produtos | Meu Cardápio')

@section('admin-content')
    <div class="admin-heading">
        <div>
            <p class="admin-eyebrow">SEU CARDÁPIO</p>
            <h1>Produtos</h1>
            <p>Cadastre produtos, preços e disponibilidade.</p>
        </div>
    </div>

    <section class="manager-card">
        <h2>Novo produto</h2>
        <form class="manager-form" method="POST" action="{{ route('admin.products.store') }}" enctype="multipart/form-data">
            @csrf
            @include('admin.products._form-fields', ['product' => null])
            <button class="button-primary" type="submit">Adicionar produto</button>
        </form>
    </section>

    <section class="manager-card">
        <h2>Produtos cadastrados <span class="count-label">{{ $products->count() }}</span></h2>
        @forelse ($products as $product)
            <div class="manager-row">
                <div class="manager-product">
                    @include('restaurants.partials.product-image', ['product' => $product, 'class' => 'manager-image'])
                    <div class="manager-row-copy">
                        <strong>{{ $product->name }} <span class="product-price">R$ {{ number_format((float) $product->price, 2, ',', '.') }}</span></strong>
                        <small>{{ $product->category?->name ?? 'Sem categoria' }} · {{ $product->is_available ? 'Disponível' : 'Indisponível' }}@if ($product->preparation_minutes) · {{ $product->preparation_minutes }} min @endif</small>
                    </div>
                </div>
                <div class="row-actions">
                    <a class="button-secondary" href="{{ route('admin.products.edit', $product) }}">Editar</a>
                    <form method="POST" action="{{ route('admin.products.destroy', $product) }}" onsubmit="return confirm('Excluir este produto? Esta ação não pode ser desfeita.');">
                        @csrf
                        @method('DELETE')
                        <button class="button-danger" type="submit">Excluir</button>
                    </form>
                </div>
            </div>
        @empty
            <p class="empty-state">Nenhum produto cadastrado. Use o formulário acima para adicionar o primeiro.</p>
        @endforelse
    </section>
@endsection
