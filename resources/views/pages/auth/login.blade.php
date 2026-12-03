<x-layouts::auth :title="__('Admin login')">
    <div class="flex flex-col gap-7">
        <x-auth-header :title="__('Welcome back')" :description="__('Sign in to manage the ZazaOGB website.')" />

        <x-auth-session-status class="rounded-md bg-brand-50 px-4 py-3 text-sm font-medium text-ink" :status="session('status')" />

        <x-passkey-verify />

        <form method="POST" action="{{ route('login.store') }}" class="flex flex-col gap-5" x-data="{ show: false, loading: false }" x-on:submit="loading = true">
            @csrf

            <div>
                <label for="email" class="adm-label">{{ __('Email address') }}</label>
                <div class="relative">
                    <x-svg-icon name="mail" class="pointer-events-none absolute left-3.5 top-1/2 size-5 -translate-y-1/2 text-slate-400" />
                    <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus autocomplete="email"
                           placeholder="you@zazaogb.com"
                           @class(['adm-input py-3 pl-11', 'border-red-400' => $errors->has('email')])>
                </div>
                @error('email')<p class="adm-error">{{ $message }}</p>@enderror
            </div>

            <div>
                <div class="mb-1.5 flex items-center justify-between">
                    <label for="password" class="text-sm font-semibold text-slate-700">{{ __('Password') }}</label>
                    @if (Route::has('password.request'))
                        <a href="{{ route('password.request') }}" class="text-sm font-semibold text-ink hover:underline decoration-brand-400 decoration-2 underline-offset-4">{{ __('Forgot password?') }}</a>
                    @endif
                </div>
                <div class="relative">
                    <x-svg-icon name="lock" class="pointer-events-none absolute left-3.5 top-1/2 size-5 -translate-y-1/2 text-slate-400" />
                    <input id="password" name="password" :type="show ? 'text' : 'password'" type="password" required autocomplete="current-password"
                           placeholder="••••••••"
                           @class(['adm-input py-3 pl-11 pr-12', 'border-red-400' => $errors->has('password')])>
                    <button type="button" x-on:click="show = ! show" class="absolute right-2 top-1/2 flex size-9 -translate-y-1/2 items-center justify-center rounded-md text-slate-400 hover:bg-slate-100 hover:text-slate-600"
                            :aria-label="show ? 'Hide password' : 'Show password'">
                        <x-svg-icon name="eye" class="size-5" />
                    </button>
                </div>
                @error('password')<p class="adm-error">{{ $message }}</p>@enderror
            </div>

            <label class="flex cursor-pointer items-center gap-3 text-sm font-medium text-slate-600">
                <input type="checkbox" name="remember" value="1" @checked(old('remember')) class="size-4 rounded border-slate-300 text-brand-400 accent-[var(--color-brand-600)]">
                {{ __('Keep me signed in') }}
            </label>

            <button type="submit" class="adm-btn-primary w-full py-3 text-base" data-test="login-button" :disabled="loading">
                <span x-show="! loading">{{ __('Sign in') }}</span>
                <span x-show="loading" x-cloak class="inline-flex items-center gap-2">
                    <svg class="size-4 animate-spin" viewBox="0 0 24 24" fill="none"><circle cx="12" cy="12" r="10" stroke="currentColor" stroke-width="3" class="opacity-25"/><path fill="currentColor" class="opacity-75" d="M4 12a8 8 0 018-8v3a5 5 0 00-5 5H4z"/></svg>
                    {{ __('Signing in...') }}
                </span>
            </button>
        </form>

        <p class="flex items-center gap-2 border-t border-line pt-5 text-xs text-slate-500">
            <x-svg-icon name="shield" class="size-4 text-ink" />
            {{ __('This area is for ZazaOGB administrators only.') }}
        </p>
    </div>
</x-layouts::auth>
