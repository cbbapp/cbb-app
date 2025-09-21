@extends(request()->routeIs('public.*') ? 'layouts.guest' : 'layouts.app')

@section('title', 'Ficha da Federacao')

@push('head')
<style>
    #page-wrapper{ font-family: Arial, sans-serif; margin:20px; }
    #page-wrapper h1{ margin-bottom: 10px; }
    #page-wrapper .grid{ display:grid; grid-template-columns: repeat(auto-fit,minmax(260px,1fr)); gap: 16px; }
    #page-wrapper .card{ background:#f9f9f9; border:1px solid #ddd; border-radius:6px; padding:12px; }
    #page-wrapper table{ width:100%; border-collapse:collapse; margin-top: 8px; }
    #page-wrapper th, #page-wrapper td{ border:1px solid #ddd; padding:8px; text-align:left; }
    #page-wrapper th{ background:#f2f2f2; }
</style>
@endpush

@php($isPublic = request()->routeIs('public.*'))
@php($backUrl = $isPublic ? route('landing') : route('federation.index'))
@php($clubRoute = $isPublic ? 'public.club.show' : 'club.show')

@section('content')
<div id="page-wrapper" class="space-y-6">
  <a href="{{ $backUrl }}">&larr; Voltar</a>

  <h1>Ficha da federacao</h1>

  <div class="grid">
    <div class="card">
      <h3>Dados institucionais</h3>
      <p><strong>Nome:</strong> {{ $federacao->nome }}</p>
      <p><strong>Sigla:</strong> {{ $federacao->sigla }}</p>
      <p><strong>CNPJ:</strong> {{ $federacao->cnpj_formatado ?? $federacao->cnpj ?? '-' }}</p>
      <p><strong>Presidente:</strong> {{ $federacao->presidente ?: '-' }}</p>
      <p><strong>Site:</strong>
        @if($federacao->site)
          <a href="{{ str_starts_with($federacao->site,'http') ? $federacao->site : 'https://'.$federacao->site }}" target="_blank" rel="noopener">
            {{ $federacao->site }}
          </a>
        @else
          -
        @endif
      </p>
      <p><strong>E-mail:</strong> {{ $federacao->email ?: '-' }}</p>
      @auth
        @php($podeVerTelefone = auth()->user()->hasRole('admin') || auth()->user()->hasRole('federacao'))
        @if($podeVerTelefone)
          <p><strong>Telefone:</strong> {{ $federacao->telefone ?: '-' }}</p>
        @endif
      @endauth
      <p><strong>Situacao:</strong>
        @if($federacao->situacao === 'irregular')
          <span style="color:red">Irregular</span>
        @else
          <span style="color:green">Apta</span>
        @endif
      </p>

      @auth
        @role('admin')
          <p style="margin-top:10px;">
            <a href="{{ route('federation.edit', $federacao->id) }}">Editar federacao</a>
          </p>
        @endrole
      @endauth
    </div>

    <div class="card">
      <h3>Clubes vinculados ({{ $federacao->clubes->count() }})</h3>
      <table>
        <thead>
          <tr>
            <th>Clube</th>
            <th>Cidade/UF</th>
            <th>Ficha</th>
          </tr>
        </thead>
        <tbody>
          @forelse($federacao->clubes as $c)
            <tr>
              <td>{{ $c->nome }}</td>
              <td>{{ $c->cidade ?: '-' }}/{{ $c->estado ?: '-' }}</td>
              <td><a href="{{ route($clubRoute, $c->id) }}">Abrir clube</a></td>
            </tr>
          @empty
            <tr><td colspan="3">Nenhum clube vinculado.</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>
</div>
@endsection
