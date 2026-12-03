@php
    $tagColours = [
        'created' => 'bg-emerald-50 text-emerald-700 ring-emerald-200',
        'updated' => 'bg-sky-50 text-sky-700 ring-sky-200',
        'trashed' => 'bg-amber-50 text-amber-700 ring-amber-200',
        'restored' => 'bg-emerald-50 text-emerald-700 ring-emerald-200',
        'deleted' => 'bg-red-50 text-red-700 ring-red-200',
        'signed_in' => 'bg-slate-50 text-slate-600 ring-slate-200',
        'failed_sign_in' => 'bg-red-50 text-red-700 ring-red-200',
        'settings' => 'bg-brand-50 text-ink ring-brand-200',
        'plugin' => 'bg-violet-50 text-violet-700 ring-violet-200',
    ];
    $filtered = array_filter($filters);
@endphp
<x-layouts::app :title="__('Activity log')">
    @include('admin.partials.page-header', [
        'heading' => 'Activity log',
        'subheading' => 'Who signed in, and who added, changed or deleted what on the website. Newest first.',
        'actions' => '<a href="'.route('admin.plugins.edit', 'activity-log').'" class="adm-btn-secondary">Log settings</a>',
    ])

    @include('admin.partials.status')

    @unless ($enabled)
        <div class="adm-card mb-6 flex flex-wrap items-center justify-between gap-4 p-5 text-sm text-amber-800">
            <p>The Activity Log plugin is switched off, so new activity is not being recorded.</p>
            <a href="{{ route('admin.plugins.edit', 'activity-log') }}" class="adm-btn-primary">Switch it on</a>
        </div>
    @endunless

    <form method="GET" action="{{ route('admin.activity.index') }}" class="adm-card mb-6 grid gap-3 p-4 sm:grid-cols-[1fr_auto_auto_auto]">
        <div class="relative">
            <x-svg-icon name="search" class="pointer-events-none absolute left-3 top-1/2 size-4 -translate-y-1/2 text-slate-400" />
            <input type="search" name="q" value="{{ $filters['q'] ?? '' }}" placeholder="Search the log..." class="adm-input pl-9">
        </div>
        <select name="user" class="adm-input" onchange="this.form.requestSubmit()">
            <option value="">Everyone</option>
            @foreach ($members as $member)
                <option value="{{ $member->id }}" @selected((string) ($filters['user'] ?? '') === (string) $member->id)>{{ $member->name }}</option>
            @endforeach
        </select>
        <select name="action" class="adm-input" onchange="this.form.requestSubmit()">
            <option value="">All activity</option>
            @foreach (\App\Models\ActivityLog::ACTIONS as $actionKey => $actionLabel)
                <option value="{{ $actionKey }}" @selected(($filters['action'] ?? '') === $actionKey)>{{ $actionLabel }}</option>
            @endforeach
        </select>
        <div class="flex gap-2">
            <button type="submit" class="adm-btn-primary">Filter</button>
            @if ($filtered)
                <a href="{{ route('admin.activity.index') }}" class="adm-btn-secondary">Clear</a>
            @endif
        </div>
    </form>

    <div class="adm-card overflow-hidden">
        <ul class="divide-y divide-slate-100">
            @forelse ($logs as $log)
                <li class="flex items-start gap-4 px-5 py-4 sm:px-6">
                    <span class="flex size-10 shrink-0 items-center justify-center rounded-full bg-slate-100 text-xs font-semibold text-slate-600">
                        {{ $log->user_name ? \Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr($log->user_name, 0, 2)) : '?' }}
                    </span>
                    <span class="min-w-0 flex-1">
                        <span class="flex flex-wrap items-center gap-x-2 gap-y-1">
                            <span class="text-sm font-semibold text-ink">{{ $log->user_name ?: 'Someone (not signed in)' }}</span>
                            <span class="rounded-full px-2 py-0.5 text-[11px] font-semibold ring-1 {{ $tagColours[$log->action] ?? 'bg-slate-50 text-slate-600 ring-slate-200' }}">{{ $log->actionLabel() }}</span>
                        </span>
                        <span class="mt-1 block break-words text-sm text-slate-600">{{ $log->description }}</span>
                        <span class="mt-1 block text-xs text-slate-400 sm:hidden">{{ $log->created_at?->format('d M Y, H:i') }}</span>
                    </span>
                    <span class="hidden shrink-0 text-right sm:block">
                        <span class="block text-xs font-medium text-slate-500" title="{{ $log->created_at?->format('d M Y, H:i:s') }}">{{ $log->created_at?->diffForHumans() }}</span>
                        <span class="mt-1 block text-[11px] text-slate-400">{{ $log->created_at?->format('d M Y, H:i') }}@if ($log->ip) · {{ $log->ip }}@endif</span>
                    </span>
                </li>
            @empty
                <li class="px-6 py-20 text-center">
                    <span class="mx-auto flex size-14 items-center justify-center rounded-lg bg-slate-100 text-slate-400"><x-svg-icon name="clock" class="size-7" /></span>
                    <p class="mt-4 font-bold text-ink">{{ $filtered ? 'Nothing matches these filters' : 'No activity yet' }}</p>
                    <p class="mt-1 text-sm text-slate-500">{{ $filtered ? 'Try another name or type of activity.' : 'Sign-ins and changes your team makes will appear here.' }}</p>
                </li>
            @endforelse
        </ul>
    </div>

    @include('admin.partials.pagination', ['paginator' => $logs, 'label' => 'activities'])
</x-layouts::app>
