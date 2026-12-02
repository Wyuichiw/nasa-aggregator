<x-app-layout>
    <x-slot name="header">{{ __('Profile') }}</x-slot>

    <div class="page-intro mx-auto max-w-4xl">
        <p class="page-kicker mb-3">Account & security</p>
        <h1 class="page-heading">Your account, your space.</h1>
        <p class="page-deck mt-3">Manage your account details and keep your access secure.</p>
    </div>
    <div class="mx-auto max-w-4xl space-y-7">
        <section class="editorial-surface p-5 sm:p-8">
            @include('profile.partials.update-profile-information-form')
        </section>

        <section class="editorial-surface p-5 sm:p-8">
            @include('profile.partials.update-password-form')
        </section>

        <section class="editorial-surface border-alert/30 p-5 sm:p-8">
            @include('profile.partials.delete-user-form')
        </section>
    </div>
</x-app-layout>
