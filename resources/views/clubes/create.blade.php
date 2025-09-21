@extends('layouts.app')

@section('title', 'Cadastrar Clube')

@push('head')
<style>
    #page-wrapper{ font-family: Arial, sans-serif; margin: 20px; }
    #page-wrapper label{ font-weight: bold; }
    #page-wrapper .row{ margin-top: 10px; }
  </style>
@endpush

@section('content')
<div id="page-wrapper" class="space-y-6">
<h1>Cadastrar Clube</h1>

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

  <form method="POST" action="{{ route('club.store') }}">
    @csrf

    <div class="row">
      <label>Nome do clube:</label><br>
      <input type="text" name="nome" value="{{ old('nome') }}" required>
    </div>

    <div class="row">
      <label>FederaÃ§Ã£o:</label><br>
      <select name="federacao_id" required @if(auth()->user()->hasRole('federacao')) readonly disabled @endif>
        <option value="">Selecione...</option>
        @foreach ($federacoes as $f)
          <option value="{{ $f->id }}" @selected(old('federacao_id')==$f->id)>
            {{ $f->sigla }} â€” {{ $f->nome }}
          </option>
        @endforeach
      </select>

      @if(auth()->user()->hasRole('federacao') && $federacoes->count() === 1)
        <input type="hidden" name="federacao_id" value="{{ $federacoes->first()->id }}">
      @endif
    </div>

    <div class="row">
      <label>CNPJ:</label><br>
      <input type="text" name="cnpj" id="cnpj" maxlength="18" value="{{ old('cnpj') }}" required>
      <small>Ex.: 12.345.678/0001-99</small>
    </div>

    <div class="row">
      <label>Cidade:</label><br>
      <input type="text" name="cidade" value="{{ old('cidade') }}" required>
    </div>

    <div class="row">
      <label>Estado (UF):</label><br>
      <input type="text" name="estado" value="{{ old('estado') }}" maxlength="2" style="text-transform:uppercase" required>
    </div>

    <div class="row">
      <label>SituaÃ§Ã£o:</label><br>
      <select name="situacao" required>
        <option value="apto" @selected(old('situacao', 'apto') === 'apto')>Apto</option>
        <option value="irregular" @selected(old('situacao', 'apto') === 'irregular')>Irregular</option>
      </select>
    </div>

    <div class="row">
      <label>WhatsApp do responsÃ¡vel (apenas admin visualiza na ficha):</label><br>
      <input type="text" name="whatsapp_admin" id="whatsapp_admin" maxlength="16" value="{{ old('whatsapp_admin') }}" placeholder="(11) 91234-5678">
    </div>

    <div class="row" style="margin-top:12px;">
      <button type="submit">Salvar</button>
      <a href="{{ route('club.index') }}">Cancelar</a>
    </div>
  </form>
</div>
@endsection

@push('scripts')
<script>
    function maskCNPJ(v) {
      v = v.replace(/\D/g,"");
      v = v.replace(/^(\d{2})(\d)/,"$1.$2");
      v = v.replace(/^(\d{2})\.(\d{3})(\d)/,"$1.$2.$3");
      v = v.replace(/\.(\d{3})(\d)/,".$1/$2");
      v = v.replace(/(\d{4})(\d)/,"$1-$2");
      return v;
    }
    function maskPhoneBR(v){
      v = v.replace(/\D/g,'');
      if (v.length > 11) v = v.slice(0,11);
      if (v.length > 10) {
        return v.replace(/^(\d{2})(\d{5})(\d{4})$/, '($1) $2-$3');
      }
      return v.replace(/^(\d{2})(\d{4})(\d{0,4})$/, '($1) $2-$3').trim();
    }
    document.addEventListener('DOMContentLoaded', function () {
      const cnpj = document.getElementById('cnpj');
      if (cnpj) cnpj.addEventListener('input', function(){ this.value = maskCNPJ(this.value); });

      const wa = document.getElementById('whatsapp_admin');
      if (wa) wa.addEventListener('input', function(){ this.value = maskPhoneBR(this.value); });
    });
  </script>
@endpush
