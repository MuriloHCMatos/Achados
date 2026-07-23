<x-app-layout>
    <x-slot name="header">
        <div>
            <p class="text-sm font-semibold text-blue-700">CONFIGURAÇÕES</p>
            <h1 class="mt-1 text-2xl font-bold tracking-tight text-slate-900">Minha conta</h1>
            <p class="mt-1 text-sm text-slate-600">Gerencie seus dados e preferências de acesso.</p>
        </div>
    </x-slot>

    <div class="py-8 sm:py-10 lg:py-12">
        <div class="mx-auto max-w-4xl space-y-5 px-4 sm:px-6 lg:px-8">
            <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-7">
                @include('profile.partials.update-profile-information-form')
            </div>

            <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-7">
                @include('profile.partials.update-password-form')
            </div>

            <div class="rounded-2xl border border-red-100 bg-white p-5 shadow-sm sm:p-7">
                @include('profile.partials.delete-user-form')
            </div>
        </div>
    </div>

    <div id="minha-localizacao" class="p-4 sm:p-8 bg-white shadow sm:rounded-lg mb-6">
        <div class="max-w-xl">
            <header>
                <h2 class="text-lg font-medium text-gray-900">
                    Minha Localização
                </h2>
                <p class="mt-1 text-sm text-gray-600">
                    Defina um endereço padrão para calcular a distância dos itens quando a localização automática
                    falhar.
                </p>
            </header>

            <form method="post" action="{{ route('profile.update-location') }}" class="mt-6 space-y-6">
                @csrf
                @method('patch')

                <div class="relative">
                    <x-input-label for="endereco_perfil" value="Seu Endereço" />
                    <x-text-input id="endereco_perfil" name="endereco" type="text" class="mt-1 block w-full"
                        :value="Auth::user()->endereco" autocomplete="off" placeholder="Digite seu bairro, rua ou cidade..." />

                    <ul id="sugestoes-perfil"
                        class="hidden absolute z-50 left-0 right-0 mt-1 bg-white border border-slate-200 rounded-xl shadow-lg max-h-60 overflow-y-auto divide-y divide-slate-100 text-sm">
                    </ul>

                    <input type="hidden" id="latitude_perfil" name="latitude" value="{{ Auth::user()->latitude }}">
                    <input type="hidden" id="longitude_perfil" name="longitude" value="{{ Auth::user()->longitude }}">
                </div>

                <div class="flex items-center gap-4">
                    <x-primary-button>Salvar</x-primary-button>
                </div>
            </form>
        </div>
    </div>

    <!-- Script do OpenStreetMap para o Perfil -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const input = document.getElementById('endereco_perfil');
            const lista = document.getElementById('sugestoes-perfil');
            const lat = document.getElementById('latitude_perfil');
            const lon = document.getElementById('longitude_perfil');
            let timer = null;

            input.addEventListener('input', function() {
                clearTimeout(timer);
                if (this.value.length < 3) {
                    lista.classList.add('hidden');
                    return;
                }
                timer = setTimeout(async () => {
                    const url =
                        `https://nominatim.openstreetmap.org/search?format=json&q=${encodeURIComponent(this.value)}&countrycodes=br&limit=5`;
                    try {
                        const res = await fetch(url);
                        const places = await res.json();

                        lista.innerHTML = '';
                        if (places.length === 0) {
                            lista.classList.add('hidden');
                            return;
                        }

                        places.forEach(place => {
                            const li = document.createElement('li');
                            li.className =
                                'px-4 py-3 hover:bg-blue-50 cursor-pointer flex items-center gap-2 text-slate-700';
                            li.innerHTML = `<span>${place.display_name}</span>`;
                            li.onclick = () => {
                                input.value = place.display_name;
                                lat.value = place.lat;
                                lon.value = place.lon;
                                lista.classList.add('hidden');
                            };
                            lista.appendChild(li);
                        });
                        lista.classList.remove('hidden');
                    } catch (e) {}
                }, 300);
            });

            document.addEventListener('click', (e) => {
                if (!input.contains(e.target)) lista.classList.add('hidden');
            });
        });
    </script>
</x-app-layout>
