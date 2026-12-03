<x-layouts::app :title="'Enquiry from '.$enquiry->name">
    @include('admin.partials.page-header', [
        'heading' => $enquiry->product ?: 'General enquiry',
        'subheading' => 'Received '.$enquiry->created_at->format('l, j F Y \a\t H:i'),
        'back' => route('admin.enquiries.index'),
    ])

    <div class="grid gap-6 lg:grid-cols-3">
        <div class="adm-card p-6 sm:p-8 lg:col-span-2">
            <div class="flex items-center gap-4">
                <span class="flex size-14 items-center justify-center rounded-lg bg-brand-400 text-xl font-semibold text-ink">{{ \Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr($enquiry->name, 0, 1)) }}</span>
                <div>
                    <p class="text-lg font-semibold text-ink">{{ $enquiry->name }}</p>
                    <p class="text-sm text-slate-500">{{ $enquiry->company }}</p>
                </div>
            </div>
            <div class="mt-8 rounded-lg bg-slate-50 p-6 ring-1 ring-slate-200/70">
                <p class="text-xs font-bold uppercase tracking-wider text-slate-400">Message</p>
                <p class="mt-3 whitespace-pre-line leading-relaxed text-slate-700">{{ $enquiry->message }}</p>
            </div>
            <div class="mt-6 flex flex-wrap gap-2">
                <a href="mailto:{{ $enquiry->email }}?subject={{ rawurlencode('Re: Your enquiry'.($enquiry->product ? ' - '.$enquiry->product : '')) }}" class="adm-btn-primary"><x-svg-icon name="mail" class="size-4" /> Reply by email</a>
                @if ($enquiry->phone)
                    <a href="https://wa.me/{{ preg_replace('/\D/', '', $enquiry->phone) }}" target="_blank" class="adm-btn bg-[#25D366] text-white hover:brightness-95"><x-svg-icon name="chat" class="size-4" /> WhatsApp</a>
                    <a href="tel:{{ preg_replace('/[^\d+]/', '', $enquiry->phone) }}" class="adm-btn-secondary"><x-svg-icon name="phone" class="size-4" /> Call</a>
                @endif
            </div>
        </div>

        <div class="space-y-6">
            <div class="adm-card p-6">
                <h2 class="font-semibold text-ink">Contact details</h2>
                <dl class="mt-4 space-y-4 text-sm">
                    @foreach ([['user', 'Name', $enquiry->name], ['building', 'Company', $enquiry->company], ['mail', 'Email', $enquiry->email], ['phone', 'Phone', $enquiry->phone], ['globe', 'Country', $enquiry->country], ['cube', 'Product', $enquiry->product]] as [$icon, $label, $value])
                        <div class="flex gap-3">
                            <span class="flex size-8 shrink-0 items-center justify-center rounded-lg bg-slate-100 text-slate-500"><x-svg-icon :name="$icon" class="size-4" /></span>
                            <div class="min-w-0">
                                <dt class="text-xs text-slate-400">{{ $label }}</dt>
                                <dd class="truncate font-semibold text-ink">{{ $value ?: '—' }}</dd>
                            </div>
                        </div>
                    @endforeach
                </dl>
            </div>
            <div class="adm-card flex gap-2 p-4">
                <form method="POST" action="{{ route('admin.enquiries.unread', $enquiry) }}" class="flex-1">
                    @csrf
                    <button type="submit" class="adm-btn-secondary w-full"><x-svg-icon name="envelope-open" class="size-4" /> Mark unread</button>
                </form>
                <form method="POST" action="{{ route('admin.enquiries.destroy', $enquiry) }}" data-confirm="The enquiry will move to the Trash. You can restore it from there." data-confirm-title="Delete this enquiry?">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="adm-btn-danger"><x-svg-icon name="trash" class="size-4" /> Delete</button>
                </form>
            </div>
        </div>
    </div>
</x-layouts::app>
