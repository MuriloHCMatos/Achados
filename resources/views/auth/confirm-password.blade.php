<x-guest-layout>
    <div class="text-center">
        <span class="mx-auto flex h-12 w-12 items-center justify-center rounded-2xl bg-blue-50 text-blue-600">
            <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M16 11V7a4 4 0 0 0-8 0v4m-1 0h10a2 2 0 0 1 2 2v7a2 2 0 0 1-2-2v-7a2 2 0 0 1 2-2Z" /></svg>
        </span>
        <h1 class="mt-4 text-2xl font-bold tracking-tight text-slate-900">Confirme sua senha</h1>
        <p class="mt-2 text-sm leading-6 text-slate-600">Esta é uma área protegida. Informe sua senha para continuar.</p>
    </div>

    <form method="POST" action="{{ route('password.confirm') }}" class="mt-6 space-y-5">
        @csrf

        <div>
            <x-input-label for="password" :value="__('Senha')" />
            <x-text-input id="password" class="mt-1.5" type="password" name="password" required autocomplete="current-password" />
            <x-input-error :messages="$errors->get('password')" />
        </div>

        <x-primary-button class="w-full">{{ __('Confirmar e continuar') }}</x-primary-button> 
    </form>
</x-guest-layout>
