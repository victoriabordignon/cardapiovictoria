@extends('layouts.app')

@section('content')
    <div class="storefront">
        <header class="store-header">
            <a class="store-brand" href="{{ route('restaurants.index') }}">
                <span class="store-brand-icon">A</span>
                <span>mesa <strong>aberta</strong></span>
            </a>
            <nav class="store-nav" aria-label="Navegação da conta">
                <a class="{{ request()->routeIs('restaurants.*') ? 'active' : '' }}" href="{{ route('restaurants.index') }}">Restaurantes</a>
                <a class="{{ request()->routeIs('orders.*') ? 'active' : '' }}" href="{{ route('orders.index') }}">Meus pedidos</a>
                <a href="{{ route('admin') }}">Meu restaurante</a>
            </nav>
            <div class="store-account">
                <span>{{ auth()->user()->name }}</span>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="logout-button" type="submit">Sair</button>
                </form>
            </div>
        </header>
        <main class="store-main">
            @if (session('status'))
                <div class="flash-success" role="status">{{ session('status') }}</div>
            @endif
            @if ($errors->any())
                <div class="flash-error" role="alert">{{ $errors->first() }}</div>
            @endif
            @yield('store-content')
        </main>
        <footer class="store-footer">Mesa Aberta <span>·</span> Bons encontros começam com boa comida.</footer>
    </div>
@endsection
