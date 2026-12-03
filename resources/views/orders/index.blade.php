@extends('layouts.storefront')

@section('title', 'Meus pedidos | Mesa Aberta')

@section('store-content')
    <div class="page-heading">
        <div>
            <p class="eyebrow"><span></span> SUA HISTÓRIA À MESA</p>
            <h1>Meus pedidos</h1>
            <p>Acompanhe seus pedidos e reveja o que já experimentou.</p>
        </div>
        <a class="button-primary" href="{{ route('restaurants.index') }}">Explorar restaurantes</a>
    </div>

    <section class="order-list">
        @forelse ($orders as $order)
            <a class="order-card" href="{{ route('orders.show', $order) }}">
                <div>
                    <span class="order-reference">Pedido #{{ $order->id }}</span>
                    <h2>{{ $order->restaurant->name }}</h2>
                    <small>{{ $order->created_at->format('d/m/Y · H:i') }} · {{ $order->items->sum('quantity') }} itens</small>
                </div>
                <div class="order-card-end">
                    <span class="status-badge status-{{ $order->status }}">{{ $order->statusLabel() }}</span>
                    <strong>R$ {{ number_format((float) $order->subtotal, 2, ',', '.') }}</strong>
                </div>
            </a>
        @empty
            <div class="empty-state-card">
                <h2>Você ainda não fez pedidos</h2>
                <p>Escolha um restaurante e encontre algo especial no cardápio.</p>
                <a class="button-primary" href="{{ route('restaurants.index') }}">Conhecer restaurantes</a>
            </div>
        @endforelse
    </section>
    {{ $orders->links() }}
@endsection
