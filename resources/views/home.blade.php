@extends('layouts.app')

@section('title', 'Bistrô Aurora | Cozinha de estação')

@section('content')
    <main class="auth-page">
        <section class="auth-story">
            <a class="auth-brand" href="{{ route('home') }}"><span class="auth-brand-mark">A</span><span>BISTRÔ <strong>AURORA</strong></span></a>
            <div class="auth-story-copy">
                <p class="eyebrow"><span></span> COZINHA AUTORAL · FEITA COM TEMPO</p>
                <h1>O prazer de comer <em>bem começa aqui.</em></h1>
                <p>Ingredientes frescos, receitas com história e uma mesa sempre pronta para você.</p>
                <div class="auth-story-details"><span>✦</span> Pratos preparados na hora <span class="detail-divider"></span> Sabores da estação</div>
            </div>
            <div class="auth-story-footer">Uma experiência à mesa, onde você estiver.</div>
        </section>
        <section class="auth-side" aria-label="Acesso à sua conta">
            <livewire:home-auth />
            <p class="auth-side-note">Sua próxima refeição favorita está a poucos passos.</p>
        </section>
    </main>
@endsection
