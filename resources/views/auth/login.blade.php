<x-guest-layout>
    <h1 class="font-display text-4xl font-semibold tracking-wide text-ink">{{ __('Log in') }}</h1>
    <p class="mt-2 text-sm text-dust">Use your account to open the dashboard.</p>

    <!-- Session Status -->
    <x-auth-session-status class="mt-6" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}" class="mt-8 space-y-5">
        @csrf

        <!-- Email Address -->
        <div>
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Password -->
        <div>
            <x-input-label for="password" :value="__('Password')" />
            <x-text-input id="password" type="password" name="password" required autocomplete="current-password" />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <div class="flex flex-wrap items-center justify-between gap-3">
            <!-- Remember Me -->
            <label for="remember_me" class="inline-flex items-center gap-2.5">
                <input id="remember_me" type="checkbox" class="check" name="remember">
                <span class="text-sm text-dust">{{ __('Remember me') }}</span>
            </label>

            @if (Route::has('password.request'))
                <a class="link text-sm" href="{{ route('password.request') }}">
                    {{ __('Forgot your password?') }}
                </a>
            @endif
        </div>

        <x-primary-button class="w-full">
            {{ __('Log in') }}
        </x-primary-button>
    </form>

    @if (Route::has('register'))
        <p class="mt-8 text-center text-sm text-dust">
            New here?
            <a class="link" href="{{ route('register') }}">{{ __('Register') }}</a>
        </p>
    @endif
</x-guest-layout>
