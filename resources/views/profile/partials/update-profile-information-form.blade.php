<section>
    <header>
        <div class="flex items-center gap-3">
            <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-blue-50 text-blue-600">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 20v-1.5A4.5 4.5 0 0 0 11.5 14h-3A4.5 4.5 0 0 0 4 18.5V20m11-10a4 4 0 1 0-8 0 4 4 0 0 0 8 0Z" /></svg>
            </span>
            <div>
                <h2 class="font-bold text-slate-900">{{ __('Informações do perfil') }}</h2>
                <p class="mt-0.5 text-sm text-slate-600">{{ __('Atualize seu nome e endereço de e-mail.') }}</p>
            </div>
        </div>
    </header>

    <form id="send-verification" method="post" action="{{ route('verification.send') }}">@csrf</form>

    <form method="post" action="{{ route('profile.update') }}" class="mt-6 space-y-5">
        @csrf
        @method('patch')

        <div>
            <x-input-label for="name" :value="__('Nome')" />
            <x-text-input id="name" name="name" type="text" class="mt-1.5" :value="old('name', $user->name)" required autofocus autocomplete="name" />
            <x-input-error :messages="$errors->get('name')" />
        </div>

        <div>
            <x-input-label for="email" :value="__('E-mail')" />
            <x-text-input id="email" name="email" type="email" class="mt-1.5" :value="old('email', $user->email)" required autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" />

            @if ($user instanceof IlluminateContractsAuthMustVerifyEmail && ! $user->hasVerifiedEmail())
                <div class="mt-3 rounded-xl border border-amber-200 bg-amber-50 p-3.5 text-sm text-amber-900">
                    <p>{{ __('Seu e-mail ainda não foi verificado.') }}</p>
                    <button form="send-verification" class="mt-2 font-semibold text-amber-800 underline decoration-amber-400 underline-offset-2 focus:outline-none focus:ring-2 focus:ring-amber-500">{{ __('Reenviar e-mail de verificação') }}</button>

                    @if (session('status') === 'verification-link-sent')
                        <p class="mt-2 font-medium text-emerald-700">{{ __('Um novo link de verificação foi enviado para seu e-mail.') }}</p>
                    @endif
                </div>
            @endif
        </div>

        <div class="flex flex-col gap-3 border-t border-slate-100 pt-5 sm:flex-row sm:items-center">
            <x-primary-button>{{ __('Salvar alterações') }}</x-primary-button>

            @if (session('status') === 'profile-updated')
                <p x-data="{ show: true }" x-show="show" x-transition x-init="setTimeout(() => show = false, 2500)" class="flex items-center gap-1.5 text-sm font-medium text-emerald-700">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m5 12 4 4L19 6" /></svg>
                    {{ __('Alterações salvas.') }}
                </p>
            @endif
        </div>
    </form>
</section>
