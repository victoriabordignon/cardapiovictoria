@extends('layouts.storefront')

@section('title', $restaurant->name.' | Cardápio')

@section('store-content')
    <div class="restaurant-menu-heading">
        <div>
            <a class="back-link" href="{{ route('restaurants.index') }}">← Todos os restaurantes</a>
            <p class="eyebrow"><span></span> CARDÁPIO DA CASA</p>
            <h1>{{ $restaurant->name }}</h1>
            <p>Escolhas preparadas com ingredientes frescos e muito cuidado.</p>
        </div>
        <a class="button-secondary cart-link" href="{{ route('cart.index', $restaurant) }}">Ver pedido <span class="cart-count">{{ $cartCount }}</span></a>
    </div>

    <form class="menu-filters" method="GET" action="{{ route('restaurants.show', $restaurant) }}">
        <label class="sr-only" for="dish-search">Buscar prato ou ingrediente</label>
        <input id="dish-search" type="search" name="q" value="{{ request('q') }}" placeholder="Buscar prato ou ingrediente">
        <label class="sr-only" for="dish-category">Filtrar por categoria</label>
        <select id="dish-category" name="category">
            <option value="">Todas as categorias</option>
            @foreach ($categories as $category)
                <option value="{{ $category->id }}" @selected((string) request('category') === (string) $category->id)>{{ $category->name }}</option>
            @endforeach
        </select>
        <button class="button-primary" type="submit">Filtrar</button>
        @if (request()->hasAny(['q', 'category']))
            <a class="button-secondary" href="{{ route('restaurants.show', $restaurant) }}">Limpar</a>
        @endif
    </form>

    <section class="dish-grid" aria-label="Pratos do cardápio">
        @forelse ($products as $product)
            <article class="dish-card">
                @include('restaurants.partials.product-image', ['product' => $product, 'class' => 'dish-card-image'])
                <div class="dish-card-body">
                    <div class="dish-card-meta">
                        <span>{{ $product->category?->name ?? 'Da casa' }}</span>
                        @if ($product->preparation_minutes)
                            <span>{{ $product->preparation_minutes }} min</span>
                        @endif
                    </div>
                    <h2>{{ $product->name }}</h2>
                    <p>{{ $product->description }}</p>
                    <div class="dish-card-footer">
                        <strong>R$ {{ number_format((float) $product->price, 2, ',', '.') }}</strong>
                        <div class="dish-actions">
                            <a class="details-link" href="{{ route('restaurants.products.show', [$restaurant, $product]) }}">Detalhes</a>
                            <form method="POST" action="{{ route('cart.items.store', [$restaurant, $product]) }}">
                                @csrf
                                <button class="add-button" type="submit" aria-label="Adicionar {{ $product->name }} ao pedido">+</button>
                            </form>
                        </div>
                    </div>
                </div>
            </article>
        @empty
            <div class="empty-state-card">
                <h2>Nenhum prato corresponde à busca</h2>
                <p>Experimente outro termo ou remova os filtros para ver o cardápio completo.</p>
            </div>
        @endforelse
    </section>
    {{ $products->links() }}
@endsection
