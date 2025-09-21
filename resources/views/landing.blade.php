@extends('layouts.guest')

@section('title', 'Bocha Digital Unificada')

@section('content')
<div class="space-y-16">
    <section class="relative overflow-hidden rounded-[2.5rem] bg-slate-900 text-white shadow-soft">
        <div class="absolute inset-0 bg-gradient-to-br from-brasilBlue via-slate-900 to-brasilGreen"></div>
        <div class="absolute -right-20 top-1/2 h-72 w-72 -translate-y-1/2 rounded-full bg-white/10 blur-3xl"></div>
        <div class="relative px-8 py-16 lg:px-14">
            <span class="inline-flex items-center gap-2 rounded-full bg-white/15 px-4 py-1 text-[11px] uppercase tracking-[0.45em]">Bocha em rede</span>
            <h1 class="mt-6 max-w-3xl text-4xl font-semibold leading-tight sm:text-5xl">
                A bocha brasileira ganha um espaco digital integrado e certificado
            </h1>
            <p class="mt-5 max-w-2xl text-base text-white/85">
                Pesquise atletas, clubes e federacoes com apoio conjunto da Liga Brasileira de Zerbin, Petanca e Rafa e da Confederacao Brasileira de Bocha. Inovacao, governanca e transparencia para todo o ecossistema nacional.
            </p>
            <div class="mt-8 max-w-3xl rounded-3xl bg-white/10 p-6 backdrop-blur">
                <form method="GET" action="{{ route('landing') }}" class="flex flex-col gap-3 sm:flex-row sm:items-center">
                    <label for="public-search" class="sr-only">Termo da busca publica</label>
                    <div class="flex w-full flex-col gap-2 sm:flex-1">
                        <div class="flex gap-2">
                            <div class="relative flex-1">
                                <input
                                    type="text"
                                    name="q"
                                    id="public-search"
                                    class="w-full rounded-full border border-white/20 bg-white/90 px-5 py-3 text-sm font-medium text-slate-800 shadow-inner placeholder:text-slate-400 focus:border-brasilYellow focus:bg-white focus:outline-none focus:ring-2 focus:ring-brasilYellow/40"
                                    value="{{ old('q', $searchTerm ?? '') }}"
                                    placeholder="Busque por atleta, clube ou federacao"
                                    autocomplete="off"
                                >
                            </div>
                            <button type="submit" class="inline-flex items-center justify-center whitespace-nowrap rounded-full bg-white px-6 py-3 text-sm font-semibold text-slate-900 shadow-lg shadow-white/30 transition hover:bg-slate-100">
                                Buscar
                            </button>
                        </div>
                        <p class="text-xs text-white/80">Consulta publica: digite pelo menos 2 caracteres para visualizar resultados oficiais.</p>
                    </div>
                </form>
            </div>
        </div>
    </section>

    <section class="space-y-8">
        @if(!empty($searchTerm))
            @if(($searchResults ?? collect())->isEmpty())
                <div class="rounded-3xl border border-dashed border-slate-200 bg-white px-6 py-10 text-center text-sm text-slate-500 shadow-soft">
                    Nenhum registro encontrado para <strong>{{ $searchTerm }}</strong>. Tente novamente com outro termo.
                </div>
            @else
                <div class="grid gap-4 md:grid-cols-2 xl:grid-cols-3">
                    @foreach($searchResults as $item)
                        <a class="group rounded-3xl border border-slate-100 bg-white px-6 py-5 shadow-soft transition hover:-translate-y-1 hover:shadow-xl" href="{{ $item['url'] }}">
                            <span class="inline-flex items-center gap-2 rounded-full bg-brasilYellow/20 px-3 py-1 text-[10px] font-semibold uppercase tracking-[0.35em] text-brasilBlue group-hover:bg-brasilYellow/30">
                                {{ $item['type_label'] ?? '' }}
                            </span>
                            <strong class="mt-4 block text-lg text-slate-900">{{ $item['label'] }}</strong>
                            @if(!empty($item['sublabel']))
                                <span class="mt-1 block text-sm text-slate-500">{{ $item['sublabel'] }}</span>
                            @endif
                        </a>
                    @endforeach
                </div>
            @endif
        @endif
    </section>
</div>
@endsection
