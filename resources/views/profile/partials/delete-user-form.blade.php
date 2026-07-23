<section class="space-y-5">
    <header>
        <div class="flex items-center gap-3">
            <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-red-50 text-red-600">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v4m0 4h.01M10.29 3.86l-7.47 12.5A2 2 0 0 0 4.53 19.5h14.94a2 2 0 0 0 1.71-3.14l-7.47-12.5a2 2 0 0 0-3.42 0Z" /></svg>
            </span>
            <div>
                <h2 class="font-bold text-slate-900">{{ __('Excluir conta') }}</h2>
                <p class="mt-0.5 text-sm text-slate-600">{{ __('Esta ação apaga permanentemente seus dados e registros.') }}</p>
            </div>
        </div>
    </header>

    <x-danger-button x-data="" x-on:click.prevent="$dispatch('open-modal', 'confirm-user-deletion')">
        {{ __('Excluir minha conta') }}
    </x-danger-button>

    <x-modal name="confirm-user-deletion" :show="$errors->userDeletion->isNotEmpty()" focusable>
        <form method="post" action="{{ route('profile.destroy') }}" class="p-5 sm:p-6">
            @csrf
            @method('delete')

            <div class="flex gap-3">
                <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-red-50 text-red-600">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v4m0 4h.01M10.29 3.86l-7.47 12.5A2 2 0 0 0 4.53 19.5h14.94a2 2 0 0 0 1.71-3.14l-7.47-12.5a2 2 0 0 0-3.42 0Z" /></svg>
                </span>
                <div>
                    <h2 class="text-lg font-bold text-slate-900">{{ __('Excluir permanentemente sua conta?') }}</h2>
                    <p class="mt-2 text-sm leading-6 text-slate-600">{{ __('Esta ação não pode ser desfeita. Informe sua senha para confirmar a exclusão.') }}</p>
                </div>
            </div>

            <div class="mt-6">
                <x-input-label for="password" :value="__('Sua senha')" />
                <x-text-input id="password" name="password" type="password" class="mt-1.5" placeholder="{{ __('Senha') }}" />
                <x-input-error :messages="$errors->userDeletion->get('password')" />
            </div>

            <div class="mt-6 flex flex-col-reverse gap-2 sm:flex-row sm:justify-end">
                <x-secondary-button type="button" x-on:click="$dispatch('close')">{{ __('Cancelar') }}</x-secondary-button>
                <x-danger-button>{{ __('Excluir conta') }}</x-danger-button>
            </div>
        </form>
    </x-modal>
</section>
