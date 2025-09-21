@extends('layouts.app')

@section('title', 'Cadastrar Federação')

@push('head')
<style>
    #page-wrapper{ font-family: Arial, sans-serif; margin:20px; }
    #page-wrapper .row{ margin-bottom: 10px; }
    #page-wrapper label{ display:block; font-weight:600; margin-bottom:4px; }
    #page-wrapper input[type="text"], #page-wrapper input[type="email"], #page-wrapper input[type="url"]{ width:360px; max-width:100%; padding:6px; }
    #page-wrapper .hint{ font-size:12px; color:#555; }
  </style>
@endpush

@section('content')
<div id="page-wrapper" class="space-y-6">
<h1>Cadastrar Federação</h1>

  @if ($errors->any())
    <div style="color:red">
      @foreach ($errors->all() as $e)
        <div>{{ $e }}</div>
      @endforeach
    </div>
  @endif

  <form method="POST" action="{{ route('federation.store') }}">
    @csrf

    <div class="row">
      <label>Nome da Entidade</label>
      <input type="text" name="nome" value="{{ old('nome') }}" required>
    </div>

    <div class="row">
      <label>Sigla</label>
      <input type="text" name="sigla" value="{{ old('sigla') }}" required>
    </div>

    <div class="row">
      <label>CNPJ</label>
      <input type="text" name="cnpj" id="cnpj" maxlength="18" value="{{ old('cnpj') }}" required placeholder="00.000.000/0000-00" autocomplete="off" inputmode="numeric">
      <div class="hint">Será salvo apenas com dígitos. Formatação automática no campo.</div>
    </div>

    <div class="row">
      <label>Presidente</label>
      <input type="text" name="presidente" value="{{ old('presidente') }}" required>
    </div>

    <div class="row">
      <label>Site (opcional)</label>
      <input type="text" name="site" value="{{ old('site') }}">
    </div>

    <div class="row">
      <label>E-mail (opcional)</label>
      <input type="email" name="email" value="{{ old('email') }}">
    </div>

    <div class="row">
      <label>Situação:</label>
      <select name="situacao" required>
        <option value="apto" @selected(old('situacao', 'apto') === 'apto')>Apto</option>
        <option value="irregular" @selected(old('situacao', 'apto') === 'irregular')>Irregular</option>
      </select>
    </div>

    <div class="row">
      <button type="submit">Salvar</button>
      <a href="{{ route('federation.index') }}">Cancelar</a>
    </div>
  </form>
</div>
@endsection

@push('scripts')
<script>
    // Máscara simples do CNPJ no input (##.###.###/####-##)
    const cnpj = document.getElementById('cnpj');
    if (cnpj) {
      const mask = (val) => {
        let v = (val || '').replace(/\D+/g,'').slice(0,14);
        // monta a máscara incrementalmente
        if (v.length >= 3 && v.length <= 5) v = v.replace(/^(\d{2})(\d{0,3})/, '$1.$2');
        if (v.length >= 6 && v.length <= 8) v = v.replace(/^(\d{2})(\d{3})(\d{0,3})/, '$1.$2.$3');
        if (v.length >= 9 && v.length <= 12) v = v.replace(/^(\d{2})(\d{3})(\d{3})(\d{0,4})/, '$1.$2.$3/$4');
        if (v.length >= 13) v = v.replace(/^(\d{2})(\d{3})(\d{3})(\d{4})(\d{0,2}).*/, '$1.$2.$3/$4-$5');
        return v;
      };
      cnpj.addEventListener('input', () => {
        const pos = cnpj.selectionStart;
        const before = cnpj.value;
        cnpj.value = mask(cnpj.value);
        const delta = cnpj.value.length - before.length;
        cnpj.setSelectionRange(pos + delta, pos + delta);
      });
      // aplica no load
      cnpj.value = mask(cnpj.value);
    }
  </script>
@endpush
