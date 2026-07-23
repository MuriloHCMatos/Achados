<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Achados') }}</title>

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet" />

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="min-w-[320px] bg-slate-50 font-sans text-slate-900 antialiased">
        <div class="grid min-h-screen lg:grid-cols-2">
            <section class="relative hidden overflow-hidden border-r border-blue-100 bg-blue-50 p-10 lg:flex lg:flex-col lg:justify-between xl:p-14">
                <div class="pointer-events-none absolute -right-24 -top-20 h-72 w-72 rounded-full bg-blue-100/70"></div>
                <div class="pointer-events-none absolute -bottom-24 -left-20 h-64 w-64 rounded-full bg-emerald-100/70"></div>

                <a href="{{ route('dashboard') }}" class="relative inline-flex items-center gap-3 self-start">
                    <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-white text-blue-600 shadow-sm ring-1 ring-blue-100">
                        <x-application-logo class="h-7 w-7" />
                    </span>
                    <span class="text-xl font-bold tracking-tight text-slate-900">Achados</span>
                </a>

                <div class="relative max-w-lg">
                    <span class="mb-5 inline-flex rounded-full bg-white px-3 py-1 text-xs font-semibold text-blue-700 ring-1 ring-blue-100">Comunidade que ajuda</span>
                    <h1 class="text-4xl font-bold leading-tight tracking-tight text-slate-900 xl:text-5xl">Um caminho mais simples para reencontrar o que importa.</h1>
                    <p class="mt-5 text-lg leading-8 text-slate-600">Publique um item, indique o local e conecte-se com pessoas próximas de forma segura.</p>

                    <div class="mt-9 space-y-4">
                        <div class="flex items-start gap-3 text-slate-700">
                            <span class="mt-0.5 flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-blue-600 text-xs font-bold text-white">1</span>
                            <span>Cadastre em poucos minutos.</span>
                        </div>
                        <div class="flex items-start gap-3 text-slate-700">
                            <span class="mt-0.5 flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-blue-600 text-xs font-bold text-white">2</span>
                            <span>Informe a localização do item.</span>
                        </div>
                        <div class="flex items-start gap-3 text-slate-700">
                            <span class="mt-0.5 flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-blue-600 text-xs font-bold text-white">3</span>
                            <span>Encontre pessoas perto de você.</span>
                        </div>
                    </div>
                </div>

                <p class="relative text-sm text-slate-500">&copy; {{ date('Y') }} Achados</p>
            </section>

            <section class="flex items-center justify-center px-4 py-8 sm:px-6 lg:px-10">
                <div class="w-full max-w-md">
                    <a href="{{ route('dashboard') }}" class="mb-8 inline-flex items-center gap-2 lg:hidden">
                        <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-blue-600 text-white shadow-sm">
                            <x-application-logo class="h-5 w-5" />
                        </span>
                        <span class="font-bold tracking-tight text-slate-900">Achados</span>
                    </a>
                    <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-8">
                        {{ $slot }}
                    </div>
                </div>
            </section>
        </div>
    </body>
</html>
