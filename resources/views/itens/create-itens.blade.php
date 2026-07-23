<x-app-layout>
    <div class="py-8 sm:py-10 lg:py-12">
        <div class="mx-auto max-w-3xl px-4 sm:px-6 lg:px-8">
            <div class="rounded-2xl border border-blue-100 bg-blue-50 p-5 sm:p-7">
                <div class="flex items-start gap-4">
                    <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-white text-blue-600 shadow-sm">
                        <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 21s7-5.5 7-12a7 7 0 1 0-14 0c0 6.5 7 12 7 12Z" /><circle cx="12" cy="9" r="2.5" stroke-width="1.8" /></svg>
                    </span>
                    <div>
                        <span class="text-xs font-bold uppercase tracking-wide text-blue-700">Novo registro</span>
                        <h1 class="mt-1 text-2xl font-bold tracking-tight text-slate-900 sm:text-3xl">{{ $title }}</h1>
                        <p class="mt-2 text-sm leading-6 text-slate-600 sm:text-base">Quanto mais detalhes você informar, mais fácil será reconhecer e devolver o item.</p>
                    </div>
                </div>
            </div>

            <form method="POST" action="{{ route($type_lower . '.store') }}" enctype="multipart/form-data" class="mt-6 space-y-6 rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:mt-8 sm:p-8">
                @csrf

                <section aria-labelledby="item-details-title">
                    <div class="mb-5 flex items-center gap-3">
                        <span class="flex h-8 w-8 items-center justify-center rounded-full bg-blue-600 text-xs font-bold text-white">1</span>
                        <div>
                            <h2 id="item-details-title" class="font-bold text-slate-900">Detalhes do item</h2>
                            <p class="text-sm text-slate-500">Use informações que facilitem o reconhecimento.</p>
                        </div>
                    </div>

                    <div class="space-y-5">
                        <div>
                            <x-input-label for="nome" :value="__('Título do item')" />
                            <x-text-input id="nome" class="mt-1.5" type="text" name="nome" :value="old('nome')" required autofocus placeholder="Ex.: Carteira de couro marrom" />
                            <x-input-error :messages="$errors->get('nome')" />
                        </div>

                        <div>
                            <x-input-label for="descricao" :value="__('Descrição detalhada')" />
                            <textarea id="descricao" name="descricao" required rows="5" placeholder="Descreva cores, marcas, características, conteúdo ou qualquer detalhe importante." class="mt-1.5 block w-full rounded-xl border-slate-200 bg-white px-3.5 py-2.5 text-sm text-slate-900 shadow-sm placeholder:text-slate-400 transition-colors hover:border-slate-300 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500">{{ old('descricao') }}</textarea>
                            <x-input-error :messages="$errors->get('descricao')" />
                        </div>

                        <div>
                            <x-input-label for="fotos" :value="__('Fotos do item')" />
                            <label class="group mt-1.5 flex cursor-pointer flex-col items-center justify-center rounded-xl border-2 border-dashed border-slate-300 bg-slate-50 px-5 py-8 text-center transition-colors hover:border-blue-400 hover:bg-blue-50" id="drop-zone">
                                <span class="flex h-12 w-12 items-center justify-center rounded-xl bg-white text-slate-400 shadow-sm transition-colors group-hover:text-blue-600">
                                    <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M4 16l4.59-4.59a2 2 0 0 1 2.82 0L16 16m-2-2 1.59-1.59a2 2 0 0 1 2.82 0L20 14M6 20h12a2 2 0 0 0 2-2V6a2 2 0 0 0-2-2H6a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2Zm4-10h.01" /></svg>
                                </span>
                                <span class="mt-3 text-sm font-semibold text-slate-700"><span class="text-blue-700">Selecione as fotos</span> ou arraste aqui</span>
                                <span class="mt-1 text-xs text-slate-500">PNG, JPG ou GIF de até 2 MB por arquivo.</span>
                                <input id="fotos" name="fotos[]" type="file" accept="image/*" multiple class="sr-only">
                            </label>
                            
                            <!-- Preview das fotos selecionadas -->
                            <div id="preview-container" class="mt-4 grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 gap-3">
                                <!-- Previews serão adicionados aqui por JavaScript -->
                            </div>
                            
                            <x-input-error :messages="$errors->get('fotos')" />
                        </div>
                    </div>
                </section>

                <div class="border-t border-slate-200"></div>

                <section aria-labelledby="location-title">
                    <div class="mb-5 flex items-center gap-3">
                        <span class="flex h-8 w-8 items-center justify-center rounded-full bg-blue-600 text-xs font-bold text-white">2</span>
                        <div>
                            <h2 id="location-title" class="font-bold text-slate-900">Localização e data</h2>
                            <p class="text-sm text-slate-500">Escolha uma sugestão de endereço para registrar o ponto no mapa.</p>
                        </div>
                    </div>

                    <div class="space-y-5">
                        <div class="relative">
                            <x-input-label for="endereco" :value="__('Endereço ou local')" />
                            
                            <x-text-input id="endereco" class="mt-1.5" type="text" name="endereco" :value="old('endereco')" required placeholder="Comece a digitar e selecione o endereço sugerido..." autocomplete="off" />
                            
                            <!-- Dropdown de Sugestões (OpenStreetMap) -->
                            <ul id="suggestions-list" class="hidden absolute z-50 left-0 right-0 mt-1 bg-white border border-slate-200 rounded-xl shadow-lg max-h-60 overflow-y-auto divide-y divide-slate-100 text-sm"></ul>

                            <p class="mt-2 flex gap-1.5 text-xs leading-5 text-slate-500">
                                <svg class="mt-0.5 h-4 w-4 shrink-0 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 21s7-5.5 7-12a7 7 0 1 0-14 0c0 6.5 7 12 7 12Z" /><circle cx="12" cy="9" r="2" stroke-width="2" /></svg>
                                A localização é usada para calcular a distância dos itens.
                            </p>
                            <x-input-error :messages="$errors->get('endereco')" />
                            <x-input-error :messages="$errors->get('latitude')" />
                            <x-input-error :messages="$errors->get('longitude')" />
                            <input type="hidden" id="latitude" name="latitude" value="{{ old('latitude') }}">
                            <input type="hidden" id="longitude" name="longitude" value="{{ old('longitude') }}">
                        </div>

                        <div>
                            <x-input-label for="data" :value="__('Data do evento')" />
                            <x-text-input id="data" class="mt-1.5" type="date" name="data" :value="old('data')" required />
                            <x-input-error :messages="$errors->get('data')" />
                        </div>
                    </div>
                </section>

                <div class="border-t border-slate-200"></div>

                <section aria-labelledby="contact-title">
                    <div class="mb-5 flex items-center gap-3">
                        <span class="flex h-8 w-8 items-center justify-center rounded-full bg-blue-600 text-xs font-bold text-white">3</span>
                        <div>
                            <h2 id="contact-title" class="font-bold text-slate-900">Forma de contato</h2>
                            <p class="text-sm text-slate-500">Informe um telefone ou e-mail para que interessados possam falar com você.</p>
                        </div>
                    </div>

                    <div>
                        <x-input-label for="contato" :value="__('Telefone ou e-mail')" />
                        <x-text-input id="contato" class="mt-1.5" type="text" name="contato" :value="old('contato')" required placeholder="Ex.: (16) 99999-9999" />
                        <x-input-error :messages="$errors->get('contato')" />
                    </div>
                </section>

                <div class="flex flex-col-reverse gap-3 border-t border-slate-200 pt-6 sm:flex-row sm:justify-end">
                    <x-secondary-button type="button" onclick="window.history.back()" class="w-full sm:w-auto">Cancelar</x-secondary-button>
                    <x-primary-button class="w-full sm:w-auto">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" /></svg>
                        Publicar item
                    </x-primary-button>
                </div>
            </form>
        </div>
    </div>

    <script>
        // ============================================
        // PREVIEW DE FOTOS
        // ============================================
        const fotosInput = document.getElementById('fotos');
        const dropZone = document.getElementById('drop-zone');
        const previewContainer = document.getElementById('preview-container');
        let selectedFiles = new DataTransfer();

        function renderPreviews() {
            previewContainer.innerHTML = '';
            
            if (selectedFiles.items.length === 0) {
                previewContainer.classList.add('hidden');
                return;
            }

            previewContainer.classList.remove('hidden');

            Array.from(selectedFiles.files).forEach((file, index) => {
                const reader = new FileReader();

                reader.onload = (e) => {
                    const div = document.createElement('div');
                    div.className = 'relative group rounded-lg overflow-hidden bg-slate-100 aspect-square';

                    const img = document.createElement('img');
                    img.src = e.target.result;
                    img.className = 'w-full h-full object-cover';
                    img.alt = `Preview ${index + 1}`;

                    const removeBtn = document.createElement('button');
                    removeBtn.type = 'button';
                    removeBtn.className = 'absolute inset-0 bg-black/50 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center';
                    removeBtn.innerHTML = `
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    `;

                    removeBtn.addEventListener('click', (e) => {
                        e.preventDefault();
                        selectedFiles.items.remove(index);
                        renderPreviews();
                        fotosInput.files = selectedFiles.files;
                    });

                    div.appendChild(img);
                    div.appendChild(removeBtn);
                    previewContainer.appendChild(div);
                };

                reader.readAsDataURL(file);
            });

            fotosInput.files = selectedFiles.files;
        }

        // Clique no input
        dropZone.addEventListener('click', () => fotosInput.click());

        // Seleção de arquivo
        fotosInput.addEventListener('change', (e) => {
            selectedFiles = new DataTransfer();
            Array.from(e.target.files).forEach(file => {
                if (file.size <= 2 * 1024 * 1024 && file.type.startsWith('image/')) {
                    selectedFiles.items.add(file);
                } else {
                    alert(`${file.name} é inválido (máximo 2 MB e deve ser imagem)`);
                }
            });
            renderPreviews();
        });

        // Drag and drop
        dropZone.addEventListener('dragover', (e) => {
            e.preventDefault();
            e.stopPropagation();
            dropZone.classList.add('border-blue-400', 'bg-blue-50');
        });

        dropZone.addEventListener('dragleave', (e) => {
            e.preventDefault();
            e.stopPropagation();
            dropZone.classList.remove('border-blue-400', 'bg-blue-50');
        });

        dropZone.addEventListener('drop', (e) => {
            e.preventDefault();
            e.stopPropagation();
            dropZone.classList.remove('border-blue-400', 'bg-blue-50');

            selectedFiles = new DataTransfer();
            Array.from(e.dataTransfer.files).forEach(file => {
                if (file.size <= 2 * 1024 * 1024 && file.type.startsWith('image/')) {
                    selectedFiles.items.add(file);
                } else {
                    alert(`${file.name} é inválido (máximo 2 MB e deve ser imagem)`);
                }
            });
            renderPreviews();
        });

        // ============================================
        // OPENSTREETMAP (NOMINATIM) AUTOCOMPLETE
        // ============================================
        document.addEventListener('DOMContentLoaded', function () {
            const enderecoInput = document.getElementById('endereco');
            const suggestionsList = document.getElementById('suggestions-list');
            const latitudeInput = document.getElementById('latitude');
            const longitudeInput = document.getElementById('longitude');

            let timeoutId = null;

            enderecoInput.addEventListener('input', function () {
                const query = this.value.trim();
                clearTimeout(timeoutId);

                // Limpa os campos ocultos caso o usuário altere o texto manualmente
                latitudeInput.value = '';
                longitudeInput.value = '';

                if (query.length < 3) {
                    suggestionsList.classList.add('hidden');
                    return;
                }

                // Debounce de 300ms para evitar requisições excessivas
                timeoutId = setTimeout(() => {
                    fetchSuggestions(query);
                }, 300);
            });

            async function fetchSuggestions(query) {
                const url = `https://nominatim.openstreetmap.org/search?format=json&q=${encodeURIComponent(query)}&countrycodes=br&limit=5&addressdetails=1`;

                try {
                    const response = await fetch(url, {
                        headers: { 'Accept-Language': 'pt-BR,pt;q=0.9' }
                    });
                    const places = await response.json();
                    renderSuggestions(places);
                } catch (error) {
                    console.error('Erro ao buscar endereços:', error);
                }
            }

            function renderSuggestions(places) {
                suggestionsList.innerHTML = '';

                if (places.length === 0) {
                    suggestionsList.classList.add('hidden');
                    return;
                }

                places.forEach(place => {
                    const li = document.createElement('li');
                    li.className = 'px-4 py-3 hover:bg-blue-50 cursor-pointer flex items-center gap-2.5 text-slate-700 transition-colors';
                    
                    li.innerHTML = `
                        <svg class="h-4 w-4 shrink-0 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 21s7-5.5 7-12a7 7 0 1 0-14 0c0 6.5 7 12 7 12Z" />
                            <circle cx="12" cy="9" r="2" stroke-width="2" />
                        </svg>
                        <span class="truncate">${place.display_name}</span>
                    `;

                    li.addEventListener('click', function () {
                        enderecoInput.value = place.display_name;
                        latitudeInput.value = place.lat;
                        longitudeInput.value = place.lon;

                        suggestionsList.classList.add('hidden');
                    });

                    suggestionsList.appendChild(li);
                });

                suggestionsList.classList.remove('hidden');
            }

            // Oculta a lista caso o usuário clique fora do campo
            document.addEventListener('click', function (e) {
                if (!enderecoInput.contains(e.target) && !suggestionsList.contains(e.target)) {
                    suggestionsList.classList.add('hidden');
                }
            });
        });
    </script>
</x-app-layout>