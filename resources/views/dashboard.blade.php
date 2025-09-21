@extends('layouts.app')

@section('title', 'Painel Principal')

@section('content')
<div class="space-y-10">
    <section class="relative overflow-hidden rounded-3xl bg-gradient-to-r from-brasilBlue via-brasilSky to-brasilGreen text-white shadow-soft">
        <div class="absolute inset-0 opacity-15 bg-[radial-gradient(circle_at_top,_#ffffff_0%,_transparent_55%)]"></div>
        <div class="relative px-8 py-10 md:px-12">
            <p class="inline-flex items-center gap-2 rounded-full bg-white/15 px-4 py-1 text-xs uppercase tracking-[0.3em] text-white/90">Orgulho nacional</p>
            <h1 class="mt-5 text-3xl font-semibold md:text-4xl">Bem-vindo, {{ auth()->user()->name }}!</h1>
            <p class="mt-4 max-w-2xl text-base text-white/85">
                Gerencie atletas, clubes e federacoes da Confederacao Brasileira de Bocha e da Liga Brasileira de Zerbin, Petanca e Rafa em um ambiente integrado.
            </p>
        </div>
    </section>

    <section class="space-y-4 rounded-3xl bg-white p-8 shadow-soft">
        <div class="space-y-2">
            <span class="inline-flex items-center gap-2 rounded-full border border-brasilYellow/40 bg-brasilYellow/10 px-3 py-1 text-xs font-medium uppercase tracking-[0.3em] text-brasilGreen">
                Busca integrada
            </span>
            <div>
                <h2 class="text-2xl font-semibold text-slate-900">Encontre atletas, clubes e federacoes</h2>
                <p class="text-sm text-slate-500">Pesquise por nome, sigla, CPF ou CNPJ para navegar rapidamente pelas entidades da Confederacao.</p>
            </div>
        </div>
        <form method="GET" action="{{ route('dashboard') }}" class="flex flex-col gap-3 sm:flex-row sm:items-center">
            <label for="dashboard-search" class="sr-only">Termo de busca</label>
            <div class="flex w-full flex-col gap-2 sm:flex-1">
                <div class="flex gap-2">
                    <div class="relative flex-1">
                        <input
                            type="text"
                            name="q"
                            id="dashboard-search"
                            class="w-full rounded-full border border-slate-200 bg-slate-50 px-4 py-3 text-sm font-medium text-slate-700 shadow-inner focus:border-brasilBlue focus:bg-white focus:outline-none focus:ring-2 focus:ring-brasilSky/40"
                            value="{{ old('q', $searchTerm ?? '') }}"
                            placeholder="Busque por atleta, clube ou federacao..."
                            autocomplete="off"
                        >
                    </div>
                    <button type="submit" class="inline-flex items-center justify-center whitespace-nowrap rounded-full bg-brasilBlue px-5 py-3 text-sm font-semibold text-white shadow-lg shadow-brasilBlue/40 transition hover:bg-brasilGreen">
                        Buscar
                    </button>
                </div>
                <p class="text-xs text-slate-500">Digite pelo menos 2 caracteres. Resultados respeitam escopos e permissoes.</p>
            </div>
        </form>

        @if(!empty($searchTerm))
            @if(($searchResults ?? collect())->isEmpty())
                <div class="rounded-2xl border border-dashed border-slate-200 bg-slate-50 px-5 py-6 text-sm text-slate-500">
                    Nenhum resultado encontrado para "{{ $searchTerm }}".
                </div>
            @else
                <div class="grid gap-3 lg:grid-cols-2">
                    @foreach($searchResults as $item)
                        <a class="group rounded-2xl border border-slate-100 bg-white px-5 py-4 shadow-sm transition hover:-translate-y-0.5 hover:shadow-lg" href="{{ $item['url'] }}">
                            <span class="inline-block rounded-full bg-brasilYellow/20 px-3 py-1 text-[10px] font-semibold uppercase tracking-[0.35em] text-brasilBlue group-hover:bg-brasilYellow/30">{{ $item['type_label'] ?? '' }}</span>
                            <strong class="mt-3 block text-lg text-slate-900">{{ $item['label'] }}</strong>
                            @if(!empty($item['sublabel']))
                                <span class="text-sm text-slate-500">{{ $item['sublabel'] }}</span>
                            @endif
                        </a>
                    @endforeach
                </div>
            @endif
        @endif
    </section>

    <section>
        <h2 class="sr-only">Atalhos rapidos</h2>
        <div class="grid gap-6 sm:grid-cols-2 xl:grid-cols-3">
            @canany(['athlete.create','athlete.view'])
                <article class="flex flex-col gap-4 rounded-3xl bg-white p-6 shadow-soft">
                    <div>
                        <h3 class="text-lg font-semibold text-slate-900">Atletas</h3>
                        <p class="text-sm text-slate-500">Cadastre ou consulte atletas da base nacional.</p>
                    </div>
                    <ul class="space-y-2 text-sm text-brasilBlue">
                        @can('athlete.create')
                            <li>
                                <a href="{{ route('athlete.create') }}" class="inline-flex items-center gap-2 rounded-full px-3 py-2 text-left transition hover:bg-brasilBlue/10">
                                    <span class="font-medium">Cadastrar Atleta</span>
                                </a>
                            </li>
                        @endcan
                        @can('athlete.view')
                            <li>
                                <a href="{{ route('athlete.index') }}" class="inline-flex items-center gap-2 rounded-full px-3 py-2 text-left transition hover:bg-brasilBlue/10">
                                    <span class="font-medium">Listar Atletas</span>
                                </a>
                            </li>
                        @endcan
                    </ul>
                </article>
            @endcanany

            @canany(['club.create'])
                <article class="flex flex-col gap-4 rounded-3xl bg-white p-6 shadow-soft">
                    <div>
                        <h3 class="text-lg font-semibold text-slate-900">Clubes</h3>
                        <p class="text-sm text-slate-500">Gerencie cadastros de clubes vinculados as federacoes.</p>
                    </div>
                    <ul class="space-y-2 text-sm text-brasilBlue">
                        @can('club.create')
                            <li>
                                <a href="{{ route('club.create') }}" class="inline-flex items-center gap-2 rounded-full px-3 py-2 text-left transition hover:bg-brasilBlue/10">
                                    <span class="font-medium">Cadastrar Clube</span>
                                </a>
                            </li>
                        @endcan
                        <li>
                            <a href="{{ route('club.index') }}" class="inline-flex items-center gap-2 rounded-full px-3 py-2 text-left transition hover:bg-brasilBlue/10">
                                <span class="font-medium">Listar Clubes</span>
                            </a>
                        </li>
                    </ul>
                </article>
            @endcanany

            @canany(['federation.create'])
                <article class="flex flex-col gap-4 rounded-3xl bg-white p-6 shadow-soft">
                    <div>
                        <h3 class="text-lg font-semibold text-slate-900">Federacoes</h3>
                        <p class="text-sm text-slate-500">Acompanhe as federacoes homologadas pela LBZP.</p>
                    </div>
                    <ul class="space-y-2 text-sm text-brasilBlue">
                        @can('federation.create')
                            <li>
                                <a href="{{ route('federation.create') }}" class="inline-flex items-center gap-2 rounded-full px-3 py-2 text-left transition hover:bg-brasilBlue/10">
                                    <span class="font-medium">Cadastrar Federacao</span>
                                </a>
                            </li>
                        @endcan
                        <li>
                            <a href="{{ route('federation.index') }}" class="inline-flex items-center gap-2 rounded-full px-3 py-2 text-left transition hover:bg-brasilBlue/10">
                                <span class="font-medium">Listar Federacoes</span>
                            </a>
                        </li>
                    </ul>
                </article>
            @endcanany

            @canany(['transfer.request.local','transfer.request.interstate','transfer.request.international'])
                <article class="flex flex-col gap-4 rounded-3xl bg-white p-6 shadow-soft">
                    <div>
                        <h3 class="text-lg font-semibold text-slate-900">Transferencias</h3>
                        <p class="text-sm text-slate-500">Registre solicitacoes e acompanhe fluxos de aprovacao.</p>
                    </div>
                    <ul class="space-y-2 text-sm text-brasilBlue">
                        <li>
                            <a href="{{ route('transfer.request.form') }}" class="inline-flex items-center gap-2 rounded-full px-3 py-2 text-left transition hover:bg-brasilBlue/10">
                                <span class="font-medium">Solicitar Transferencia</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('transfer.index.pendentes') }}" class="inline-flex items-center gap-2 rounded-full px-3 py-2 text-left transition hover:bg-brasilBlue/10">
                                <span class="font-medium">Pendentes</span>
                            </a>
                        </li>
                        @role('admin')
                            <li>
                                <a href="{{ route('transfer.logs') }}" class="inline-flex items-center gap-2 rounded-full px-3 py-2 text-left transition hover:bg-brasilBlue/10">
                                    <span class="font-medium">Logs / Auditoria</span>
                                </a>
                            </li>
                        @endrole
                    </ul>
                </article>
            @endcanany

            @role('admin')
                <article class="flex flex-col gap-4 rounded-3xl bg-white p-6 shadow-soft">
                    <div>
                        <h3 class="text-lg font-semibold text-slate-900">Acesso (Admin)</h3>
                        <p class="text-sm text-slate-500">Controle usuarios, perfis e permissoes do sistema.</p>
                    </div>
                    <ul class="space-y-2 text-sm text-brasilBlue">
                        <li>
                            <a href="{{ route('admin.access.users.index') }}" class="inline-flex items-center gap-2 rounded-full px-3 py-2 text-left transition hover:bg-brasilBlue/10">
                                <span class="font-medium">Gerenciar Usuarios</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('admin.access.roles.index') }}" class="inline-flex items-center gap-2 rounded-full px-3 py-2 text-left transition hover:bg-brasilBlue/10">
                                <span class="font-medium">Papeis e Permissoes</span>
                            </a>
                        </li>
                    </ul>
                </article>
            @endrole
        </div>
    </section>

    <footer class="flex flex-wrap items-center gap-3 text-sm text-slate-500">
        <a href="{{ route('profile.edit') }}" class="font-medium text-brasilBlue hover:underline">Editar perfil</a>
        <span>|</span>
        <form method="POST" action="{{ route('logout') }}" class="inline">
            @csrf
            <button type="submit" class="font-medium text-brasilBlue hover:underline">Sair</button>
        </form>
    </footer>
</div>
@endsection
