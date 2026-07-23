<x-guest-layout>
    <div class="text-center">
        <span class="mx-auto flex h-12 w-12 items-center justify-center rounded-2xl bg-blue-50 text-blue-600">
            <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M16 11V7a4 4 0 0 0-8 0v4m-1 0h10a2 2 0 0 1 2 2v7a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2v-7a2 2 0 0 1 2-2Z" /></svg>
        </span>
        <h1 class="mt-4 text-2xl font-bold tracking-tight text-slate-900">Recuperar senha</h1>
        <p class="mt-2 text-sm leading-6 text-slate-600">Informe seu e-mail e enviaremos um link para você criar uma nova senha.</p>
    </div>

    <x-auth-session-status class="mt-6" :status="session('status')" />

    <form method="POST" action="{{ route('password.email') }}" class="mt-6 space-y-5">
        @csrf

        <div>
            <x-input-label for="email" :value="__('E-mail')" />
            <x-text-input id="email" class="mt-1.5" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" placeholder="seu@email.com" />
            <x-input-error :messages="$errors->get('email')" />
        </div>

        <x-primary-button class="w-full">{{ __('Enviar link de recuperação') }}</x-primary-button>
    </form>

    <p class="mt-6 text-center text-sm text-slate-600">
        Lembrou sua senha?
        <a href="{{ route('login') }}" class="font-semibold text-blue-700 hover:text-blue-800">Voltar para entrar</a>
    </p>
</x-guest-layout>
