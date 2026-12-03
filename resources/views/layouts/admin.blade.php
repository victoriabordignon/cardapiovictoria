@extends('layouts.app')

@section('content')
    <div class="admin-page">
        <aside class="admin-sidebar">
            <a class="brand" href="{{ route('admin') }}" aria-label="Meu Cardápio, visão geral">
                <span class="brand-mark">m.</span>
                <span>meu <strong>cardápio</strong></span>
            </a>
            <div class="workspace-label">
                <small>Seu espaço</small>
                <strong>{{ auth()->user()->name }}</strong>
            </div>
            <nav class="admin-nav" aria-label="Menu administrativo">
                <a class="{{ request()->routeIs('admin') ? 'active' : '' }}" href="{{ route('admin') }}"><span>◫</span> Visão geral</a>
                <a class="{{ request()->routeIs('admin.categories.*') ? 'active' : '' }}" href="{{ route('admin.categories.index') }}"><span>▤</span> Categorias</a>
                <a class="{{ request()->routeIs('admin.products.*') ? 'active' : '' }}" href="{{ route('admin.products.index') }}"><span>◉</span> Produtos</a>
                <a class="{{ request()->routeIs('admin.orders.*') ? 'active' : '' }}" href="{{ route('admin.orders.index') }}"><span>⌑</span> Pedidos recebidos</a>
                <a href="{{ route('restaurants.index') }}"><span>↗</span> Ver restaurantes</a>
            </nav>
            <div class="sidebar-bottom">Seu negócio, organizado em um só lugar.</div>
        </aside>

        <main class="admin-main">
            <header class="admin-topbar">
                <span>Área administrativa</span>
                <nav class="admin-mobile-nav" aria-label="Navegação administrativa">
                    <a href="{{ route('admin') }}">Início</a>
                    <a href="{{ route('admin.products.index') }}">Pratos</a>
                    <a href="{{ route('admin.categories.index') }}">Categorias</a>
                    <a href="{{ route('admin.orders.index') }}">Pedidos</a>
                </nav>
                <div class="admin-user">
                    <span class="admin-user-name">{{ auth()->user()->name }}</span>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button class="logout-button" type="submit">Sair da conta</button>
                    </form>
                </div>
            </header>

            <div class="admin-content">
                @if (session('status'))
                    <div class="flash-success" role="status">{{ session('status') }}</div>
                @endif
                @if ($errors->any())
                    <div class="flash-error" role="alert">{{ $errors->first() }}</div>
                @endif
                @yield('admin-content')
            </div>
        </main>
    </div>
@endsection
