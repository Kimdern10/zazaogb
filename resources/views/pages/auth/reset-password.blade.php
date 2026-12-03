<x-layouts::auth :title="__('Reset password')">
    <div class="flex flex-col gap-7">
        <span class="flex size-12 items-center justify-center rounded-xl bg-brand-400 text-ink"><x-svg-icon name="lock" class="size-6" /></span>

        <x-auth-header :title="__('Choose a new password')" :description="__('Use at least 8 characters. A mix of letters, numbers and symbols is safest.')" />

        <x-auth-session-status class="rounded-md bg-brand-50 px-4 py-3 text-sm font-medium text-ink" :status="session('status')" />

        <form method="POST" action="{{ route('password.update') }}" class="flex flex-col gap-5"
              x-data="{ show: false, loading: false, pw: '', pw2: '',
                        get score() { let s = 0; if (this.pw.length >= 8) s++; if (this.pw.length >= 12) s++; if (/[A-Z]/.test(this.pw) && /[a-z]/.test(this.pw)) s++; if (/\d/.test(this.pw)) s++; if (/[^A-Za-z0-9]/.test(this.pw)) s++; return Math.min(4, s) } }"
              x-on:submit="loading = true">
            @csrf
            <input type="hidden" name="token" value="{{ request()->route('token') }}">

            <div>
                <label for="email" class="adm-label">{{ __('Email address') }}</label>
                <div class="relative">
                    <x-svg-icon name="mail" class="pointer-events-none absolute left-3.5 top-1/2 size-5 -translate-y-1/2 text-slate-400" />
                    <input id="email" name="email" type="email" value="{{ old('email', request('email')) }}" required autocomplete="email"
                           @class(['adm-input py-3 pl-11', 'border-red-400' => $errors->has('email')])>
                </div>
                @error('email')<p class="adm-error">{{ $message }}</p>@enderror
            </div>

            <div>
                <label for="password" class="adm-label">{{ __('New password') }}</label>
                <div class="relative">
                    <x-svg-icon name="lock" class="pointer-events-none absolute left-3.5 top-1/2 size-5 -translate-y-1/2 text-slate-400" />
                    <input id="password" name="password" x-model="pw" :type="show ? 'text' : 'password'" type="password" required autofocus autocomplete="new-password"
                           passwordrules="{{ \Illuminate\Validation\Rules\Password::defaults()->toPasswordRulesString() }}"
                           @class(['adm-input py-3 pl-11 pr-12', 'border-red-400' => $errors->has('password')])>
                    <button type="button" x-on:click="show = ! show" class="absolute right-2 top-1/2 flex size-9 -translate-y-1/2 items-center justify-center rounded-md text-slate-400 hover:bg-slate-100 hover:text-slate-600"
                            :aria-label="show ? 'Hide password' : 'Show password'"><x-svg-icon name="eye" class="size-5" /></button>
                </div>
                {{-- Strength meter --}}
                <div class="mt-2 flex items-center gap-2" x-show="pw.length" x-cloak>
                    <div class="grid flex-1 grid-cols-4 gap-1">
                        <template x-for="n in 4"><span class="h-1.5 rounded-full transition" :class="score >= n ? (score <= 1 ? 'bg-red-500' : score === 2 ? 'bg-amber-500' : 'bg-emerald-500') : 'bg-slate-200'"></span></template>
                    </div>
                    <span class="w-14 text-right text-xs font-semibold" :class="score <= 1 ? 'text-red-600' : score === 2 ? 'text-amber-600' : 'text-emerald-600'" x-text="['Too weak', 'Weak', 'Okay', 'Good', 'Strong'][score]"></span>
                </div>
                @error('password')<p class="adm-error">{{ $message }}</p>@enderror
            </div>

            <div>
                <label for="password_confirmation" class="adm-label">{{ __('Confirm new password') }}</label>
                <div class="relative">
                    <x-svg-icon name="lock" class="pointer-events-none absolute left-3.5 top-1/2 size-5 -translate-y-1/2 text-slate-400" />
                    <input id="password_confirmation" name="password_confirmation" x-model="pw2" :type="show ? 'text' : 'password'" type="password" required autocomplete="new-password" class="adm-input py-3 pl-11">
                </div>
                <p class="mt-1.5 text-xs font-semibold text-red-600" x-show="pw2.length && pw2 !== pw" x-cloak>The passwords don't match yet.</p>
            </div>

            <button type="submit" class="adm-btn-primary w-full py-3 text-base" data-test="reset-password-button" :disabled="loading">
                <span x-show="! loading">{{ __('Save new password') }}</span>
                <span x-show="loading" x-cloak class="inline-flex items-center gap-2">
                    <svg class="size-4 animate-spin" viewBox="0 0 24 24" fill="none"><circle cx="12" cy="12" r="10" stroke="currentColor" stroke-width="3" class="opacity-25"/><path fill="currentColor" class="opacity-75" d="M4 12a8 8 0 018-8v3a5 5 0 00-5 5H4z"/></svg>
                    {{ __('Saving...') }}
                </span>
            </button>
        </form>

        <a href="{{ route('login') }}" class="inline-flex items-center gap-2 border-t border-line pt-5 text-sm font-semibold text-ink hover:underline decoration-brand-400 decoration-2 underline-offset-4">
            <x-svg-icon name="arrow-left" class="size-4" /> {{ __('Back to sign in') }}
        </a>
    </div>
</x-layouts::auth>
