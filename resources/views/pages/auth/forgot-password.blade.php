<x-layouts::auth :title="__('Forgot password')">
    <div class="flex flex-col gap-7">
        <span class="flex size-12 items-center justify-center rounded-xl bg-brand-400 text-ink"><x-svg-icon name="lock" class="size-6" /></span>

        <x-auth-header :title="__('Forgot your password?')" :description="__('No problem. Enter the email you use for the admin and we will send you a link to choose a new password.')" />

        @if (session('status'))
            <div class="flex items-start gap-3 rounded-lg bg-brand-50 px-4 py-3.5 text-sm text-ink ring-1 ring-brand-200" role="status">
                <x-svg-icon name="check-circle" class="mt-0.5 size-5 shrink-0" />
                <span><strong class="block">Check your inbox</strong>{{ session('status') }} The link works for 60 minutes. Also look in your spam folder.</span>
            </div>
        @endif

        <form method="POST" action="{{ route('password.email') }}" class="flex flex-col gap-5" x-data="{ loading: false }" x-on:submit="loading = true">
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

            <button type="submit" class="adm-btn-primary w-full py-3 text-base" data-test="email-password-reset-link-button" :disabled="loading">
                <span x-show="! loading" class="inline-flex items-center gap-2"><x-svg-icon name="mail" class="size-5" /> {{ __('Send reset link') }}</span>
                <span x-show="loading" x-cloak class="inline-flex items-center gap-2">
                    <svg class="size-4 animate-spin" viewBox="0 0 24 24" fill="none"><circle cx="12" cy="12" r="10" stroke="currentColor" stroke-width="3" class="opacity-25"/><path fill="currentColor" class="opacity-75" d="M4 12a8 8 0 018-8v3a5 5 0 00-5 5H4z"/></svg>
                    {{ __('Sending...') }}
                </span>
            </button>
        </form>

        <a href="{{ route('login') }}" class="inline-flex items-center gap-2 border-t border-line pt-5 text-sm font-semibold text-ink hover:underline decoration-brand-400 decoration-2 underline-offset-4">
            <x-svg-icon name="arrow-left" class="size-4" /> {{ __('Back to sign in') }}
        </a>
    </div>
</x-layouts::auth>
