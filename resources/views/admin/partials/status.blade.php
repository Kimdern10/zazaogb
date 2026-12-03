@if (session('status'))
    <div class="mb-6 flex items-center gap-3 rounded-lg bg-brand-50 px-5 py-4 text-sm font-semibold text-ink ring-1 ring-brand-100"
         role="status" data-flash="{{ session('status') }}" x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 6000)" x-transition.opacity.duration.500ms>
        <span class="flex size-8 shrink-0 items-center justify-center rounded-full bg-brand-400 text-ink"><x-svg-icon name="check" class="size-4" stroke="2.5" /></span>
        <span class="flex-1">{{ session('status') }}</span>
        <button type="button" x-on:click="show = false" class="text-ink/60 hover:underline decoration-brand-400 decoration-2 underline-offset-4" aria-label="Dismiss"><x-svg-icon name="x" class="size-4" /></button>
    </div>
@endif
@if (session('error'))
    <div class="mb-6 flex items-start gap-3 rounded-lg bg-red-50 px-5 py-4 text-sm font-medium text-red-700 ring-1 ring-red-200" role="alert" data-flash-error="{{ session('error') }}">
        <x-svg-icon name="x" class="mt-0.5 size-4 shrink-0" />
        <span class="flex-1">{{ session('error') }}</span>
    </div>
@endif
@if ($errors->any())
    <div class="mb-6 rounded-lg bg-red-50 px-5 py-4 text-sm text-red-700 ring-1 ring-red-200" role="alert">
        <p class="font-bold">Please fix the following:</p>
        <ul class="mt-1.5 list-inside list-disc space-y-0.5">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif
