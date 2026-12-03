@extends('layouts.storefront')

@section('title', $product->name.' | '.$restaurant->name)

@section('store-content')
    <a class="back-link" href="{{ route('restaurants.show', $restaurant) }}">← Voltar ao cardápio de {{ $restaurant->name }}</a>
    <article class="dish-detail">
        @include('restaurants.partials.product-image', ['product' => $product, 'class' => 'dish-detail-image'])
        <div class="dish-detail-copy">
            <p class="eyebrow"><span></span> {{ $product->category?->name ?? 'ESPECIALIDADE DA CASA' }}</p>
            <h1>{{ $product->name }}</h1>
            <p class="dish-detail-description">{{ $product->description }}</p>
            <div class="dish-detail-price">R$ {{ number_format((float) $product->price, 2, ',', '.') }}</div>
            @if ($product->preparation_minutes)
                <p class="detail-fact"><strong>Tempo de preparo</strong><span>aprox. {{ $product->preparation_minutes }} minutos</span></p>
            @endif
            @if ($product->ingredients)
                <p class="detail-fact"><strong>Ingredientes</strong><span>{{ $product->ingredients }}</span></p>
            @endif
            @if ($product->allergens)
                <p class="detail-fact"><strong>Alergênicos</strong><span>{{ $product->allergens }}</span></p>
            @endif
            @if ($product->preparation_instructions)
                <section class="preparation-steps">
                    <h2>Modo de preparo</h2>
                    <div>{!! nl2br(e($product->preparation_instructions)) !!}</div>
                </section>
            @endif
            <form method="POST" action="{{ route('cart.items.store', [$restaurant, $product]) }}">
                @csrf
                <button class="button-primary" type="submit">Adicionar ao pedido</button>
                <a class="button-secondary" href="{{ route('cart.index', $restaurant) }}">Ver pedido ({{ $cartCount }})</a>
            </form>
        </div>
    </article>
@endsection
