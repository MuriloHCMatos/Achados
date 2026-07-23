<x-app-layout>
    <div class="py-8 sm:py-10 lg:py-12" x-data="{
        showModal: false,
        item: { nome: '', endereco: '', descricao: '', distancia: '', contato: '', data: '', fotos: [] },
        fotoIndex: 0
    }">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col gap-5 sm:flex-row sm:items-end sm:justify-between">
                <div class="max-w-2xl">
                    <div
                        class="inline-flex items-center gap-2 rounded-full bg-blue-50 px-3 py-1.5 text-xs font-bold tracking-wide text-blue-700">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 21s7-5.5 7-12a7 7 0 1 0-14 0c0 6.5 7 12 7 12Z" />
                            <circle cx="12" cy="9" r="2" stroke-width="2" />
                        </svg>
                        LISTAGEM POR PROXIMIDADE
                    </div>
                    <h1 class="mt-3 text-3xl font-bold tracking-tight text-slate-900 sm:text-4xl">{{ $title }}
                    </h1>
                    <p class="mt-2 leading-6 text-slate-600">
                        @if ($title_lower == 'achados')
                            Itens encontrados pela comunidade, ordenados pela distância até você.
                        @else
                            Itens que precisam ser reencontrados, ordenados pela distância até você.
                        @endif
                    </p>
                </div>

                <a href="{{ route($title_lower . '.create') }}"
                    class="inline-flex min-h-12 w-full items-center justify-center gap-2 rounded-xl bg-blue-600 px-5 py-3 text-sm font-semibold text-white shadow-sm transition-all duration-200 hover:bg-blue-700 hover:shadow-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 sm:w-auto">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                    </svg>
                    Cadastrar {{ Str::lower($title) }}
                </a>
            </div>

            <!-- Barra de Pesquisa -->
            <div class="mb-8 rounded-2xl bg-white p-4 shadow-sm border border-slate-200">
                <form method="GET" action="{{ route($title_lower . '.index') }}"
                    class="flex flex-col sm:flex-row gap-3">

                    <!-- Mantém a geolocalização na URL ao pesquisar -->
                    @if (request('lat') && request('lon'))
                        <input type="hidden" name="lat" value="{{ request('lat') }}">
                        <input type="hidden" name="lon" value="{{ request('lon') }}">
                    @endif

                    <div class="relative flex-grow">
                        <!-- Ícone de Lupa -->
                        <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3">
                            <svg class="h-5 w-5 text-slate-400" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                            </svg>
                        </div>

                        <!-- Input de Pesquisa -->
                        <input type="search" name="search" value="{{ request('search') }}"
                            placeholder="Pesquisar por..."
                            class="block w-full rounded-xl border-slate-200 py-2.5 pl-10 pr-3 text-sm text-slate-900 focus:border-blue-500 focus:ring-blue-500">
                    </div>

                    <div class="flex gap-2">
                        <!-- Botão de Pesquisar -->
                        <x-primary-button type="submit" class="w-full sm:w-auto justify-center">
                            Pesquisar
                        </x-primary-button>

                        <!-- Botão de Limpar (Só aparece se houver uma pesquisa ativa) -->
                        @if (request()->filled('search'))
                            <a href="{{ route($title_lower . '.index', ['lat' => request('lat'), 'lon' => request('lon')]) }}"
                                class="inline-flex items-center justify-center rounded-xl border border-slate-300 bg-white px-4 py-2 text-sm font-semibold text-slate-700 shadow-sm hover:bg-slate-50">
                                Limpar
                            </a>
                        @endif
                    </div>
                </form>
            </div>

            @if ($itens->count() > 0)
                <!-- Banner de Localização -->
                <div id="location-banner"
                    class="mt-6 flex items-center gap-3 rounded-lg border border-blue-200 bg-blue-50 px-4 py-3 sm:mt-8">
                    <svg id="location-icon" class="h-5 w-5 text-blue-600" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd"
                            d="M5.05 4.05a7 7 0 119.9 9.9L10 18.9l-4.95-4.95a7 7 0 010-9.9zM10 11a2 2 0 100-4 2 2 0 000 4z"
                            clip-rule="evenodd" />
                    </svg>
                    <div class="flex-1 text-sm">
                        <p id="location-text" class="font-medium text-blue-900">Obtendo sua localização...</p>
                        <p id="location-coords" class="mt-1 text-xs text-blue-700"></p>
                    </div>
                    <button id="location-refresh"
                        class="ml-2 inline-flex items-center gap-1 rounded px-2 py-1 text-xs font-medium text-blue-600 hover:bg-blue-100 transition-colors">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                        </svg>
                        Atualizar
                    </button>
                </div>

                <div class="mt-6 flex items-center gap-2 text-sm text-slate-500">
                    <span class="h-2 w-2 rounded-full bg-emerald-500"></span>
                    {{ $itens->count() }} {{ $itens->count() === 1 ? 'item disponível' : 'itens disponíveis' }}
                </div>

                <div class="mt-4 grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3 lg:gap-6">
                    @foreach ($itens as $item)
                        @php
                            $fotos = $item->fotos->pluck('url')->all();
                        @endphp

                        <article
                            class="group flex min-w-0 flex-col overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm transition-all duration-200 hover:-translate-y-0.5 hover:border-blue-200 hover:shadow-md">
                            <div
                                class="relative flex h-44 items-center justify-center overflow-hidden bg-slate-100 sm:h-48">
                                @if (!empty($fotos))
                                    <img src="{{ asset('storage/' . $fotos[0]) }}" alt="Foto de {{ $item->nome }}"
                                        class="h-full w-full object-cover transition-transform duration-300 group-hover:scale-105">
                                @else
                                    <div class="flex flex-col items-center gap-2 text-slate-400">
                                        <span
                                            class="flex h-14 w-14 items-center justify-center rounded-2xl bg-white shadow-sm">
                                            <svg class="h-7 w-7" fill="none" stroke="currentColor"
                                                viewBox="0 0 24 24" aria-hidden="true">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.6"
                                                    d="M4 16l4.59-4.59a2 2 0 0 1 2.82 0L16 16m-2-2 1.59-1.59a2 2 0 0 1 2.82 0L20 14M6 20h12a2 2 0 0 0 2-2V6a2 2 0 0 0-2-2H6a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2Zm4-10h.01" />
                                            </svg>
                                        </span>
                                        <span class="text-xs font-medium">Sem foto</span>
                                    </div>
                                @endif

                                <span
                                    class="absolute left-3 top-3 inline-flex items-center gap-1 rounded-full bg-white/95 px-2.5 py-1 text-xs font-bold text-blue-700 shadow-sm backdrop-blur">
                                    <svg class="h-3.5 w-3.5" fill="currentColor" viewBox="0 0 20 20"
                                        aria-hidden="true">
                                        <path fill-rule="evenodd"
                                            d="M5.05 4.05a7 7 0 1 1 9.9 9.9L10 18.9l-4.95-4.95a7 7 0 0 1 0-9.9ZM10 11a2 2 0 1 0 0-4 2 2 0 0 0 0 4Z"
                                            clip-rule="evenodd" />
                                    </svg>
                                    {{ number_format($item->distancia, 2) }} km de você
                                </span>
                            </div>

                            <div class="flex flex-1 flex-col p-4 sm:p-5">
                                <div>
                                    <h2 class="truncate text-lg font-bold text-slate-900">{{ $item->nome }}</h2>
                                    <p class="mt-2 min-h-10 text-sm leading-5 text-slate-600 line-clamp-2">
                                        {{ $item->descricao }}</p>
                                </div>

                                <dl class="mt-4 space-y-2.5 border-t border-slate-100 pt-4 text-sm">
                                    <div class="flex items-start gap-2.5">
                                        <svg class="mt-0.5 h-4 w-4 shrink-0 text-slate-400" fill="none"
                                            stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M12 21s7-5.5 7-12a7 7 0 1 0-14 0c0 6.5 7 12 7 12Z" />
                                            <circle cx="12" cy="9" r="2" stroke-width="2" />
                                        </svg>
                                        <dd class="line-clamp-1 text-slate-600">{{ $item->endereco }}</dd>
                                    </div>
                                    <div class="flex items-center gap-2.5">
                                        <svg class="h-4 w-4 shrink-0 text-slate-400" fill="none"
                                            stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 0 0 2-2V7a2 2 0 0 0-2-2H5a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2Z" />
                                        </svg>
                                        <dd class="text-slate-600">{{ $item->data->format('d/m/Y') }}</dd>
                                    </div>
                                </dl>

                                <div class="mt-5 flex gap-2">
                                    <button type="button"
                                        @click='
                                            item = {
                                                nome: @json($item->nome),
                                                endereco: @json($item->endereco),
                                                descricao: @json($item->descricao),
                                                distancia: @json(number_format($item->distancia, 2)),
                                                contato: @json($item->contato),
                                                data: @json($item->data->format('d/m/Y')),
                                                fotos: @json($fotos)
                                            };
                                            fotoIndex = 0;
                                            showModal = true;'
                                        class="inline-flex min-h-11 flex-1 items-center justify-center gap-2 rounded-xl bg-blue-600 px-4 py-2.5 text-sm font-semibold text-white transition-colors hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2">
                                        <svg class="h-4 w-4" fill="none" stroke="currentColor"
                                            viewBox="0 0 24 24" aria-hidden="true">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M2.46 12C3.73 7.94 7.52 5 12 5s8.27 2.94 9.54 7c-1.27 4.06-5.06 7-9.54 7s-8.27-2.94-9.54-7Z" />
                                            <circle cx="12" cy="12" r="3" stroke-width="2" />
                                        </svg>
                                        Ver detalhes
                                    </button>

                                    @auth
                                        @if (auth()->user()->id == $item->idUser)
                                            <form action="{{ route($title_lower . '.edit', $item->id) }}" method="POST">
                                                @csrf
                                                <button type="submit"
                                                    class="inline-flex min-h-11 items-center justify-center rounded-xl border border-emerald-200 bg-emerald-50 px-3 text-emerald-700 transition-colors hover:bg-emerald-100 focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:ring-offset-2"
                                                    title="{{ $title_lower == 'achados' ? 'Marcar como devolvido' : 'Marcar como encontrado' }}">
                                                    <svg class="h-5 w-5" fill="none" stroke="currentColor"
                                                        viewBox="0 0 24 24" aria-hidden="true">
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                            stroke-width="2" d="m5 12 4 4L19 6" />
                                                    </svg>
                                                    <span
                                                        class="sr-only">{{ $title_lower == 'achados' ? 'Marcar como devolvido' : 'Marcar como encontrado' }}</span>
                                                </button>
                                            </form>
                                        @endif
                                    @endauth
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>
            @else
                <section
                    class="mt-6 rounded-2xl border border-dashed border-slate-300 bg-white px-5 py-12 text-center shadow-sm sm:mt-8 sm:px-8">
                    <span
                        class="mx-auto flex h-16 w-16 items-center justify-center rounded-2xl bg-blue-50 text-blue-600">
                        <svg class="h-8 w-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                            aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.7"
                                d="M9.17 16.17a4 4 0 0 1 5.66 0M9 10h.01M15 10h.01M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                        </svg>
                    </span>
                    <h2 class="mt-5 text-xl font-bold text-slate-900">Nenhum item por aqui ainda</h2>
                    <p class="mx-auto mt-2 max-w-md leading-6 text-slate-600">
                        @if ($title_lower == 'achados')
                            Não há itens encontrados próximos a você no momento.
                        @else
                            Não há itens perdidos registrados na comunidade no momento.
                        @endif
                    </p>
                    <a href="{{ route($title_lower . '.create') }}"
                        class="mt-6 inline-flex min-h-11 items-center justify-center gap-2 rounded-xl bg-blue-600 px-5 py-2.5 text-sm font-semibold text-white shadow-sm transition-colors hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                            aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 4v16m8-8H4" />
                        </svg>
                        Cadastrar {{ Str::lower($title) }}
                    </a>
                </section>
            @endif
        </div>

        @include('itens.item-detail-modal')
    </div>

    <script>
        // 🪄 O Blade (PHP) avisa o JS se o usuário logado tem um endereço salvo no banco!
        const temLocalizacaoPerfil = @json(Auth::check() && Auth::user()->latitude != null);

        /**
         * Atualiza o banner de localização com base nos 3 cenários possíveis
         */
        function updateLocationBanner(latitude, longitude) {
            const banner = document.getElementById('location-banner');
            const text = document.getElementById('location-text');
            const coords = document.getElementById('location-coords');
            const icon = document.getElementById('location-icon');

            // Removemos as cores antigas para garantir que o novo estado aplique as corretas
            text.classList.remove('text-blue-900', 'text-slate-700', 'text-emerald-900');
            icon.classList.remove('text-blue-600', 'text-slate-600', 'text-emerald-600');
            banner.classList.remove('bg-blue-50', 'border-blue-200', 'bg-slate-50', 'border-slate-200', 'bg-emerald-50',
                'border-emerald-200');

            if (latitude && longitude) {
                // ESTADO 1: GPS ATIVO (Localização precisa do navegador)
                text.textContent = '✓ Usando sua localização atual';
                text.classList.add('text-emerald-900');
                coords.textContent =
                    `Coordenadas: ${parseFloat(latitude).toFixed(4)}°, ${parseFloat(longitude).toFixed(4)}°`;
                icon.classList.add('text-emerald-600');
                banner.classList.add('bg-emerald-50', 'border-emerald-200');

            } else if (temLocalizacaoPerfil) {
                // ESTADO 2: PERFIL ATIVO (GPS falhou/ausente, mas o Laravel achou o endereço no banco)
                text.textContent = '✓ Usando localização do seu perfil';
                text.classList.add('text-emerald-900');
                coords.innerHTML = `<a href="{{ route('profile.edit') }}#minha-localizacao" class="underline transition-colors duration-200 hover:text-emerald-700 cursor-pointer">
                Deseja alterar o endereço salvo?
            </a>`;
                icon.classList.add('text-emerald-600');
                banner.classList.add('bg-emerald-50', 'border-emerald-200');

            } else {
                // ESTADO 3: PADRÃO (Sem GPS e Sem Perfil - Mostra o aviso original)
                text.textContent = 'Usando localização padrão';
                text.classList.add('text-slate-700');
                coords.innerHTML = `Habilite a localização para precisão melhor, 
            <a href="{{ route('profile.edit') }}#minha-localizacao" class="underline transition-colors duration-200 hover:text-red-600 cursor-pointer">
                ou digite você mesmo.
            </a>`;
                icon.classList.add('text-slate-600');
                banner.classList.add('bg-slate-50', 'border-slate-200');
            }
        }

        /**
         * Obtém localização do usuário via GPS
         */
        function getAndRedirectWithLocation() {
            const refreshBtn = document.getElementById('location-refresh');

            if (!navigator.geolocation) {
                console.warn('Geolocation não suportada');
                updateLocationBanner(null, null);
                return;
            }

            refreshBtn.disabled = true;
            refreshBtn.classList.add('opacity-50');

            navigator.geolocation.getCurrentPosition(
                function(position) {
                    const lat = position.coords.latitude;
                    const lon = position.coords.longitude;
                    const url = new URL(window.location);
                    url.searchParams.set('lat', lat);
                    url.searchParams.set('lon', lon);
                    window.location.href = url.toString();
                },
                function(error) {
                    console.warn('Erro ao obter localização:', error);
                    refreshBtn.disabled = false;
                    refreshBtn.classList.remove('opacity-50');
                    updateLocationBanner(null, null); // Isso agora vai cair no ESTADO 2 (se tiver perfil) ou ESTADO 3
                }, {
                    enableHighAccuracy: true,
                    timeout: 5000,
                    maximumAge: 0
                }
            );
        }

        document.addEventListener('DOMContentLoaded', () => {
            const urlParams = new URLSearchParams(window.location.search);
            const userLat = urlParams.get('lat');
            const userLon = urlParams.get('lon');
            const refreshBtn = document.getElementById('location-refresh');

            // Se já tem coordenadas na URL, atualizar banner para GPS
            if (userLat && userLon) {
                updateLocationBanner(userLat, userLon);
            } else {
                // Tentar obter localização automaticamente (GPS)
                if (navigator.geolocation) {
                    navigator.geolocation.getCurrentPosition(
                        function(position) {
                            const lat = position.coords.latitude;
                            const lon = position.coords.longitude;
                            updateLocationBanner(lat, lon);

                            // Redirecionar com coordenadas exatas
                            const url = new URL(window.location);
                            url.searchParams.set('lat', lat);
                            url.searchParams.set('lon', lon);
                            window.location.href = url.toString();
                        },
                        function(error) {
                            // O usuário bloqueou o GPS ou falhou. O sistema decide entre Perfil (2) ou Padrão (3).
                            console.warn('Não foi possível obter localização via GPS:', error);
                            updateLocationBanner(null, null);
                        }, {
                            enableHighAccuracy: true,
                            timeout: 5000,
                            maximumAge: 0
                        }
                    );
                } else {
                    updateLocationBanner(null, null);
                }
            }

            // Event listener para botão de atualizar (se ele existir na view)
            if (refreshBtn) {
                refreshBtn.addEventListener('click', getAndRedirectWithLocation);
            }
        });
    </script>

</x-app-layout>
