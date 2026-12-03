@extends('layouts.admin')

@section('title', 'Visão geral | Meu Cardápio')

@section('admin-content')
    <div class="admin-heading">
        <div>
            <p class="admin-eyebrow">VISÃO GERAL</p>
            <h1>Olá, {{ auth()->user()->name }}</h1>
            <p>Gerencie o cardápio e acompanhe os pedidos do seu restaurante.</p>
        </div>
        <span class="plan-label">Plano inicial</span>
    </div>

    <section class="stats-grid" aria-label="Resumo do cardápio">
        <article class="stat-card">
            <span>Produtos</span>
            <strong>{{ $productCount }}</strong>
            <small>{{ $productCount === 1 ? 'produto cadastrado' : 'produtos cadastrados' }}</small>
        </article>
        <article class="stat-card">
            <span>Categorias</span>
            <strong>{{ $categoryCount }}</strong>
            <small>{{ $categoryCount === 1 ? 'categoria criada' : 'categorias criadas' }}</small>
        </article>
        <article class="stat-card">
            <span>Pedidos em andamento</span>
            <strong>{{ $orderCount }}</strong>
            <small>Pedidos recebidos que precisam de atenção</small>
        </article>
    </section>

    <section class="empty-menu" aria-labelledby="empty-title">
        <div class="empty-menu-icon" aria-hidden="true">✳</div>
        <h2 id="empty-title">Seu restaurante, em um só lugar</h2>
        <p>Atualize os pratos e acompanhe os pedidos enviados pelos clientes.</p>
        <div class="admin-actions">
            <a class="button-primary" href="{{ route('admin.products.index') }}">Gerenciar produtos</a>
            <a class="button-secondary" href="{{ route('admin.categories.index') }}">Gerenciar categorias</a>
            <a class="button-secondary" href="{{ route('admin.orders.index') }}">Ver pedidos recebidos</a>
        </div>
    </section>
@endsection
