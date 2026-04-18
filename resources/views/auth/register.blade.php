<x-guest-layout>
    <div class="space-y-6">
        <a href="{{ url('/') }}" class="back-link">&larr; Back to Welcome</a>

        <div>
            <span class="section-label">New Account</span>
            <h1 class="mt-4 text-3xl font-semibold text-[color:var(--app-ink-strong)]">Create your records portal account</h1>
            <p class="mt-3 text-sm leading-7 text-slate-600">
                Register to submit requests, view updates, and keep a complete history of your document transactions.
            </p>
        </div>

        <form method="POST" action="{{ route('register') }}" class="space-y-5">
            @csrf

            <div>
                <x-input-label for="name" :value="__('Full Name')" />
                <x-text-input id="name" type="text" name="name" :value="old('name')" required autofocus autocomplete="name" />
                <x-input-error :messages="$errors->get('name')" class="mt-2" />
            </div>

            <div>
                <x-input-label for="email" :value="__('Email Address')" />
                <x-text-input id="email" type="email" name="email" :value="old('email')" required autocomplete="username" />
                <x-input-error :messages="$errors->get('email')" class="mt-2" />
            </div>

            <div>
                <x-input-label for="password" :value="__('Password')" />
                <x-text-input id="password" type="password" name="password" required autocomplete="new-password" />
                <x-input-error :messages="$errors->get('password')" class="mt-2" />
            </div>

            <div>
                <x-input-label for="password_confirmation" :value="__('Confirm Password')" />
                <x-text-input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password" />
                <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
            </div>

            <button type="submit" class="btn-primary w-full">Create Account</button>
        </form>

        <p class="text-sm text-slate-600">
            Already registered?
            <a href="{{ route('login') }}" class="font-semibold text-[color:var(--app-ink)] hover:text-[color:var(--app-accent)]">Log in here</a>
        </p>
    </div>
</x-guest-layout>
