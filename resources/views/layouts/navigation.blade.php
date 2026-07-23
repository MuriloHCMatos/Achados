<nav x-data="{ open: false }" class="sticky top-0 z-40 border-b border-slate-200/90 bg-white/95 backdrop-blur">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="flex h-16 items-center justify-between gap-3">
            <a href="{{ route('dashboard') }}" class="inline-flex shrink-0 items-center gap-2.5 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2">
                <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-blue-600 text-white shadow-sm">
                    <x-application-logo class="h-5 w-5" />
                </span>
                <span class="text-lg font-bold tracking-tight text-slate-900">Achados</span>
            </a>

            <div class="hidden items-center gap-1 md:flex">
                <x-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">{{ __('Início') }}</x-nav-link>
                <x-nav-link :href="route('achados.index')" :active="request()->routeIs('achados.*')">{{ __('Achados') }}</x-nav-link>
                <x-nav-link :href="route('perdidos.index')" :active="request()->routeIs('perdidos.*')">{{ __('Perdidos') }}</x-nav-link>
            </div>

            <div class="hidden items-center gap-3 md:flex">
                @auth
                    <x-dropdown align="right" width="56">
                        <x-slot name="trigger">
                            <button type="button" class="inline-flex max-w-48 items-center gap-2 rounded-xl border border-slate-200 bg-white px-3 py-2 text-sm font-semibold text-slate-700 shadow-sm transition-colors hover:border-slate-300 hover:bg-slate-50 focus:outline-none focus:ring-2 focus:ring-blue-500">
                                <span class="flex h-6 w-6 items-center justify-center rounded-full bg-blue-100 text-xs font-bold text-blue-700">{{ Str::upper(Str::substr(Auth::user()->name, 0, 1)) }}</span>
                                <span class="truncate">{{ Auth::user()->name }}</span>
                                <svg class="h-4 w-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m6 9 6 6 6-6" /></svg>
                            </button>
                        </x-slot>

                        <x-slot name="content">
                            <div class="border-b border-slate-100 px-4 py-3">
                                <p class="truncate text-sm font-semibold text-slate-800">{{ Auth::user()->name }}</p>
                                <p class="truncate text-xs text-slate-500">{{ Auth::user()->email }}</p>
                            </div>
                            <x-dropdown-link :href="route('profile.edit')">{{ __('Minha conta') }}</x-dropdown-link>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <x-dropdown-link :href="route('logout')" onclick="event.preventDefault(); this.closest('form').submit();">{{ __('Sair') }}</x-dropdown-link>
                            </form>
                        </x-slot>
                    </x-dropdown>
                @else
                    <a href="{{ route('login') }}" class="inline-flex items-center justify-center rounded-xl px-4 py-2 text-sm font-semibold text-slate-700 transition-colors hover:bg-slate-100 focus:outline-none focus:ring-2 focus:ring-blue-500">Entrar</a>
                    <a href="{{ route('register') }}" class="inline-flex items-center justify-center rounded-xl bg-blue-600 px-4 py-2 text-sm font-semibold text-white shadow-sm transition-all hover:bg-blue-700 hover:shadow focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2">Criar conta</a>
                @endauth
            </div>

            <button type="button" @click="open = !open" :aria-expanded="open" aria-label="Abrir menu de navegação" class="inline-flex h-10 w-10 items-center justify-center rounded-xl border border-slate-200 text-slate-700 transition-colors hover:bg-slate-50 focus:outline-none focus:ring-2 focus:ring-blue-500 md:hidden">
                <svg x-show="!open" class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" /></svg>
                <svg x-cloak x-show="open" class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m6 6 12 12M18 6 6 18" /></svg>
            </button>
        </div>
    </div>

    <div x-cloak x-show="open" x-transition.origin.top class="border-t border-slate-200 bg-white md:hidden">
        <div class="space-y-1 px-4 py-3">
            <x-responsive-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">{{ __('Início') }}</x-responsive-nav-link>
            <x-responsive-nav-link :href="route('achados.index')" :active="request()->routeIs('achados.*')">{{ __('Achados') }}</x-responsive-nav-link>
            <x-responsive-nav-link :href="route('perdidos.index')" :active="request()->routeIs('perdidos.*')">{{ __('Perdidos') }}</x-responsive-nav-link>
        </div>

        <div class="border-t border-slate-100 px-4 py-3">
            @auth
                <a href="{{ route('profile.edit') }}" class="flex items-center gap-3 rounded-xl px-3 py-2 text-sm font-semibold text-slate-700 transition-colors hover:bg-slate-50">
                    <span class="flex h-8 w-8 items-center justify-center rounded-full bg-blue-100 text-xs font-bold text-blue-700">{{ Str::upper(Str::substr(Auth::user()->name, 0, 1)) }}</span>
                    <span class="min-w-0 flex-1 truncate">{{ Auth::user()->name }}</span>
                    <svg class="h-4 w-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m9 5 7 7-7 7" /></svg>
                </a>
                <form method="POST" action="{{ route('logout') }}" class="mt-1">
                    @csrf
                    <button type="submit" class="w-full rounded-xl px-3 py-2 text-left text-sm font-semibold text-slate-600 transition-colors hover:bg-slate-50 hover:text-slate-900">Sair</button>
                </form>
            @else
                <div class="grid grid-cols-2 gap-2">
                    <a href="{{ route('login') }}" class="inline-flex justify-center rounded-xl border border-slate-200 px-3 py-2.5 text-sm font-semibold text-slate-700">Entrar</a>
                    <a href="{{ route('register') }}" class="inline-flex justify-center rounded-xl bg-blue-600 px-3 py-2.5 text-sm font-semibold text-white">Criar conta</a>
                </div>
            @endauth
        </div>
    </div>
</nav>
