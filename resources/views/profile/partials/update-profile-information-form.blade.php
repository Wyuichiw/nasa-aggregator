<section>
    <header>
        <h2 class="font-display text-2xl font-semibold tracking-wide text-ink">
            {{ __('Profile Information') }}
        </h2>

        <p class="mt-2 max-w-xl text-sm leading-6 text-dust">
            {{ __("Update your account's profile information and email address.") }}
        </p>
    </header>

    <form id="send-verification" method="post" action="{{ route('verification.send') }}">
        @csrf
    </form>

    <form method="post" action="{{ route('profile.update') }}" class="mt-6 max-w-xl space-y-5">
        @csrf
        @method('patch')

        <div>
            <x-input-label for="name" :value="__('Name')" />
            <x-text-input id="name" name="name" type="text" :value="old('name', $user->name)" required autofocus autocomplete="name" />
            <x-input-error class="mt-2" :messages="$errors->get('name')" />
        </div>

        <div>
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" name="email" type="email" :value="old('email', $user->email)" required autocomplete="username" />
            <x-input-error class="mt-2" :messages="$errors->get('email')" />

            @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
                <div class="mt-3 rounded-md border border-caution/40 bg-caution/10 px-3 py-2.5">
                    <p class="text-sm text-caution">
                        {{ __('Your email address is unverified.') }}

                        <button form="send-verification" class="rounded text-sm underline underline-offset-4 hover:text-ink">
                            {{ __('Click here to re-send the verification email.') }}
                        </button>
                    </p>

                    @if (session('status') === 'verification-link-sent')
                        <p class="mt-2 text-sm font-medium text-telemetry">
                            {{ __('A new verification link has been sent to your email address.') }}
                        </p>
                    @endif
                </div>
            @endif
        </div>

        <div class="flex items-center gap-4">
            <x-primary-button>{{ __('Save') }}</x-primary-button>

            @if (session('status') === 'profile-updated')
                <p
                    x-data="{ show: true }"
                    x-show="show"
                    x-transition
                    x-init="setTimeout(() => show = false, 2000)"
                    role="status"
                    class="flex items-center gap-1.5 text-sm text-telemetry"
                >
                    <x-icon name="check" class="h-4 w-4" />
                    {{ __('Saved.') }}
                </p>
            @endif
        </div>
    </form>
</section>
