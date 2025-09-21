@extends(request()->routeIs('public.*') ? 'layouts.guest' : 'layouts.app')

@section('title', 'Ficha do Atleta')

@push('head')
<style>
    #page-wrapper{ font-family: Arial, sans-serif; margin: 20px; }
    #page-wrapper h1{ margin-bottom: 10px; }
    #page-wrapper .info{ margin-bottom: 12px; }
    #page-wrapper .label{ font-weight: bold; }
    #page-wrapper table{ width: 100%; border-collapse: collapse; margin-top: 20px; }
    #page-wrapper th, #page-wrapper td{ border: 1px solid #ccc; padding: 8px; text-align: left; }
    #page-wrapper th{ background: #f2f2f2; }
</style>
@endpush

@php($isPublic = request()->routeIs('public.*'))
@php($backUrl = $isPublic ? route('landing') : route('athlete.index'))

@section('content')
<div id="page-wrapper" class="space-y-6">
  <a href="{{ $backUrl }}">&larr; Voltar</a>

  <h1>Ficha do Atleta</h1>

  <div class="info">
    <span class="label">Nome completo:</span>
    {{ $atleta->nome }}
  </div>

  <div class="info">
    <span class="label">Idade:</span>
    {{ $atleta->data_nascimento ? \Carbon\Carbon::parse($atleta->data_nascimento)->age : '-' }} anos
  </div>

  <div class="info">
    <span class="label">Categoria:</span>
    {{ $atleta->categoria ? ucfirst($atleta->categoria) : '-' }}
  </div>

  <div class="info">
    <span class="label">Clube atual:</span>
    {{ optional($atleta->clube)->nome ?? '-' }}
  </div>

  <div class="info">
    <span class="label">Situacao:</span>
    @if($atleta->situacao === 'irregular')
      <span style="color:red">Irregular</span>
    @else
      <span style="color:green">Apto</span>
    @endif
  </div>

  <h2>Historico de transferencias</h2>
  @if($atleta->transferencias->isEmpty())
    <p>Nenhuma transferencia registrada.</p>
  @else
    <table>
      <thead>
        <tr>
          <th>Clube de destino</th>
          <th>Data</th>
        </tr>
      </thead>
      <tbody>
        @foreach($atleta->transferencias as $t)
          <tr>
            <td>{{ optional($t->clubDestino)->nome ?? '-' }}</td>
            <td>{{ optional($t->created_at)->format('d/m/Y') }}</td>
          </tr>
        @endforeach
      </tbody>
    </table>
  @endif
</div>
@endsection
