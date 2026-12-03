@extends('layouts.admin')

@section('title', 'Editar categoria | Meu Cardápio')

@section('admin-content')
    <div class="admin-heading">
        <div>
            <p class="admin-eyebrow">ORGANIZAÇÃO</p>
            <h1>Editar categoria</h1>
            <p>Atualize o nome de “{{ $category->name }}”.</p>
        </div>
        <a class="button-secondary" href="{{ route('admin.categories.index') }}">Voltar às categorias</a>
    </div>

    <section class="manager-card">
        <form class="manager-form" method="POST" action="{{ route('admin.categories.update', $category) }}">
            @csrf
            @method('PUT')
            <label class="form-field">
                Nome da categoria
                <input type="text" name="name" value="{{ old('name', $category->name) }}" maxlength="80" required>
                @error('name') <span class="field-error">{{ $message }}</span> @enderror
            </label>
            <div class="row-actions">
                <button class="button-primary" type="submit">Salvar alterações</button>
                <a class="button-secondary" href="{{ route('admin.categories.index') }}">Cancelar</a>
            </div>
        </form>
    </section>
@endsection
