@props([
    'title',
    'description',
])

<div class="flex w-full flex-col">
    <h1 class="text-3xl font-semibold tracking-tight text-ink">{{ $title }}</h1>
    <p class="mt-2 text-slate-500">{{ $description }}</p>
</div>
