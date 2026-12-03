@extends('layouts.admin')

@section('title', 'Categorias | Meu Cardápio')

@section('admin-content')
    <div class="admin-heading">
        <div>
            <p class="admin-eyebrow">ORGANIZAÇÃO</p>
            <h1>Categorias</h1>
            <p>Crie grupos para deixar seus produtos fáceis de encontrar.</p>
        </div>
    </div>

    <section class="manager-card">
        <h2>Nova categoria</h2>
        <form class="manager-form" method="POST" action="{{ route('admin.categories.store') }}">
            @csrf
            <label class="form-field">
                Nome da categoria
                <input type="text" name="name" value="{{ old('name') }}" maxlength="80" required placeholder="Ex.: Pratos principais">
                @error('name') <span class="field-error">{{ $message }}</span> @enderror
            </label>
            <button class="button-primary" type="submit">Adicionar categoria</button>
        </form>
    </section>

    <section class="manager-card">
        <h2>Categorias cadastradas <span class="count-label">{{ $categories->count() }}</span></h2>
        @forelse ($categories as $category)
            <div class="manager-row">
                <div class="manager-row-copy">
                    <strong>{{ $category->name }}</strong>
                    <small>{{ $category->products_count }} {{ $category->products_count === 1 ? 'produto' : 'produtos' }}</small>
                </div>
                <div class="row-actions">
                    <a class="button-secondary" href="{{ route('admin.categories.edit', $category) }}">Editar</a>
                    <form method="POST" action="{{ route('admin.categories.destroy', $category) }}" onsubmit="return confirm('Excluir esta categoria? Os produtos vinculados continuarão cadastrados, sem categoria.');">
                        @csrf
                        @method('DELETE')
                        <button class="button-danger" type="submit">Excluir</button>
                    </form>
                </div>
            </div>
        @empty
            <p class="empty-state">Nenhuma categoria cadastrada. Use o formulário acima para criar a primeira.</p>
        @endforelse
    </section>
@endsection
