@extends('layouts.guest')

@section('title', 'Portal LBZP & CBB')

@section('content')
<div class="space-y-12">
    <section class="relative overflow-hidden rounded-3xl bg-gradient-to-r from-brasilBlue via-brasilSky to-brasilGreen text-white shadow-soft">
        <div class="absolute inset-0 opacity-20 bg-[radial-gradient(circle_at_top,_#ffffff_0%,_transparent_55%)]"></div>
        <div class="relative px-8 py-14 lg:px-12">
            <p class="inline-flex items-center gap-2 rounded-full bg-white/20 px-4 py-1 text-xs uppercase tracking-[0.3em] text-white/90">Sistema oficial</p>
            <h1 class="mt-6 max-w-3xl text-4xl font-semibold leading-tight">Gestao integrada da Liga Brasileira de Zerbin, Petanca e Rafa com a Confederacao Brasileira de Bocha</h1>
            <p class="mt-4 max-w-2xl text-base text-white/85">Cadastre atletas, clubes e federacoes em uma plataforma unica, homologada pelo Ministerio do Esporte e alinhada aos padroes nacionais.</p>
            <div class="mt-8 flex flex-wrap gap-3">
                <a href="{{ route('login') }}" class="btn-primary">Entrar no sistema</a>
                @if (Route::has('register'))
                    <a href="{{ route('register') }}" class="btn-secondary">Solicitar acesso</a>
                @endif
            </div>
        </div>
    </section>

    <section class="grid gap-6 lg:grid-cols-3">
        <article class="card-panel space-y-3">
            <span class="tag-pill">Para clubes</span>
            <h2 class="section-title">Cadastro e homologacao</h2>
            <p class="muted-text">Mantenha dados de clubes e atletas atualizados com acompanhamento das federacoes estaduais e da CBB.</p>
        </article>
        <article class="card-panel space-y-3">
            <span class="tag-pill">Para federacoes</span>
            <h2 class="section-title">Fluxos de transferencias</h2>
            <p class="muted-text">Gerencie solicitacoes interestaduais e internacionais com trilha de auditoria completa.</p>
        </article>
        <article class="card-panel space-y-3">
            <span class="tag-pill">Para administradores</span>
            <h2 class="section-title">Governanca transparente</h2>
            <p class="muted-text">Controle permissoes, acompanhe indicadores e produza relatorios oficiais com agilidade.</p>
        </article>
    </section>
</div>
@endsection
