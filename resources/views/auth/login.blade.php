<x-guest-layout>
    <div class="max-w-md mx-auto">
        <!-- Header -->
        <div class="text-center mb-8">
            <h1 class="text-3xl font-bold text-slate-900 mb-2">Bem-vindo de volta</h1>
            <p class="text-slate-600">Faça login para acessar sua conta</p>
        </div>

        <!-- Session Status -->
        <x-auth-session-status class="mb-4" :status="session('status')" />

        <!-- Form -->
        <form method="POST" action="{{ route('login') }}" class="space-y-5">
            @csrf

            <!-- Email Address -->
            <div>
                <x-input-label for="email" :value="__('Email')" />
                <x-text-input id="email" class="block mt-1.5 w-full" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" placeholder="seu@email.com" />
                <x-input-error :messages="$errors->get('email')" class="mt-2" />
            </div>

            <!-- Password -->
            <div>
                <x-input-label for="password" :value="__('Senha')" />
                <x-text-input id="password" class="block mt-1.5 w-full"
                                type="password"
                                name="password"
                                required autocomplete="current-password"
                                placeholder="••••••••" />
                <x-input-error :messages="$errors->get('password')" class="mt-2" />
            </div>

            <!-- Remember Me -->
            <div class="flex items-center">
                <input id="remember_me" type="checkbox" class="rounded-lg border-slate-300 text-blue-600 shadow-sm focus:ring-2 focus:ring-blue-500" name="remember">
                <label for="remember_me" class="ms-2 text-sm text-slate-700">
                    {{ __('Lembre-se de mim') }}
                </label>
            </div>

            <!-- Actions -->
            <div class="flex flex-col gap-3 mt-6">
                <x-primary-button class="w-full justify-center">
                    {{ __('Entrar') }}
                </x-primary-button>

                @if (Route::has('password.request'))
                    <a class="inline-flex items-center justify-center text-sm font-medium text-blue-600 hover:text-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 rounded-lg px-3 py-2 transition-colors" href="{{ route('password.request') }}">
                        {{ __('Esqueceu sua senha?') }}
                    </a>
                @endif
            </div>
        </form>

        <!-- Register Link -->
        <div class="mt-8 text-center">
            <p class="text-slate-600">
                Não tem conta? 
                <a href="{{ route('register') }}" class="font-semibold text-blue-600 hover:text-blue-700 transition-colors">
                    Criar uma
                </a>
            </p>
        </div>
    </div>
</x-guest-layout>
