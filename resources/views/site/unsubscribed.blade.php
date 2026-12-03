<x-layouts::site title="Unsubscribed">
    <section class="bg-paper">
        <div class="mx-auto max-w-3xl px-5 py-28 text-center lg:px-8">
            <p class="kicker justify-center">Newsletter</p>
            <h1 class="mt-6 text-4xl font-semibold tracking-tight text-ink sm:text-5xl">{{ $found ? 'You have been unsubscribed' : 'This link is no longer valid' }}</h1>
            <p class="mx-auto mt-6 max-w-xl text-lg leading-relaxed text-slate-600">
                {{ $found ? 'You will not receive any more newsletter emails from us. If this was a mistake, you can sign up again at the bottom of any page.' : 'You may already be unsubscribed. If you keep receiving emails, please contact us.' }}
            </p>
            <a href="{{ route('home') }}" class="btn-primary mt-10">Back to the home page</a>
        </div>
    </section>
</x-layouts::site>
