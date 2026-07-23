<x-app-layout>
    <section class="relative overflow-hidden border-b border-blue-100 bg-blue-50">
        <div class="pointer-events-none absolute -right-20 -top-24 h-64 w-64 rounded-full bg-blue-100/80 sm:h-96 sm:w-96"></div>
        <div class="pointer-events-none absolute -bottom-28 -left-16 h-56 w-56 rounded-full bg-emerald-100/70 sm:h-80 sm:w-80"></div>

        <div class="relative mx-auto max-w-7xl px-4 py-12 sm:px-6 sm:py-16 lg:px-8 lg:py-20">
            <div class="max-w-3xl">
                <span class="inline-flex items-center gap-2 rounded-full border border-blue-200 bg-white/90 px-3 py-1.5 text-xs font-bold tracking-wide text-blue-700 shadow-sm">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 21s7-5.5 7-12a7 7 0 1 0-14 0c0 6.5 7 12 7 12Z" /><circle cx="12" cy="9" r="2" stroke-width="2" /></svg>
                    ACHADOS E PERDIDOS
                </span>
                <h1 class="mt-5 text-3xl font-bold leading-tight tracking-tight text-slate-900 sm:text-4xl lg:text-5xl">Perdeu algo ou encontrou um item? Nós conectamos você ao dono.</h1>
                <p class="mt-5 max-w-2xl text-base leading-7 text-slate-600 sm:text-lg">Publique com detalhes, indique a localização e descubra itens próximos em uma comunidade pronta para ajudar.</p>

                <div class="mt-8 flex flex-col gap-3 sm:flex-row sm:items-center">
                    <a href="{{ route('perdidos.create') }}" class="inline-flex min-h-12 items-center justify-center gap-2 rounded-xl bg-blue-600 px-5 py-3 text-sm font-semibold text-white shadow-sm transition-all duration-200 hover:bg-blue-700 hover:shadow-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" /></svg>
                        Cadastrar item perdido
                    </a>
                    <a href="{{ route('achados.create') }}" class="inline-flex min-h-12 items-center justify-center gap-2 rounded-xl border border-emerald-200 bg-white px-5 py-3 text-sm font-semibold text-emerald-700 shadow-sm transition-all duration-200 hover:border-emerald-300 hover:bg-emerald-50 hover:shadow-md focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:ring-offset-2">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" /></svg>
                        Cadastrar item encontrado
                    </a>
                </div>
            </div>

            <div class="mt-10 grid max-w-3xl grid-cols-2 gap-3 sm:mt-12 sm:grid-cols-3">
                <div class="rounded-xl border border-white bg-white/80 p-3 shadow-sm backdrop-blur sm:p-4">
                    <p class="text-xl font-bold text-slate-900">1</p>
                    <p class="mt-1 text-xs font-medium text-slate-600 sm:text-sm">Cadastro simples</p>
                </div>
                <div class="rounded-xl border border-white bg-white/80 p-3 shadow-sm backdrop-blur sm:p-4">
                    <p class="text-xl font-bold text-slate-900">2</p>
                    <p class="mt-1 text-xs font-medium text-slate-600 sm:text-sm">Localização precisa</p>
                </div>
                <div class="col-span-2 rounded-xl border border-white bg-white/80 p-3 shadow-sm backdrop-blur sm:col-span-1 sm:p-4">
                    <p class="text-xl font-bold text-slate-900">3</p>
                    <p class="mt-1 text-xs font-medium text-slate-600 sm:text-sm">Conexões próximas</p>
                </div>
            </div>
        </div>
    </section>

    <section class="py-12 sm:py-16 lg:py-20">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="max-w-2xl">
                <span class="text-sm font-bold text-blue-700">COMO FUNCIONA</span>
                <h2 class="mt-2 text-2xl font-bold tracking-tight text-slate-900 sm:text-3xl">Três passos para aproximar pessoas e pertences.</h2>
                <p class="mt-3 leading-7 text-slate-600">Tudo o que você precisa para informar, localizar e se conectar em um fluxo rápido.</p>
            </div>

            <div class="mt-8 grid grid-cols-1 gap-4 md:grid-cols-3 md:gap-6">
                <article class="group rounded-2xl border border-slate-200 bg-white p-5 shadow-sm transition-all duration-200 hover:-translate-y-1 hover:border-blue-200 hover:shadow-md sm:p-6">
                    <div class="flex items-center justify-between">
                        <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-blue-100 text-blue-700">
                            <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 4v16m8-8H4" /><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M19 5v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h10a2 2 0 0 1 2 2Z" /></svg>
                        </span>
                        <span class="text-sm font-bold text-slate-300">01</span>
                    </div>
                    <h3 class="mt-5 text-lg font-bold text-slate-900">Cadastre o item</h3>
                    <p class="mt-2 text-sm leading-6 text-slate-600">Informe título, descrição, data, contato e fotos para tornar a identificação mais fácil.</p>
                </article>

                <article class="group rounded-2xl border border-slate-200 bg-white p-5 shadow-sm transition-all duration-200 hover:-translate-y-1 hover:border-blue-200 hover:shadow-md sm:p-6">
                    <div class="flex items-center justify-between">
                        <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-emerald-100 text-emerald-700">
                            <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 21s7-5.5 7-12a7 7 0 1 0-14 0c0 6.5 7 12 7 12Z" /><circle cx="12" cy="9" r="2.5" stroke-width="1.8" /></svg>
                        </span>
                        <span class="text-sm font-bold text-slate-300">02</span>
                    </div>
                    <h3 class="mt-5 text-lg font-bold text-slate-900">Mapeie a localização</h3>
                    <p class="mt-2 text-sm leading-6 text-slate-600">Selecione o endereço no mapa para registrar com precisão onde o item foi perdido ou encontrado.</p>
                </article>

                <article class="group rounded-2xl border border-slate-200 bg-white p-5 shadow-sm transition-all duration-200 hover:-translate-y-1 hover:border-blue-200 hover:shadow-md sm:p-6">
                    <div class="flex items-center justify-between">
                        <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-violet-100 text-violet-700">
                            <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M16 20v-1.5A4.5 4.5 0 0 0 11.5 14h-3A4.5 4.5 0 0 0 4 18.5V20m13.5-6a4 4 0 0 1 4 4V20m-4-6a4 4 0 0 0-2.5-3.7M10 10a3 3 0 1 0 0-6 3 3 0 0 0 0 6Zm7-1a2.5 2.5 0 1 0 0-5" /></svg>
                        </span>
                        <span class="text-sm font-bold text-slate-300">03</span>
                    </div>
                    <h3 class="mt-5 text-lg font-bold text-slate-900">Veja quem está perto</h3>
                    <p class="mt-2 text-sm leading-6 text-slate-600">A distância em quilômetros é calculada conforme sua localização, facilitando um reencontro seguro.</p>
                </article>
            </div>
        </div>
    </section>

    <section class="border-y border-slate-200 bg-white py-12 sm:py-16">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 gap-4 md:grid-cols-2 md:gap-6">
                <a href="{{ route('achados.index') }}" onclick="redirectWithGeolocation(this.href); return false;" class="group flex items-center gap-4 rounded-2xl border border-slate-200 bg-slate-50 p-5 transition-all duration-200 hover:border-blue-200 hover:bg-blue-50 hover:shadow-sm sm:p-6">
                    <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-white text-blue-600 shadow-sm ring-1 ring-slate-200">
                        <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="m21 15-5-5L5 21M3 5h18v14H3zM8 9h.01" /></svg>
                    </span>
                    <span class="min-w-0 flex-1">
                        <span class="block font-bold text-slate-900">Explorar itens achados</span>
                        <span class="mt-1 block text-sm text-slate-600">Veja itens que alguém encontrou perto de você.</span>
                    </span>
                    <svg class="h-5 w-5 shrink-0 text-slate-400 transition-transform duration-200 group-hover:translate-x-1 group-hover:text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m9 5 7 7-7 7" /></svg>
                </a>
                <a href="{{ route('perdidos.index') }}" onclick="redirectWithGeolocation(this.href); return false;" class="group flex items-center gap-4 rounded-2xl border border-slate-200 bg-slate-50 p-5 transition-all duration-200 hover:border-blue-200 hover:bg-blue-50 hover:shadow-sm sm:p-6">
                    <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-white text-emerald-600 shadow-sm ring-1 ring-slate-200">
                        <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 21s7-5.5 7-12a7 7 0 1 0-14 0c0 6.5 7 12 7 12Z" /><circle cx="12" cy="9" r="2.5" stroke-width="1.8" /></svg>
                    </span>
                    <span class="min-w-0 flex-1">
                        <span class="block font-bold text-slate-900">Explorar itens perdidos</span>
                        <span class="mt-1 block text-sm text-slate-600">Ajude a comunidade a devolver o que foi perdido.</span>
                    </span>
                    <svg class="h-5 w-5 shrink-0 text-slate-400 transition-transform duration-200 group-hover:translate-x-1 group-hover:text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m9 5 7 7-7 7" /></svg>
                </a>
            </div>
        </div>
    </section>

    <script>
        /**
         * Obtém a localização do usuário via Geolocation API e redireciona
         */
        function redirectWithGeolocation(targetUrl) {
            if (!navigator.geolocation) {
                console.warn('Geolocation não suportada. Usando URL padrão.');
                window.location.href = targetUrl;
                return;
            }

            // Mostrar que está carregando
            const originalText = event.target.innerText || event.target.textContent;
            event.target.innerText = 'Obtendo localização...';

            navigator.geolocation.getCurrentPosition(
                (position) => {
                    const url = new URL(targetUrl, window.location.origin);
                    url.searchParams.append('lat', position.coords.latitude);
                    url.searchParams.append('lon', position.coords.longitude);
                    window.location.href = url.toString();
                },
                (error) => {
                    console.warn('Não foi possível obter localização:', error);
                    event.target.innerText = originalText;
                    // Redireciona sem localização (usa padrão)
                    window.location.href = targetUrl;
                },
                {
                    enableHighAccuracy: true,
                    timeout: 10000,
                    maximumAge: 0
                }
            );
        }
    </script>
</x-app-layout>
