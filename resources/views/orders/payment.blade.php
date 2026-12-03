@extends('layouts.storefront')

@section('title', 'Pagamento do pedido #'.$order->id.' | Mesa Aberta')

@section('store-content')
    <a class="back-link" href="{{ route('orders.show', $order) }}">← Voltar ao pedido</a>
    <div class="page-heading payment-heading">
        <div>
            <p class="eyebrow"><span></span> PEDIDO #{{ $order->id }}</p>
            <h1>Pagamento</h1>
            <p>{{ $order->restaurant->name }} · Total R$ {{ number_format((float) $order->subtotal, 2, ',', '.') }}</p>
        </div>
        <span class="status-badge {{ $order->payment_status === 'paid' ? 'status-paid' : 'status-pending' }}">{{ $order->paymentStatusLabel() }}</span>
    </div>

    <div class="payment-layout">
        <section class="manager-card payment-methods">
            <h2>Como você prefere pagar?</h2>
            <p class="payment-disclaimer">Esta etapa registra sua preferência. Nenhuma cobrança online é feita e não pedimos dados de cartão.</p>

            @if ($order->payment_status === 'paid')
                <div class="payment-confirmation" role="status">
                    O restaurante confirmou o recebimento do pagamento.
                </div>
            @elseif ($order->payment_method)
                <div class="payment-confirmation" role="status">
                    Forma escolhida: <strong>{{ $order->paymentMethodLabel() }}</strong>.
                    Combine a conclusão do pagamento diretamente com o restaurante.
                </div>
            @endif

            @if ($order->payment_status === 'pending')
                <form class="payment-form" method="POST" action="{{ route('orders.payment.store', $order) }}">
                    @csrf
                    @php($selectedMethod = old('payment_method', $order->payment_method))
                    <label class="payment-choice">
                        <input type="radio" name="payment_method" value="pix" @checked($selectedMethod === 'pix') required>
                        <span class="payment-choice-icon" aria-hidden="true">⌁</span>
                        <span><strong>Pix</strong><small>Combine a chave e a confirmação diretamente com o restaurante.</small></span>
                    </label>
                    <label class="payment-choice">
                        <input type="radio" name="payment_method" value="card" @checked($selectedMethod === 'card')>
                        <span class="payment-choice-icon" aria-hidden="true">▰</span>
                        <span><strong>Cartão presencial</strong><small>O pagamento é combinado para a retirada ou entrega.</small></span>
                    </label>
                    <label class="payment-choice">
                        <input type="radio" name="payment_method" value="cash" @checked($selectedMethod === 'cash')>
                        <span class="payment-choice-icon" aria-hidden="true">R$</span>
                        <span><strong>Dinheiro</strong><small>Pagamento na entrega ou retirada. Combine o troco com o restaurante.</small></span>
                    </label>
                    @error('payment_method') <span class="field-error">{{ $message }}</span> @enderror
                    <button class="button-primary" type="submit">{{ $order->payment_method ? 'Atualizar forma de pagamento' : 'Confirmar forma de pagamento' }}</button>
                </form>
            @endif
        </section>

        <aside class="cart-summary payment-summary-card">
            <h2>Resumo do pedido</h2>
            @foreach ($order->items as $item)
                <div class="payment-item"><span>{{ $item->quantity }} × {{ $item->product_name }}</span><strong>R$ {{ number_format((float) $item->line_total, 2, ',', '.') }}</strong></div>
            @endforeach
            <div class="payment-total"><span>Total</span><strong>R$ {{ number_format((float) $order->subtotal, 2, ',', '.') }}</strong></div>
            <a class="button-secondary" href="{{ route('orders.show', $order) }}">Acompanhar pedido</a>
        </aside>
    </div>
@endsection
