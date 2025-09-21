<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ trim($__env->yieldContent('title', config('app.name', 'LBZP & CBB'))) }}</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        brasilBlue: '#0b3d91',
                        brasilGreen: '#0f5132',
                        brasilYellow: '#f4ba1b',
                        brasilSky: '#0ea5e9',
                    },
                    boxShadow: {
                        soft: '0 20px 45px rgba(15,23,42,0.12)',
                    },
                },
            },
        };
    </script>
    <style type="text/tailwindcss">
        @layer base {
            body { @apply bg-slate-50 text-slate-900 font-[Inter]; }
            h1 { @apply text-3xl font-semibold text-slate-900; }
            h2 { @apply text-2xl font-semibold text-slate-900; }
            h3 { @apply text-lg font-semibold text-slate-800; }
            label { @apply text-sm font-semibold text-slate-700; }
            input[type='text'],
            input[type='email'],
            input[type='password'],
            input[type='date'],
            input[type='number'],
            input[type='file'],
            select,
            textarea { @apply w-full rounded-2xl border border-slate-200 bg-white px-4 py-3 text-sm text-slate-700 shadow-inner focus:border-brasilBlue focus:outline-none focus:ring-2 focus:ring-brasilSky/40; }
            table { @apply w-full border-collapse rounded-2xl overflow-hidden; }
            th { @apply bg-slate-100 text-left text-xs font-semibold uppercase tracking-wide text-slate-600 px-4 py-3; }
            td { @apply border-t border-slate-200 px-4 py-3 text-sm text-slate-600; }
        }
        @layer components {
            .card-panel { @apply rounded-3xl bg-white p-8 shadow-soft; }
            .section-title { @apply text-lg font-semibold text-slate-900; }
            .muted-text { @apply text-sm text-slate-500; }
            .btn-primary { @apply inline-flex items-center justify-center rounded-full bg-brasilBlue px-5 py-2 text-sm font-semibold text-white shadow-lg shadow-brasilBlue/40 transition hover:bg-brasilGreen disabled:opacity-60 disabled:cursor-not-allowed; }
            .btn-secondary { @apply inline-flex items-center justify-center rounded-full border border-slate-200 px-5 py-2 text-sm font-semibold text-brasilBlue hover:bg-slate-100; }
            .tag-pill { @apply inline-flex items-center gap-2 rounded-full bg-slate-100 px-3 py-1 text-xs font-medium uppercase tracking-[0.3em] text-slate-600; }
            .form-grid { @apply grid gap-6 md:grid-cols-2; }
            .form-grid-3 { @apply grid gap-6 md:grid-cols-3; }
            .layout-anchor { @apply text-sm font-medium text-brasilBlue hover:underline; }
        }
    </style>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    @stack('head')
</head>
<body class="min-h-screen bg-slate-50 text-slate-900 font-[Inter] antialiased">
    <div class="min-h-screen flex flex-col">
        <header class="relative overflow-hidden text-white shadow-lg">
            <div class="absolute inset-0 bg-gradient-to-r from-brasilGreen via-brasilBlue to-brasilYellow"></div>
            <div class="absolute inset-y-0 right-0 h-full w-[36rem] translate-x-1/3 rounded-full bg-white/10 blur-3xl"></div>
            <div class="relative">
                <div class="max-w-7xl mx-auto w-full px-6 py-6 flex flex-col gap-6 lg:flex-row lg:items-center lg:justify-between">
                    <div class="flex items-center gap-5">
                        <img src="{{ asset('images/logo-lbzp.png') }}" alt="Logo LBZP" class="h-20 w-auto drop-shadow-lg">
                        <div>
                            <p class="text-2xl font-semibold leading-tight uppercase tracking-wide">Liga Brasileira de Zerbin, Petanca e Rafa</p>
                            <p class="text-sm text-slate-100/90">Entidade nacional certificada pelo Ministerio do Esporte.</p>
                            <p class="text-xs text-slate-100/80">Integracao oficial com a Confederacao Brasileira de Bocha (CBB).</p>
                        </div>
                    </div>
                    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:gap-6">
                        <div class="flex items-center gap-4">
                            <div class="text-right hidden sm:block">
                                <span class="text-xs uppercase tracking-[0.35em] text-slate-100/80">Parceria</span>
                                <p class="font-medium text-base">Confederacao Brasileira de Bocha</p>
                            </div>
                            <img src="{{ asset('images/logo-cbb.png') }}" alt="Logo CBB" class="h-20 w-auto drop-shadow-lg">
                        </div>
                        <div class="flex items-center justify-end gap-3 text-sm">
                            @auth
                                <div class="text-right">
                                    <p class="text-xs uppercase tracking-[0.25em] text-slate-100/80">Usuario</p>
                                    <p class="font-semibold">{{ auth()->user()->name }}</p>
                                    <p class="text-xs text-slate-100/80">{{ auth()->user()->email }}</p>
                                </div>
                                <nav class="flex items-center gap-2">
                                    <a href="{{ route('dashboard') }}" class="px-4 py-2 rounded-full bg-white/20 hover:bg-white/30 transition">Painel</a>
                                    <a href="{{ route('profile.edit') }}" class="px-4 py-2 rounded-full bg-white/10 hover:bg-white/20 transition">Perfil</a>
                                    <form method="POST" action="{{ route('logout') }}" class="inline">
                                        @csrf
                                        <button type="submit" class="px-4 py-2 rounded-full bg-white/10 hover:bg-white/20 transition">Sair</button>
                                    </form>
                                </nav>
                            @else
                                <nav class="flex items-center gap-2">
                                    <a href="{{ route('login') }}" class="px-4 py-2 rounded-full bg-white/20 hover:bg-white/30 transition">Entrar</a>
                                    @if (Route::has('register'))
                                        <a href="{{ route('register') }}" class="px-4 py-2 rounded-full bg-white/10 hover:bg-white/20 transition">Cadastrar</a>
                                    @endif
                                </nav>
                            @endauth
                        </div>
                    </div>
                </div>
            </div>
        </header>

        @isset($header)
            <div class="bg-white/80 backdrop-blur supports-[backdrop-filter]:bg-white/70 border-b border-slate-200/70">
                <div class="max-w-7xl mx-auto px-6 py-6">
                    {{ $header }}
                </div>
            </div>
        @endisset

        <main class="flex-1 w-full px-6 py-10">
            <div class="max-w-7xl mx-auto space-y-6">
                {{ $slot ?? '' }}
                @yield('content')
            </div>
        </main>

        <footer class="bg-slate-900 text-slate-200 py-6">
            <div class="max-w-7xl mx-auto px-6 flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between text-sm">
                <p>&copy; {{ date('Y') }} Liga Brasileira de Zerbin, Petanca e Rafa. Todos os direitos reservados.</p>
                <p class="text-slate-400">Sistema conjunto com a Confederacao Brasileira de Bocha.</p>
            </div>
        </footer>
    </div>

    @stack('scripts')
</body>
</html>
