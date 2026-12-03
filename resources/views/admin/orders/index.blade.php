@extends('layouts.admin')

@section('title', 'Pedidos recebidos | Meu Restaurante')

@section('admin-content')
    <div class="admin-heading">
        <div>
            <p class="admin-eyebrow">ATENDIMENTO</p>
            <h1>Pedidos recebidos</h1>
            <p>Acompanhe e atualize os pedidos do seu restaurante.</p>
        </div>
    </div>

    <section class="manager-card">
        @forelse ($orders as $order)
            @php
                $nextStatuses = match ($order->status) {
                    'pending' => ['preparing' => 'Iniciar preparo', 'cancelled' => 'Cancelar pedido'],
                    'preparing' => ['ready' => 'Marcar como pronto', 'cancelled' => 'Cancelar pedido'],
                    'ready' => ['completed' => 'Concluir pedido'],
                    default => [],
                };
            @endphp
            <article class="received-order">
                <div class="received-order-header">
                    <div>
                        <span class="order-reference">Pedido #{{ $order->id }}</span>
                        <h2>{{ $order->customer->name }}</h2>
                        <small>{{ $order->created_at->format('d/m/Y · H:i') }} · {{ $order->customer->email }}</small>
                    </div>
                    <span class="status-badge status-{{ $order->status }}">{{ $order->statusLabel() }}</span>
                </div>
                <ul class="received-order-items">
                    @foreach ($order->items as $item)
                        <li>{{ $item->quantity }} × {{ $item->product_name }} <strong>R$ {{ number_format((float) $item->line_total, 2, ',', '.') }}</strong></li>
                    @endforeach
                </ul>
                <p class="received-payment">
                    Pagamento: {{ $order->paymentMethodLabel() ?? 'Forma ainda não escolhida' }}
                    · {{ $order->paymentStatusLabel() }}
                </p>
                @if ($order->payment_method && $order->payment_status === 'pending')
                    <form class="payment-confirm-form" method="POST" action="{{ route('admin.orders.payment.confirm', $order) }}" onsubmit="return confirm('Confirma que o pagamento foi recebido fora do sistema?');">
                        @csrf
                        @method('PATCH')
                        <button class="button-secondary" type="submit">Confirmar recebimento</button>
                    </form>
                @endif
                @if ($order->notes)
                    <p class="received-order-notes"><strong>Observações:</strong> {{ $order->notes }}</p>
                @endif
                <div class="received-order-footer">
                    <strong>Total R$ {{ number_format((float) $order->subtotal, 2, ',', '.') }}</strong>
                    @if ($nextStatuses)
                        <form class="order-status-form" method="POST" action="{{ route('admin.orders.update', $order) }}" onsubmit="return confirm('Confirma a atualização do status deste pedido?');">
                            @csrf
                            @method('PATCH')
                            <label class="sr-only" for="status-{{ $order->id }}">Próximo status do pedido {{ $order->id }}</label>
                            <select id="status-{{ $order->id }}" name="status" required>
                                @foreach ($nextStatuses as $status => $label)
                                    <option value="{{ $status }}">{{ $label }}</option>
                                @endforeach
                            </select>
                            <button class="button-primary" type="submit">Atualizar pedido</button>
                        </form>
                    @endif
                </div>
            </article>
        @empty
            <p class="empty-state">Você ainda não recebeu pedidos. Quando um cliente finalizar um pedido, ele aparecerá aqui.</p>
        @endforelse
    </section>
    {{ $orders->links() }}
@endsection
