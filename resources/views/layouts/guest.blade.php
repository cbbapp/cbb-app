<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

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
            label { @apply text-sm font-semibold text-slate-700; }
            input[type='text'],
            input[type='email'],
            input[type='password'],
            input[type='date'],
            input[type='number'],
            select,
            textarea { @apply w-full rounded-2xl border border-slate-200 bg-white px-4 py-3 text-sm text-slate-700 shadow-inner focus:border-brasilBlue focus:outline-none focus:ring-2 focus:ring-brasilSky/40; }
        }
        @layer components {
            .card-panel { @apply rounded-3xl bg-white p-8 shadow-soft; }
            .btn-primary { @apply inline-flex items-center justify-center rounded-full bg-brasilBlue px-5 py-2 text-sm font-semibold text-white shadow-lg shadow-brasilBlue/40 transition hover:bg-brasilGreen; }
            .btn-secondary { @apply inline-flex items-center justify-center rounded-full border border-slate-200 px-5 py-2 text-sm font-semibold text-brasilBlue hover:bg-slate-100; }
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
            <div class="absolute inset-y-0 right-0 h-full w-[30rem] translate-x-1/3 rounded-full bg-white/10 blur-3xl"></div>
            <div class="relative">
                <div class="max-w-5xl mx-auto px-6 py-8 flex flex-col gap-6 lg:flex-row lg:items-center lg:justify-between">
                    <div class="flex items-center gap-5">
                        <img src="{{ asset('images/logo-lbzp.png') }}" alt="Logo LBZP" class="h-16 w-auto drop-shadow-lg">
                        <div>
                            <p class="text-xl font-semibold uppercase tracking-wide">Liga Brasileira de Zerbin, Petanca e Rafa</p>
                            <p class="text-sm text-slate-100/85">Certificada pelo Ministerio do Esporte.</p>
                            <p class="text-xs text-slate-100/75">Apoio institucional da Confederacao Brasileira de Bocha.</p>
                        </div>
                    </div>
                    <div class="flex flex-col items-start gap-3 text-sm sm:flex-row sm:items-center">
                        <div class="flex items-center gap-3">
                            <span class="hidden text-xs uppercase tracking-[0.35em] text-white/80 sm:inline">Parceria</span>
                            <img src="{{ asset('images/logo-cbb.png') }}" alt="Logo CBB" class="h-12 w-auto drop-shadow-lg">
                        </div>
                        <div class="flex items-center gap-3">
                            <a href="{{ route('landing') }}" class="px-4 py-2 rounded-full bg-white/15 hover:bg-white/25 transition">Inicio</a>
                            <a href="{{ route('login') }}" class="px-4 py-2 rounded-full bg-white/15 hover:bg-white/25 transition">Entrar</a>
                            @if (Route::has('register'))
                                <a href="{{ route('register') }}" class="px-4 py-2 rounded-full bg-white/10 hover:bg-white/20 transition">Cadastrar</a>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </header>

        <main class="flex-1 w-full px-6 py-10">
            <div class="max-w-4xl mx-auto space-y-6">
                {{ $slot ?? '' }}
                @yield('content')
            </div>
        </main>

        <footer class="bg-slate-900 text-slate-200 py-6">
            <div class="max-w-5xl mx-auto px-6 text-sm text-slate-300">
                &copy; {{ date('Y') }} Liga Brasileira de Zerbin, Petanca e Rafa com apoio da Confederacao Brasileira de Bocha.
            </div>
        </footer>
    </div>

    @stack('scripts')
</body>
</html>
