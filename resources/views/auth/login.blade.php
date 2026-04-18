<x-guest-layout>
    <div class="space-y-6">
        <a href="{{ url('/') }}" class="back-link">&larr; Back to Welcome</a>

        <div>
            <span class="section-label">Secure Access</span>
            <h1 class="mt-4 text-3xl font-semibold text-[color:var(--app-ink-strong)]">Log in to manage your document requests</h1>
            <p class="mt-3 text-sm leading-7 text-slate-600">
                Access your request history, submit new requests, and monitor processing updates from the records office.
            </p>
        </div>

        <x-auth-session-status class="mb-4" :status="session('status')" />

        <form method="POST" action="{{ route('login') }}" class="space-y-5">
            @csrf

            <div>
                <x-input-label for="email" :value="__('Email Address')" />
                <x-text-input id="email" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" />
                <x-input-error :messages="$errors->get('email')" class="mt-2" />
            </div>

            <div>
                <x-input-label for="password" :value="__('Password')" />
                <x-text-input id="password" type="password" name="password" required autocomplete="current-password" />
                <x-input-error :messages="$errors->get('password')" class="mt-2" />
            </div>

            <div class="flex items-center justify-between gap-4">
                <label for="remember_me" class="inline-flex items-center gap-3 text-sm text-slate-600">
                    <input id="remember_me" type="checkbox" class="form-checkbox" name="remember">
                    <span>Remember me</span>
                </label>

                @if (Route::has('password.request'))
                    <a class="text-sm font-medium text-[color:var(--app-ink)] hover:text-[color:var(--app-accent)]" href="{{ route('password.request') }}">
                        Forgot password?
                    </a>
                @endif
            </div>

            <button type="submit" class="btn-primary w-full">Log In</button>
        </form>

        <p class="text-sm text-slate-600">
            Need an account?
            <a href="{{ route('register') }}" class="font-semibold text-[color:var(--app-ink)] hover:text-[color:var(--app-accent)]">Create one here</a>
        </p>
    </div>
</x-guest-layout>
