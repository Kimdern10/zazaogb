<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" style="{{ \App\Support\Theme::cssVariables() }}">
    <head>
        @include('partials.head')
        @livewireStyles
    </head>
    <body class="min-h-screen bg-white font-body text-slate-600 antialiased">
        <div class="grid min-h-svh lg:grid-cols-[minmax(0,1fr)_minmax(0,1.1fr)]">
            {{-- Brand panel with photo --}}
            <div class="relative isolate hidden flex-col overflow-hidden bg-[#2a2d33] p-12 text-white lg:flex">
                <x-site-photo name="login" fallback="hero" label="" class="absolute inset-0 -z-20 size-full" />
                <div class="absolute inset-0 -z-10 bg-linear-to-t from-[#0a0c10]/85 via-[#0a0c10]/45 to-[#0a0c10]/30" aria-hidden="true"></div>

                <a href="{{ route('home') }}" class="inline-flex self-start bg-white px-4 py-3">
                    <img src="{{ asset('images/zazaogb-logo-header-light.svg') }}" alt="ZazaOGB Metals and Minerals" class="h-9 w-auto">
                </a>

                <div class="mt-auto max-w-md">
                    <h2 class="text-4xl font-semibold leading-tight tracking-tight">Manage your website in one place.</h2>
                    <p class="mt-4 text-lg leading-relaxed text-white/85">Products, enquiries, company details and plugins, all from your admin dashboard.</p>
                    <p class="mt-10 text-xs text-white/70">&copy; {{ date('Y') }} ZazaOGB Metals and Minerals · Admin access only</p>
                </div>
            </div>

            {{-- Form panel --}}
            <div class="flex flex-col">
                <div class="flex items-center justify-between p-6 sm:p-8">
                    <a href="{{ route('home') }}" class="lg:hidden">
                        <img src="{{ asset('images/zazaogb-logo-header-light.svg') }}" alt="ZazaOGB" class="h-8 w-auto">
                    </a>
                    <a href="{{ route('home') }}" class="ml-auto inline-flex items-center gap-2 text-sm font-semibold text-slate-600 transition hover:text-ink">
                        <x-svg-icon name="arrow-left" class="size-4" /> Back to website
                    </a>
                </div>
                <div class="flex flex-1 items-center justify-center px-6 pb-16 sm:px-8">
                    <div class="w-full max-w-sm">
                        {{ $slot }}
                    </div>
                </div>
            </div>
        </div>

        @persist('toast')
            <flux:toast.group>
                <flux:toast />
            </flux:toast.group>
        @endpersist

        @livewireScripts
        @fluxScripts
    </body>
</html>
