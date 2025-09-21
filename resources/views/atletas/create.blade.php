@extends('layouts.app')

@section('title', 'Cadastrar Atleta')

@section('content')
<div class="space-y-8">
    <section class="card-panel space-y-6">
        <div class="space-y-2">
            <span class="tag-pill">Cadastro oficial</span>
            <div>
                <h1 class="text-3xl font-semibold text-slate-900">Cadastrar atleta</h1>
                <p class="muted-text">Preencha os dados do atleta para registro nacional homologado pela LBZP em parceria com a CBB.</p>
            </div>
        </div>

        @if (session('ok'))
            <div class="rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-700">{{ session('ok') }}</div>
        @endif

        @if ($errors->any())
            <div class="space-y-2 rounded-2xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-700">
                @foreach ($errors->all() as $e)
                    <div>{{ $e }}</div>
                @endforeach
            </div>
        @endif

        <form id="form-atleta-create" method="POST" action="{{ route('athlete.store') }}" class="space-y-6">
            @csrf

            <div class="form-grid">
                <div class="space-y-2">
                    <label for="nome">Nome do atleta</label>
                    <input type="text" id="nome" name="nome" value="{{ old('nome') }}" required>
                </div>

                <div class="space-y-2">
                    <label for="cpf">CPF</label>
                    <input
                        type="text"
                        id="cpf"
                        name="cpf"
                        inputmode="numeric"
                        maxlength="14"
                        value="{{ old('cpf') }}"
                        required
                    >
                    <p class="text-xs text-slate-500">Digite os numeros; a mascara sera aplicada automaticamente.</p>
                </div>

                <div class="space-y-2">
                    <label for="data_nascimento">Data de nascimento</label>
                    <input
                        type="date"
                        id="data_nascimento"
                        name="data_nascimento"
                        value="{{ old('data_nascimento') }}"
                        required
                    >
                </div>

                <div class="space-y-2">
                    <label for="categoria">Categoria</label>
                    <select id="categoria" name="categoria" required>
                        @foreach ($categorias as $categoria)
                            <option value="{{ $categoria }}" @selected(old('categoria', 'masculino') === $categoria)>
                                {{ ucfirst($categoria) }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

            @if(auth()->user()->hasRole('clube') && $clubes->count() === 1)
                @php $c = $clubes->first(); @endphp
                <div class="space-y-2">
                    <label>Clube</label>
                    <div class="inline-flex items-center gap-2 rounded-full bg-brasilYellow/10 px-4 py-2 text-sm font-medium text-brasilBlue">
                        {{ $c->nome }} ({{ $c->federacao->sigla ?? $c->federacao->nome ?? '-' }})
                    </div>
                    <input type="hidden" name="clube_id" value="{{ $c->id }}">
                </div>
            @else
                <div class="space-y-3">
                    <label for="clube_busca">Clube</label>
                    <input type="hidden" id="clube_id" name="clube_id" value="{{ old('clube_id') }}">
                    <div id="clube_busca_wrapper" class="relative">
                        <input
                            type="text"
                            id="clube_busca"
                            placeholder="Digite o nome do clube para buscar..."
                            autocomplete="off"
                            aria-autocomplete="list"
                            aria-expanded="false"
                            aria-controls="ac-list"
                        >
                        <div id="ac-list" class="absolute left-0 right-0 top-full z-20 mt-2 hidden max-h-64 overflow-y-auto rounded-2xl border border-slate-200 bg-white shadow-soft" role="listbox"></div>
                    </div>
                </div>
            @endif

            <fieldset class="space-y-4">
                <legend class="text-sm font-semibold text-slate-600 uppercase tracking-[0.2em]">Endereco</legend>
                <div class="form-grid">
                    <div class="space-y-2">
                        <label for="endereco">Endereco</label>
                        <input type="text" id="endereco" name="endereco" value="{{ old('endereco') }}">
                    </div>
                    <div class="space-y-2">
                        <label for="numero">Numero</label>
                        <input type="text" id="numero" name="numero" value="{{ old('numero') }}">
                    </div>
                    <div class="space-y-2">
                        <label for="bairro">Bairro</label>
                        <input type="text" id="bairro" name="bairro" value="{{ old('bairro') }}">
                    </div>
                    <div class="space-y-2">
                        <label for="cidade">Cidade</label>
                        <input type="text" id="cidade" name="cidade" value="{{ old('cidade') }}">
                    </div>
                    <div class="space-y-2">
                        <label for="estado">Estado</label>
                        <input type="text" id="estado" name="estado" value="{{ old('estado') }}">
                    </div>
                    <div class="space-y-2">
                        <label for="cep">CEP</label>
                        <input type="text" id="cep" name="cep" value="{{ old('cep') }}">
                    </div>
                </div>
            </fieldset>

            <div class="flex flex-wrap items-center gap-3">
                <button type="submit" class="btn-primary">Salvar atleta</button>
                <a href="{{ route('athlete.index') }}" class="btn-secondary">Cancelar</a>
            </div>
        </form>
    </section>

    <div>
        <a href="{{ route('athlete.index') }}" class="layout-anchor">← Voltar à lista</a>
    </div>
</div>
@endsection

@push('scripts')
@if(!(auth()->user()->hasRole('clube') && $clubes->count() === 1))
<script>
    const IS_ADMIN = {!! auth()->user()->hasRole('admin') ? 'true' : 'false' !!};
    const FEDERACAO_ID = {!! auth()->user()->federacao_id ? (int)auth()->user()->federacao_id : 'null' !!};

    const input = document.getElementById('clube_busca');
    const list  = document.getElementById('ac-list');
    const hiddenId = document.getElementById('clube_id');
    const wrapper = document.getElementById('clube_busca_wrapper');

    let debounceTimer = null;

    function hideList() {
      if (!list) return;
      list.classList.add('hidden');
      if (input) input.setAttribute('aria-expanded', 'false');
    }

    function showList() {
      if (!list) return;
      list.classList.remove('hidden');
      if (input) input.setAttribute('aria-expanded', 'true');
    }

    function renderResults(items) {
      if (!list) return;
      list.innerHTML = '';
      if (!items || !items.length) {
        hideList();
        return;
      }
      items.forEach(it => {
        const option = document.createElement('button');
        option.type = 'button';
        option.className = 'block w-full px-4 py-2 text-left text-sm text-slate-600 hover:bg-slate-50';
        const fed = it.federacao_nome ? ` (${it.federacao_nome})` : '';
        option.textContent = `${it.nome}${fed}`;
        option.setAttribute('role', 'option');
        option.onclick = () => {
          if (hiddenId) hiddenId.value = it.id;
          if (input) input.value = `${it.nome}${fed}`;
          hideList();
        };
        list.appendChild(option);
      });
      showList();
    }

    async function buscarClubes(q) {
      if (!q || q.trim().length < 2) {
        hideList();
        return;
      }
      const params = new URLSearchParams({ q: q.trim() });
      if (!IS_ADMIN && FEDERACAO_ID) {
        params.append('federacao_id', String(FEDERACAO_ID));
      }
      try {
        const resp = await fetch(`{{ route('transfer.ajax.buscar.clubes') }}?` + params.toString());
        if (!resp.ok) throw new Error('Falha ao buscar clubes');
        const data = await resp.json();
        renderResults(data);
      } catch (e) {
        console.error(e);
        hideList();
      }
    }

    if (input) {
      input.addEventListener('input', () => {
        clearTimeout(debounceTimer);
        debounceTimer = setTimeout(() => buscarClubes(input.value), 220);
      });

      document.addEventListener('click', (ev) => {
        if (!wrapper || !wrapper.contains(ev.target)) {
          hideList();
        }
      });

      input.addEventListener('keydown', (ev) => {
        if (ev.key === 'Escape') hideList();
      });
    }
</script>
@endif

<script>
    function onlyDigits(str) {
      return (str || '').replace(/\D+/g, '');
    }
    function formatCPF(digits) {
      const v = onlyDigits(digits).slice(0, 11);
      const p1 = v.slice(0,3);
      const p2 = v.slice(3,6);
      const p3 = v.slice(6,9);
      const p4 = v.slice(9,11);
      let out = '';
      if (p1) out += p1;
      if (p2) out += (out ? '.' : '') + p2;
      if (p3) out += (out ? '.' : '') + p3;
      if (p4) out += (out ? '-' : '') + p4;
      return out;
    }

    const cpfInput = document.getElementById('cpf');
    if (cpfInput) {
      cpfInput.addEventListener('input', (e) => {
        const start = e.target.selectionStart ?? 0;
        const before = e.target.value;
        e.target.value = formatCPF(e.target.value);
        const diff = e.target.value.length - before.length;
        const nextPos = diff > 0 ? start + 1 : start;
        e.target.setSelectionRange(nextPos, nextPos);
      });

      cpfInput.value = formatCPF(cpfInput.value);
    }

    const formCreate = document.getElementById('form-atleta-create');
    if (formCreate) {
      formCreate.addEventListener('submit', () => {
        if (cpfInput) cpfInput.value = onlyDigits(cpfInput.value);
      });
    }
</script>
@endpush
