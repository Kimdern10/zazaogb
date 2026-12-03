<?php

use App\Models\Enquiry;
use App\Models\Product;
use App\Support\SpamGuard;
use Livewire\Attributes\Computed;
use Livewire\Component;

/**
 * Enquiry form used on every public page.
 * Usage: <livewire:pages::site.enquiry-form /> or with :selected="'Titanium'"
 */
new class extends Component {
    public string $name = '';
    public string $company = '';
    public string $email = '';
    public string $phone = '';
    public string $country = '';
    public string $product = '';
    public string $message = '';

    /** Spam trap: hidden from real visitors. */
    public string $website = '';

    /** When the form was shown (Spam Protection: bots send forms instantly). */
    public int $startedAt = 0;

    public bool $sent = false;
    public string $sentName = '';

    public function mount(?string $selected = null): void
    {
        $this->product = (string) ($selected ?: request()->query('product', ''));
        $this->startedAt = time();
    }

    protected function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:120'],
            'company' => ['required', 'string', 'max:160'],
            'email' => ['required', 'email', 'max:160'],
            'phone' => ['nullable', 'string', 'max:40'],
            'country' => ['nullable', 'string', 'max:80'],
            'product' => ['nullable', 'string', 'max:160'],
            'message' => ['required', 'string', 'min:10', 'max:5000'],
        ];
    }

    protected function messages(): array
    {
        return [
            'message.min' => 'Please tell us a little more (quantity, specification or destination).',
        ];
    }

    public function updated(string $property): void
    {
        if (array_key_exists($property, $this->rules())) {
            $this->validateOnly($property);
        }
    }

    #[Computed]
    public function products()
    {
        return Product::menu();
    }

    public function submit(): void
    {
        if (filled($this->website)) {
            $this->sent = true;

            return;
        }

        $data = $this->validate();

        [$verdict, $error] = SpamGuard::check($data + ['website' => $this->website], $this->startedAt, (string) request()->ip());

        if ($verdict === 'error') {
            $this->addError('message', $error);

            return;
        }

        if ($verdict === 'ok') {
            $enquiry = Enquiry::create($data + ['ip' => request()->ip()]);
            $enquiry->notifyAdmin();
        }

        $this->sentName = $data['name'];
        $this->reset(['name', 'company', 'email', 'phone', 'country', 'message']);
        $this->startedAt = time();
        $this->sent = true;
    }

    public function sendAnother(): void
    {
        $this->sent = false;
    }
}; ?>

<div class="border border-line bg-white p-6 sm:p-10">
    @if ($sent)
        <div class="py-10 text-center" x-data x-init="$el.scrollIntoView({ behavior: 'smooth', block: 'center' })">
            <div class="mx-auto flex size-20 items-center justify-center rounded-full bg-brand-50 text-ink">
                <svg class="size-8" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"/></svg>
            </div>
            <h3 class="mt-6 text-2xl font-semibold tracking-tight text-ink">Thank you{{ $sentName ? ', '.$sentName : '' }}.</h3>
            <p class="mx-auto mt-3 max-w-md text-slate-600">Your enquiry has been received. Our team will review it and get back to you shortly.</p>
            <button type="button" wire:click="sendAnother" class="btn-light mt-8">Send another enquiry</button>
        </div>
    @else
        <form wire:submit="submit" method="POST" action="{{ route('enquiry.store') }}" class="grid gap-5 sm:grid-cols-2" novalidate>
            @csrf
            <input type="hidden" name="started_at" value="{{ $startedAt }}">
            <div class="hidden" aria-hidden="true">
                <label>Leave this empty <input type="text" name="website" wire:model="website" tabindex="-1" autocomplete="off"></label>
            </div>

            @foreach ([
                ['name', 'Full name', 'text', true, 'name', 'Your name'],
                ['company', 'Company', 'text', true, 'organization', 'Company name'],
                ['email', 'Email', 'email', true, 'email', 'you@company.com'],
                ['phone', 'Phone / WhatsApp', 'tel', false, 'tel', '+234 ...'],
            ] as [$field, $label, $type, $required, $auto, $placeholder])
                <div>
                    <label for="enq-{{ $field }}" class="mb-1.5 block text-sm font-semibold text-ink">
                        {{ $label }}@if ($required)<span class="text-ink">*</span>@endif
                    </label>
                    <input id="enq-{{ $field }}" name="{{ $field }}" type="{{ $type }}" autocomplete="{{ $auto }}" placeholder="{{ $placeholder }}"
                           wire:model.blur="{{ $field }}"
                           @class(['form-input', 'form-input-error' => $errors->has($field)])>
                    @error($field)<p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>@enderror
                </div>
            @endforeach

            <div>
                <label for="enq-country" class="mb-1.5 block text-sm font-semibold text-ink">Country</label>
                <input id="enq-country" name="country" type="text" autocomplete="country-name" placeholder="Country" wire:model.blur="country" class="form-input">
            </div>

            <div>
                <label for="enq-product" class="mb-1.5 block text-sm font-semibold text-ink">Product required</label>
                <select id="enq-product" name="product" wire:model="product" class="form-input">
                    <option value="">Select a product</option>
                    @foreach ($this->products as $item)
                        <option value="{{ $item->name }}">{{ $item->name }}</option>
                    @endforeach
                    <option value="Other / Multiple">Other / Multiple</option>
                </select>
            </div>

            <div class="sm:col-span-2" x-data="{ count: {{ mb_strlen($this->message) }} }">
                <label for="enq-message" class="mb-1.5 block text-sm font-semibold text-ink">
                    Message<span class="text-ink">*</span>
                </label>
                <textarea id="enq-message" name="message" rows="5" wire:model.blur="message"
                          placeholder="Quantity, specification, delivery terms, destination port..."
                          x-on:input="count = $el.value.length"
                          @class(['form-input', 'form-input-error' => $errors->has('message')])></textarea>
                <div class="mt-1.5 flex justify-between gap-4 text-xs">
                    <span class="text-red-600">@error('message'){{ $message }}@enderror</span>
                    <span class="shrink-0 text-slate-400" x-text="count + ' / 5000'"></span>
                </div>
            </div>

            <div class="flex flex-col gap-4 sm:col-span-2 sm:flex-row sm:items-center sm:justify-between">
                <p class="flex items-center gap-2 text-xs text-slate-500"><svg class="size-4 text-ink" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 10-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 002.25-2.25v-6.75a2.25 2.25 0 00-2.25-2.25H6.75a2.25 2.25 0 00-2.25 2.25v6.75a2.25 2.25 0 002.25 2.25z"/></svg>Your details are kept private and only used to reply.</p>
                <button type="submit" class="btn-primary min-w-48" wire:loading.attr="disabled" wire:target="submit">
                    <span wire:loading.remove wire:target="submit" class="inline-flex items-center gap-2">Send Enquiry <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M6 12L3.269 3.126A59.768 59.768 0 0121.485 12 59.77 59.77 0 013.27 20.876L5.999 12zm0 0h7.5"/></svg></span>
                    <span wire:loading.flex wire:target="submit" class="items-center gap-2">
                        <svg class="size-4 animate-spin" viewBox="0 0 24 24" fill="none"><circle cx="12" cy="12" r="10" stroke="currentColor" stroke-width="3" class="opacity-25"/><path fill="currentColor" class="opacity-75" d="M4 12a8 8 0 018-8v3a5 5 0 00-5 5H4z"/></svg>
                        Sending...
                    </span>
                </button>
            </div>
        </form>
    @endif
</div>
