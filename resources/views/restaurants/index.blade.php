@extends('layouts.storefront')

@section('title', 'Restaurantes | Mesa Aberta')

@section('store-content')
    <section class="store-hero">
        <p class="eyebrow"><span></span> FEITO COM CUIDADO, SERVIDO COM CARINHO</p>
        <h1>Descubra o sabor <em>da casa.</em></h1>
        <p>Explore cardápios de restaurantes independentes e encontre seu próximo prato favorito.</p>
    </section>

    <form class="restaurant-search" method="GET" action="{{ route('restaurants.index') }}">
        <label for="restaurant-search">Buscar restaurante</label>
        <div class="search-control">
            <input id="restaurant-search" type="search" name="q" value="{{ request('q') }}" placeholder="Digite o nome de um restaurante">
            <button class="button-primary" type="submit">Buscar</button>
        </div>
    </form>

    <section class="restaurant-grid" aria-label="Restaurantes disponíveis">
        @forelse ($restaurants as $restaurant)
            <a class="restaurant-card" href="{{ route('restaurants.show', $restaurant) }}">
                <div class="restaurant-card-art"><span>✳</span></div>
                <div class="restaurant-card-copy">
                    <span class="restaurant-card-eyebrow">CARDÁPIO DA CASA</span>
                    <h2>{{ $restaurant->name }}</h2>
                    <p>{{ $restaurant->products_count }} {{ $restaurant->products_count === 1 ? 'prato disponível' : 'pratos disponíveis' }}</p>
                    <span class="text-link">Explorar cardápio <b aria-hidden="true">→</b></span>
                </div>
            </a>
        @empty
            <div class="empty-state-card">
                <h2>Nenhum restaurante encontrado</h2>
                <p>Tente outro nome ou volte mais tarde para conhecer novos cardápios.</p>
            </div>
        @endforelse
    </section>
    {{ $restaurants->links() }}
@endsection
