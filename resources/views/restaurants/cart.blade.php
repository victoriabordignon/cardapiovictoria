@extends('layouts.storefront')

@section('title', 'Seu pedido | '.$restaurant->name)

@section('store-content')
    <div class="page-heading">
        <div>
            <p class="eyebrow"><span></span> PEDIDO EM ANDAMENTO</p>
            <h1>Seu pedido</h1>
            <p>{{ $restaurant->name }}</p>
        </div>
        <a class="button-secondary" href="{{ route('restaurants.show', $restaurant) }}">Continuar escolhendo</a>
    </div>

    @if ($items->isEmpty())
        <section class="empty-state-card cart-empty">
            <h2>Seu pedido ainda está vazio</h2>
            <p>Explore o cardápio e adicione os pratos que mais gostou.</p>
            <a class="button-primary" href="{{ route('restaurants.show', $restaurant) }}">Ver cardápio</a>
        </section>
    @else
        <section class="cart-layout">
            <div class="cart-items">
                @foreach ($items as $item)
                    @php($product = $item['product'])
                    <article class="cart-item">
                        <div class="cart-item-copy">
                            <h2>{{ $product->name }}</h2>
                            <p>R$ {{ number_format((float) $product->price, 2, ',', '.') }} cada</p>
                            @unless ($product->is_available)
                                <span class="unavailable-label">Temporariamente indisponível. Remova para continuar.</span>
                            @endunless
                        </div>
                        <div class="cart-item-actions">
                            @if ($product->is_available)
                                <form class="quantity-step-form" method="POST" action="{{ route('cart.items.update', [$restaurant, $product]) }}">
                                    @csrf
                                    @method('PATCH')
                                    <input type="hidden" name="quantity" value="{{ max(1, $item['quantity'] - 1) }}">
                                    <button class="quantity-step" type="submit" aria-label="Diminuir {{ $product->name }}" @disabled($item['quantity'] <= 1)>−</button>
                                </form>
                                <form class="quantity-form" method="POST" action="{{ route('cart.items.update', [$restaurant, $product]) }}">
                                    @csrf
                                    @method('PATCH')
                                    <label class="sr-only" for="quantity-{{ $product->id }}">Quantidade de {{ $product->name }}</label>
                                    <input id="quantity-{{ $product->id }}" type="number" name="quantity" value="{{ $item['quantity'] }}" min="1" max="20" required>
                                    <button class="button-secondary" type="submit">Atualizar</button>
                                </form>
                                <form class="quantity-step-form" method="POST" action="{{ route('cart.items.update', [$restaurant, $product]) }}">
                                    @csrf
                                    @method('PATCH')
                                    <input type="hidden" name="quantity" value="{{ min(20, $item['quantity'] + 1) }}">
                                    <button class="quantity-step" type="submit" aria-label="Aumentar {{ $product->name }}" @disabled($item['quantity'] >= 20)>+</button>
                                </form>
                            @else
                                <span class="quantity-readonly">Qtd. {{ $item['quantity'] }}</span>
                            @endif
                            <form method="POST" action="{{ route('cart.items.destroy', [$restaurant, $product]) }}">
                                @csrf
                                @method('DELETE')
                                <button class="text-button-danger" type="submit">Remover</button>
                            </form>
                        </div>
                        <strong class="cart-line-total">R$ {{ number_format($item['lineTotal'], 2, ',', '.') }}</strong>
                    </article>
                @endforeach
            </div>

            <aside class="cart-summary">
                <h2>Resumo do pedido</h2>
                <div><span>Subtotal</span><strong>R$ {{ number_format($subtotal, 2, ',', '.') }}</strong></div>
                <p>O restaurante confirmará o pedido e combinará os detalhes do atendimento.</p>
                <form method="POST" action="{{ route('orders.store', $restaurant) }}">
                    @csrf
                    <label class="form-field" for="order-notes">Observações para o restaurante
                        <textarea id="order-notes" name="notes" rows="3" maxlength="1000" placeholder="Alguma preferência ou informação importante?">{{ old('notes') }}</textarea>
                    </label>
                    @if ($items->contains(fn ($item) => ! $item['product']->is_available))
                        <button class="button-primary" type="button" disabled>Remova os itens indisponíveis</button>
                    @else
                        <button class="button-primary" type="submit">Finalizar pedido</button>
                    @endif
                </form>
            </aside>
        </section>
    @endif
@endsection
