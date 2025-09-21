@extends(request()->routeIs('public.*') ? 'layouts.guest' : 'layouts.app')

@section('title', 'Ficha do Clube')

@push('head')
<style>
    #page-wrapper{ font-family: Arial, sans-serif; margin: 20px; }
    #page-wrapper h1{ margin-bottom: 4px; }
    #page-wrapper .muted{ color:#666; }
    #page-wrapper .grid{ display:grid; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap:16px; margin:16px 0; }
    #page-wrapper .card{ background:#f9f9f9; border:1px solid #ddd; padding:12px; border-radius:6px; }
    #page-wrapper table{ width:100%; border-collapse:collapse; margin-top:6px; }
    #page-wrapper th, #page-wrapper td{ border:1px solid #ddd; padding:8px; text-align:left; }
    #page-wrapper th{ background:#f2f2f2; }
</style>
@endpush

@php($isPublic = request()->routeIs('public.*'))
@php($backUrl = $isPublic ? route('landing') : route('club.index'))
@php($athleteRoute = $isPublic ? 'public.athlete.show' : 'athlete.show')

@section('content')
<div id="page-wrapper" class="space-y-6">
  <a href="{{ $backUrl }}">&larr; Voltar</a>

  <h1>{{ $clube->nome }}</h1>
  <div class="muted">
    Federacao: {{ optional($clube->federacao)->sigla ?? optional($clube->federacao)->nome ?? '-' }}
  </div>

  <div class="grid">
    <div class="card">
      <h3>Dados do clube</h3>
      <div><strong>CNPJ:</strong> {{ $clube->cnpj_formatado ?? $clube->cnpj ?? '-' }}</div>
      <div><strong>Cidade/UF:</strong> {{ $clube->cidade ?? '-' }}/{{ $clube->estado ?? '-' }}</div>
      <div><strong>Situacao:</strong>
        @if($clube->situacao === 'irregular')
          <span style="color:red">Irregular</span>
        @else
          <span style="color:green">Apto</span>
        @endif
      </div>
      @auth
        @role('admin')
          <div><strong>WhatsApp (responsavel):</strong>
            {{ $clube->whatsapp_admin_formatado ?? ($clube->whatsapp_admin ?: '-') }}
          </div>
        @endrole
      @endauth
    </div>

    @auth
      <div class="card">
        <h3>Acoes</h3>
        @role('admin')
          <p><a href="{{ route('club.edit', $clube->id) }}">Editar clube</a></p>
        @endrole
        <p><a href="{{ route('athlete.index', ['clube_id' => $clube->id]) }}">Ver atletas deste clube</a></p>
      </div>
    @endauth
  </div>

  <div class="card">
    <h3>Atletas do clube</h3>

    @if ($atletas->count() === 0)
      <p>Nenhum atleta encontrado.</p>
    @else
      <table>
        <thead>
          <tr>
            <th>Nome</th>
            <th>Ficha</th>
            @auth
              @role('admin')
                <th>Editar</th>
              @endrole
            @endauth
          </tr>
        </thead>
        <tbody>
          @foreach ($atletas as $a)
            <tr>
              <td>{{ $a->nome }}</td>
              <td><a href="{{ route($athleteRoute, $a->id) }}">Abrir ficha</a></td>
              @auth
                @role('admin')
                  <td><a href="{{ route('athlete.edit', $a->id) }}">Editar</a></td>
                @endrole
              @endauth
            </tr>
          @endforeach
        </tbody>
      </table>

      <div style="margin-top:10px;">
        {{ $atletas->withQueryString()->links() }}
      </div>
    @endif
  </div>
</div>
@endsection
