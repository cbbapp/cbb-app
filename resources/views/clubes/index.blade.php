@extends('layouts.app')

@section('title', 'Clubes - Listagem')

@push('head')
<style>
    #page-wrapper form.filters{ margin-bottom: 12px; padding: 8px; background: #f6f6f6; border: 1px solid #ddd; }
    #page-wrapper form.filters select{ margin-right: 8px; }
    #page-wrapper table{ border-collapse: collapse; width: 100%; }
    #page-wrapper th, #page-wrapper td{ border: 1px solid #ccc; padding: 6px; text-align: left; }
  </style>
@endpush

@section('content')
<div id="page-wrapper" class="space-y-6">
<h1>Clubes</h1>

  @if (session('ok'))
    <p style="color:green">{{ session('ok') }}</p>
  @endif

  {{-- Filtro por FederaÃ§Ã£o --}}
  <form method="GET" class="filters" action="{{ route('club.index') }}">
    <label for="federacao_id">FederaÃ§Ã£o:</label>
    <select name="federacao_id" id="federacao_id" onchange="this.form.submit()">
      <option value="">Todos</option>
      @foreach ($federacoes as $f)
        <option value="{{ $f->id }}" @selected((string)$federacaoId === (string)$f->id)>
          {{ $f->sigla }} â€” {{ $f->nome }}
        </option>
      @endforeach
    </select>
    <noscript><button type="submit">Filtrar</button></noscript>
    <a href="{{ route('club.index') }}">Limpar</a>
  </form>

  @can('club.create')
    <p><a href="{{ route('club.create') }}">+ Cadastrar clube</a></p>
  @endcan

  @php

    $filtroAtivo = filled($federacaoId) || filled($estado) || filled($q);

  @endphp



  @if ($itens->count() === 0)

    <p>Nenhum clube encontrado.</p>

  @elseif(!$filtroAtivo)

    @php

      $agrupados = collect($itens->items())

        ->groupBy(function ($c) {

          $fed = optional($c->federacao);

          return $fed?->sigla ?? $fed?->nome ?? 'Sem FederaÃ§Ã£o';

        })

        ->sortKeys()

        ->map(fn ($grupo) => $grupo->sortBy('nome')->values());

    @endphp



    @foreach($agrupados as $federacaoNome => $grupo)

      <div class="card" style="margin-bottom:16px;">

        <h2 style="margin:0 0 8px 0;">{{ $federacaoNome }}</h2>

        <table>

          <thead>

            <tr>

              <th>Nome</th>

              <th>FederaÃ§Ã£o</th>

              <th>SituaÃ§Ã£o</th>

              <th>AÃ§Ãµes</th>

            </tr>

          </thead>

          <tbody>

            @foreach($grupo as $c)

              <tr>

                <td>

                  <a href="{{ route('athlete.index', ['clube_id' => $c->id]) }}">

                    {{ $c->nome }}

                  </a>

                </td>

                <td>

                  @php $fed = optional($c->federacao); @endphp

                  @if ($fed)

                    <a href="{{ route('club.index', ['federacao_id' => $fed->id]) }}">

                      {{ $fed->sigla ?? $fed->nome }}

                    </a>

                  @else

                    -

                  @endif

                </td>

                <td>

                  @if($c->situacao === 'irregular')

                    <span style="color:red">Irregular</span>

                  @else

                    <span style="color:green">Apto</span>

                  @endif

                </td>

                <td>

                  @role('admin')

                    <a href="{{ route('club.edit', $c->id) }}">Editar</a>

                    |

                    <form method="POST" action="{{ route('club.destroy', $c->id) }}" onsubmit="return confirm('Excluir este clube?');" style="display:inline;">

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

    @endforeach



    <div style="margin-top:12px;">

      {{ $itens->links() }}

    </div>

  @else

    <table>

      <thead>

        <tr>

          <th>Nome</th>

          <th>FederaÃ§Ã£o</th>

          <th>SituaÃ§Ã£o</th>

          <th>AÃ§Ãµes</th>

        </tr>

      </thead>

      <tbody>

        @foreach ($itens as $c)

          <tr>

            <td>

              <a href="{{ route('athlete.index', ['clube_id' => $c->id]) }}">

                {{ $c->nome }}

              </a>

            </td>

            <td>

              @if ($c->federacao)

                <a href="{{ route('club.index', ['federacao_id' => $c->federacao->id]) }}">

                  {{ $c->federacao->sigla }}

                </a>

              @else

                -

              @endif

            </td>

            <td>

              @if($c->situacao === 'irregular')

                <span style="color:red">Irregular</span>

              @else

                <span style="color:green">Apto</span>

              @endif

            </td>

            <td>

              @role('admin')

                <a href="{{ route('club.edit', $c->id) }}">Editar</a>

                |

                <form method="POST" action="{{ route('club.destroy', $c->id) }}" onsubmit="return confirm('Excluir este clube?');" style="display:inline;">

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



    <div style="margin-top:12px;">

      {{ $itens->links() }}

    </div>

  @endif



  <p style="margin-top:16px;">
    <a href="{{ route('dashboard') }}">â† voltar ao painel</a>
  </p>
</div>
@endsection
