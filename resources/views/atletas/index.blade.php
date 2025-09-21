@extends('layouts.app')

@section('title', 'Atletas')

@push('head')
<style>
    #page-wrapper{ font-family: Arial, sans-serif; margin: 20px; }
    #page-wrapper h1{ margin-bottom: 16px; }
    #page-wrapper .filtros{ display: flex; gap: 12px; margin-bottom: 16px; align-items: flex-end; flex-wrap: wrap; }
    #page-wrapper .card{ background:#f9f9f9; border:1px solid #ddd; padding:12px; border-radius:6px; margin-bottom:16px; }
    #page-wrapper table{ width:100%; border-collapse:collapse; }
    #page-wrapper th, #page-wrapper td{ border:1px solid #ddd; padding:8px; text-align:left; }
    #page-wrapper th{ background:#f2f2f2; }
    #page-wrapper .actions a, #page-wrapper .actions button{ margin-right:6px; }
    #page-wrapper .muted{ color:#666; font-size:12px; }
  </style>
@endpush

@section('content')
<div id="page-wrapper" class="space-y-6">
<h1>Atletas</h1>

  @if (session('ok'))
    <p style="color:green">{{ session('ok') }}</p>
  @endif

  @if ($errors->any())
    <div style="color:red">
      @foreach ($errors->all() as $e)
        <div>{{ $e }}</div>
      @endforeach
    </div>
  @endif

  {{-- Filtros --}}
  <form method="GET" class="filtros card">
    <div>
      <label>Federação</label><br>
      <select name="federacao_id" onchange="this.form.submit()">
        <option value="">Todas</option>
        @foreach($federacoes as $f)
          <option value="{{ $f->id }}" @selected((string)$federacaoId===(string)$f->id)>
            {{ $f->sigla ?? $f->nome }}
          </option>
        @endforeach
      </select>
    </div>

    <div>
      <label>Clube</label><br>
      <select name="clube_id" onchange="this.form.submit()">
        <option value="">Todos</option>
        @foreach($clubes as $c)
          <option value="{{ $c->id }}" @selected((string)$clubeId===(string)$c->id)>
            {{ $c->nome }}
          </option>
        @endforeach
      </select>
    </div>

    <div>
      <button type="submit">Filtrar</button>
      <a href="{{ route('athlete.index') }}">Limpar</a>
    </div>

    @can('athlete.create')
      <div style="margin-left:auto">
        <a href="{{ route('athlete.create') }}">+ Cadastrar Atleta</a>
      </div>
    @endcan
  </form>

  {{-- Ficha resumida do clube filtrado --}}
  @if(!empty($clubeSelecionado))
    <div class="card">
      <strong>Ficha do Clube</strong>
      <div class="muted">Informações exibidas para o clube filtrado acima.</div>
      <div style="margin-top:8px; display:grid; grid-template-columns: repeat(auto-fit,minmax(220px,1fr)); gap:10px;">
        <div><b>Nome:</b> {{ $clubeSelecionado->nome }}</div>
        <div><b>Federação:</b> {{ optional($clubeSelecionado->federacao)->sigla ?? optional($clubeSelecionado->federacao)->nome ?? '-' }}</div>
        <div><b>CNPJ:</b> {{ $clubeSelecionado->cnpj_formatado ?? $clubeSelecionado->cnpj ?? '-' }}</div>
        <div><b>Cidade/UF:</b> {{ $clubeSelecionado->cidade ?? '-' }}/{{ $clubeSelecionado->estado ?? '-' }}</div>
        <div><b>Situação:</b>
          @if($clubeSelecionado->situacao === 'irregular')
            <span style="color:red">Irregular</span>
          @else
            <span style="color:green">Apto</span>
          @endif
        </div>
        @role('admin')
          <div><b>WhatsApp:</b> {{ $clubeSelecionado->whatsapp_admin ?: '-' }}</div>
        @endrole
      </div>
      <div style="margin-top:8px;">
        <a href="{{ route('club.show', $clubeSelecionado->id) }}">Abrir página do clube</a>
        @role('admin') | <a href="{{ route('club.edit', $clubeSelecionado->id) }}">Editar clube</a> @endrole
      </div>
    </div>
  @endif

  @php
    $filtroAtivo = filled($federacaoId) || filled($clubeId);
  @endphp

  @if(!$filtroAtivo)
    @php
      $agrupados = collect($itens->items())
        ->groupBy(function ($a) {
          $fed = optional(optional($a->clube)->federacao);
          return $fed?->sigla ?? $fed?->nome ?? 'Sem federação';
        })
        ->sortKeys()
        ->map(fn ($grupo) => $grupo->sortBy('nome')->values());
    @endphp

    @forelse($agrupados as $federacaoNome => $grupo)
      <div class="card">
        <h2 style="margin:0 0 8px 0;">{{ $federacaoNome }}</h2>
        <table>
          <thead>
            <tr>
              <th>Nome</th>
              <th>Clube</th>
              <th>Categoria</th>
              <th>Federação</th>
              <th style="width:220px;">Ações</th>
            </tr>
          </thead>
          <tbody>
            @foreach($grupo as $a)
              <tr>
                <td>
                  <a href="{{ route('athlete.show', $a->id) }}">{{ $a->nome }}</a>
                </td>
                <td>{{ optional($a->clube)->nome ?? '-' }}</td>
                <td>{{ $a->categoria ? ucfirst($a->categoria) : '-' }}</td>
                <td>{{ $federacaoNome }}</td>
                <td class="actions">
                  <a href="{{ route('athlete.show', $a->id) }}">Ficha</a>
                  @role('admin')
                    <a href="{{ route('athlete.edit', $a->id) }}">Editar</a>
                    <form method="POST" action="{{ route('athlete.destroy', $a->id) }}" style="display:inline" onsubmit="return confirm('Excluir este atleta?')">
                      @csrf
                      @method('DELETE')
                      <button type="submit">Excluir</button>
                    </form>
                  @endrole
                </td>
              </tr>
            @endforeach
          </tbody>
        </table>
      </div>
    @empty
      <div class="card">
        <p>Nenhum atleta encontrado.</p>
      </div>
    @endforelse

    <div style="margin-top:12px;">
      {{ $itens->links() }}
    </div>
  @else
    <div class="card">
      <table>
        <thead>
          <tr>
            <th>Nome</th>
            <th>Clube</th>
            <th>Categoria</th>
            <th>Federação</th>
            <th style="width:220px;">Ações</th>
          </tr>
        </thead>
        <tbody>
          @forelse($itens as $a)
            <tr>
              <td>
                <a href="{{ route('athlete.show', $a->id) }}">{{ $a->nome }}</a>
              </td>
              <td>{{ $a->clube->nome ?? '-' }}</td>
              <td>{{ $a->categoria ? ucfirst($a->categoria) : '-' }}</td>
              <td>{{ optional($a->clube->federacao)->sigla ?? optional($a->clube->federacao)->nome ?? '-' }}</td>
              <td class="actions">
                <a href="{{ route('athlete.show', $a->id) }}">Ficha</a>
                @role('admin')
                  <a href="{{ route('athlete.edit', $a->id) }}">Editar</a>
                  <form method="POST" action="{{ route('athlete.destroy', $a->id) }}" style="display:inline" onsubmit="return confirm('Excluir este atleta?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit">Excluir</button>
                  </form>
                @endrole
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="5">Nenhum atleta encontrado.</td>
            </tr>
          @endforelse
        </tbody>
      </table>

      <div style="margin-top:12px;">
        {{ $itens->links() }}
      </div>
    </div>
  @endif

  <p style="margin-top:16px;">
    <a href="{{ route('dashboard') }}">← Voltar ao painel</a>
  </p>
</div>
@endsection
