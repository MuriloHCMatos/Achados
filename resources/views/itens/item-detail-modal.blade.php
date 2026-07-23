<div
    x-cloak
    x-show="showModal"
    x-on:keydown.escape.window="showModal = false"
    x-transition.opacity
    class="fixed inset-0 z-50 flex items-end justify-center p-0 sm:items-center sm:p-6"
    role="dialog"
    aria-modal="true"
    aria-label="Detalhes do item"
>
    <div class="absolute inset-0 bg-slate-950/40 backdrop-blur-[1px]" x-on:click="showModal = false"></div>

    <section x-on:click.stop x-transition:enter="ease-out duration-200" x-transition:enter-start="translate-y-4 opacity-0 sm:scale-95" x-transition:enter-end="translate-y-0 opacity-100 sm:scale-100" x-transition:leave="ease-in duration-150" x-transition:leave-start="translate-y-0 opacity-100 sm:scale-100" x-transition:leave-end="translate-y-4 opacity-0 sm:scale-95" class="relative max-h-[92vh] w-full overflow-y-auto rounded-t-2xl bg-white shadow-2xl sm:max-w-3xl sm:rounded-2xl">
        <button type="button" @click="showModal = false" class="absolute right-3 top-3 z-10 inline-flex h-10 w-10 items-center justify-center rounded-xl bg-white/90 text-slate-600 shadow-sm backdrop-blur transition-colors hover:bg-slate-100 focus:outline-none focus:ring-2 focus:ring-blue-500" aria-label="Fechar detalhes">
            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m6 6 12 12M18 6 6 18" /></svg>
        </button>

        <template x-if="item">
            <div class="grid grid-cols-1 md:grid-cols-2">
                <div class="relative flex min-h-56 items-center justify-center overflow-hidden bg-slate-100 sm:min-h-72">
                    <template x-if="item.fotos && item.fotos.length > 0">
                        <div class="h-full w-full">
                            <template x-for="(foto, index) in item.fotos" :key="index">
                                <img x-show="fotoIndex === index" x-transition.opacity :src="'{{ asset('storage') }}/' + foto" class="h-full min-h-56 w-full object-cover sm:min-h-72" alt="Foto do item">
                            </template>

                            <template x-if="item.fotos.length > 1">
                                <div class="absolute inset-x-3 top-1/2 flex -translate-y-1/2 justify-between">
                                    <button type="button" @click="fotoIndex = (fotoIndex - 1 + item.fotos.length) % item.fotos.length" class="inline-flex h-10 w-10 items-center justify-center rounded-xl bg-white/90 text-slate-800 shadow-sm backdrop-blur transition-colors hover:bg-white focus:outline-none focus:ring-2 focus:ring-blue-500" aria-label="Foto anterior">
                                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m15 18-6-6 6-6" /></svg>
                                    </button>
                                    <button type="button" @click="fotoIndex = (fotoIndex + 1) % item.fotos.length" class="inline-flex h-10 w-10 items-center justify-center rounded-xl bg-white/90 text-slate-800 shadow-sm backdrop-blur transition-colors hover:bg-white focus:outline-none focus:ring-2 focus:ring-blue-500" aria-label="Próxima foto">
                                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m9 18 6-6-6-6" /></svg>
                                    </button>
                                </div>
                            </template>
                        </div>
                    </template>

                    <template x-if="!item.fotos || item.fotos.length === 0">
                        <div class="flex flex-col items-center gap-3 text-slate-400">
                            <span class="flex h-16 w-16 items-center justify-center rounded-2xl bg-white shadow-sm">
                                <svg class="h-8 w-8" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.6" d="M4 16l4.59-4.59a2 2 0 0 1 2.82 0L16 16m-2-2 1.59-1.59a2 2 0 0 1 2.82 0L20 14M6 20h12a2 2 0 0 0 2-2V6a2 2 0 0 0-2-2H6a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2Zm4-10h.01" /></svg>
                            </span>
                            <p class="text-sm font-medium">Nenhuma foto disponível</p>
                        </div>
                    </template>
                </div>

                <div class="p-5 sm:p-6">
                    <span class="inline-flex items-center gap-1.5 rounded-full bg-blue-50 px-2.5 py-1 text-xs font-bold text-blue-700">
                        <svg class="h-3.5 w-3.5" fill="currentColor" viewBox="0 0 20 20" aria-hidden="true"><path fill-rule="evenodd" d="M5.05 4.05a7 7 0 1 1 9.9 9.9L10 18.9l-4.95-4.95a7 7 0 0 1 0-9.9ZM10 11a2 2 0 1 0 0-4 2 2 0 0 0 0 4Z" clip-rule="evenodd" /></svg>
                        <span x-text="item.distancia + ' km de você'"></span>
                    </span>
                    <h2 class="mt-3 break-words text-2xl font-bold tracking-tight text-slate-900" x-text="item.nome"></h2>

                    <div class="mt-5 space-y-3 text-sm">
                        <div class="flex items-start gap-3 rounded-xl bg-slate-50 p-3">
                            <svg class="mt-0.5 h-5 w-5 shrink-0 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 21s7-5.5 7-12a7 7 0 1 0-14 0c0 6.5 7 12 7 12Z" /><circle cx="12" cy="9" r="2" stroke-width="2" /></svg>
                            <div class="min-w-0">
                                <p class="font-semibold text-slate-500">Localização</p>
                                <p class="mt-0.5 break-words text-slate-800" x-text="item.endereco"></p>
                            </div>
                        </div>
                        <div class="flex items-center gap-3 rounded-xl bg-slate-50 p-3">
                            <svg class="h-5 w-5 shrink-0 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 0 0 2-2V7a2 2 0 0 0-2-2H5a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2Z" /></svg>
                            <div>
                                <p class="font-semibold text-slate-500">Data do evento</p>
                                <p class="mt-0.5 text-slate-800" x-text="item.data"></p>
                            </div>
                        </div>
                    </div>

                    <div class="mt-5">
                        <h3 class="text-sm font-bold text-slate-900">Descrição</h3>
                        <p class="mt-2 whitespace-pre-line text-sm leading-6 text-slate-600" x-text="item.descricao"></p>
                    </div>

                    <div class="mt-5 rounded-xl border border-emerald-100 bg-emerald-50 p-3.5">
                        <p class="text-xs font-bold uppercase tracking-wide text-emerald-700">Contato informado</p>
                        <p class="mt-1 break-all text-sm font-semibold text-slate-800" x-text="item.contato"></p>
                    </div>

                    <div class="mt-6 flex flex-col gap-2 sm:flex-row">
                        <a href="mailto:" class="inline-flex min-h-11 flex-1 items-center justify-center gap-2 rounded-xl bg-blue-600 px-4 py-2.5 text-sm font-semibold text-white transition-colors hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2">
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m3 8 7.89 5.26a2 2 0 0 0 2.22 0L21 8M5 19h14a2 2 0 0 0 2-2V7a2 2 0 0 0-2-2H5a2 2 0 0 0-2 2v10a2 2 0 0 0 2 2Z" /></svg>
                            Contatar
                        </a>
                        <button type="button" @click="showModal = false" class="inline-flex min-h-11 flex-1 items-center justify-center rounded-xl border border-slate-200 px-4 py-2.5 text-sm font-semibold text-slate-700 transition-colors hover:bg-slate-50 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2">Fechar</button>
                    </div>
                </div>
            </div>
        </template>
    </section>
</div>
