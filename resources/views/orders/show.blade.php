@extends('layouts.storefront')

@section('title', 'Pedido #'.$order->id.' | Mesa Aberta')

@section('store-content')
    <a class="back-link" href="{{ route('orders.index') }}">← Voltar aos meus pedidos</a>
    <div class="page-heading order-detail-heading">
        <div>
            <p class="eyebrow"><span></span> PEDIDO #{{ $order->id }}</p>
            <h1>{{ $order->restaurant->name }}</h1>
            <p>{{ $order->created_at->format('d/m/Y às H:i') }}</p>
        </div>
        <span class="status-badge status-{{ $order->status }}">{{ $order->statusLabel() }}</span>
    </div>

    <section class="manager-card order-detail-card">
        <h2>Itens do pedido</h2>
        @foreach ($order->items as $item)
            <div class="order-line">
                <span>{{ $item->quantity }} × {{ $item->product_name }}</span>
                <strong>R$ {{ number_format((float) $item->line_total, 2, ',', '.') }}</strong>
            </div>
        @endforeach
        <div class="order-total"><span>Total</span><strong>R$ {{ number_format((float) $order->subtotal, 2, ',', '.') }}</strong></div>
        <div class="payment-summary">
            <div><span>Forma de pagamento</span><strong>{{ $order->paymentMethodLabel() ?? 'Ainda não escolhida' }}</strong></div>
            <div><span>Status do pagamento</span><strong>{{ $order->paymentStatusLabel() }}</strong></div>
            @if ($order->payment_status === 'pending')
                <a class="button-secondary" href="{{ route('orders.payment', $order) }}">{{ $order->payment_method ? 'Alterar forma de pagamento' : 'Escolher forma de pagamento' }}</a>
            @endif
        </div>
        @if ($order->notes)
            <div class="order-notes"><strong>Suas observações</strong><p>{{ $order->notes }}</p></div>
        @endif
    </section>
    <a class="button-secondary" href="{{ route('restaurants.show', $order->restaurant) }}">Voltar ao restaurante</a>
@endsection
