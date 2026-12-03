@extends('layouts.storefront')

@section('title', 'Pedido confirmado | Mesa Aberta')

@section('store-content')
    <section class="purchase-success">
        <div class="purchase-success-icon" aria-hidden="true">
            <svg viewBox="0 0 24 24" fill="none">
                <path d="m6 12.5 4 4L18.5 8" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
            </svg>
        </div>
        <p class="eyebrow"><span></span> PEDIDO #{{ $order->id }}</p>
        <h1>Obrigado pela compra!</h1>
        <p class="purchase-success-lead">
            Seu pedido no <strong>{{ $order->restaurant->name }}</strong> foi realizado com sucesso.
        </p>

        <div class="purchase-success-details" role="status">
            <div>
                <span>Forma de pagamento</span>
                <strong>{{ $order->paymentMethodLabel() }}</strong>
            </div>
            <div>
                <span>Total do pedido</span>
                <strong>R$ {{ number_format((float) $order->subtotal, 2, ',', '.') }}</strong>
            </div>
            @if ($order->payment_status === 'paid')
                <p>O restaurante confirmou o recebimento do pagamento. Agradecemos a preferência!</p>
            @else
                <p>Sua forma de pagamento foi registrada. Combine a conclusão do pagamento diretamente com o restaurante.</p>
            @endif
        </div>

        <div class="purchase-success-actions">
            <a class="button-primary" href="{{ route('orders.show', $order) }}">Acompanhar pedido</a>
            <a class="button-secondary" href="{{ route('restaurants.index') }}">Voltar aos restaurantes</a>
        </div>

        @if ($order->payment_status === 'pending')
            <a class="purchase-success-edit" href="{{ route('orders.payment', $order) }}">Alterar forma de pagamento</a>
        @endif
    </section>
@endsection
