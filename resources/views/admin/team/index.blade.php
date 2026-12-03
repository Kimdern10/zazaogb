<x-layouts::app :title="__('Team')">
    @include('admin.partials.page-header', [
        'heading' => 'Team',
        'subheading' => 'People who can sign in to this admin panel. Each person only sees the pages their role allows.',
        'actions' => '<a href="'.route('admin.team.create').'" class="adm-btn-primary"><svg class="size-4" fill="none" viewBox="0 0 24 24" stroke-width="2.4" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/></svg> Add team member</a>',
    ])

    @include('admin.partials.status')

    @if ($credentials = session('team_credentials'))
        <div class="adm-card mb-6 border-l-4 border-brand-400 p-6" x-data="{ copied: false }">
            <p class="text-xs font-bold uppercase tracking-wider text-amber-700">Login details for {{ $credentials['name'] }}. Shown only once</p>
            <p class="mt-1 text-sm text-slate-600">{{ $credentials['note'] }}</p>
            <dl class="mt-4 grid gap-3 text-sm sm:grid-cols-3">
                <div class="rounded-lg bg-paper px-4 py-3"><dt class="text-xs text-slate-500">Username</dt><dd class="mt-0.5 font-semibold text-ink">{{ $credentials['email'] }}</dd></div>
                <div class="rounded-lg bg-paper px-4 py-3"><dt class="text-xs text-slate-500">Password</dt><dd class="mt-0.5 font-mono font-semibold text-ink">{{ $credentials['password'] }}</dd></div>
                <div class="rounded-lg bg-paper px-4 py-3"><dt class="text-xs text-slate-500">Role</dt><dd class="mt-0.5 font-semibold text-ink">{{ $credentials['role'] }}</dd></div>
            </dl>
            <button type="button" class="adm-btn-secondary adm-btn-sm mt-4"
                    x-on:click="navigator.clipboard.writeText(@js("Login: ".route('login')."\nUsername: {$credentials['email']}\nPassword: {$credentials['password']}\nRole: {$credentials['role']}")); copied = true; setTimeout(() => copied = false, 2000)">
                <x-svg-icon name="document" class="size-4" /> <span x-text="copied ? 'Copied' : 'Copy login details'"></span>
            </button>
        </div>
    @endif

    {{-- Roles: one compact card on phones --}}
    <div class="adm-card mb-5 divide-y divide-slate-100 md:hidden">
        @foreach (\App\Models\User::ROLES as $roleKey => $role)
            <div class="flex items-start gap-3 px-4 py-3">
                <span @class(['mt-0.5 shrink-0 rounded-full px-2 py-0.5 text-[11px] font-bold', 'bg-brand-400 text-ink' => $roleKey === 'admin', 'bg-ink text-white' => $roleKey === 'editor', 'bg-slate-100 text-slate-700' => $roleKey === 'support'])>{{ $role['label'] }}</span>
                <p class="text-xs leading-relaxed text-slate-500">{{ $role['description'] }}</p>
            </div>
        @endforeach
    </div>

    <div class="mb-6 hidden gap-4 md:grid md:grid-cols-3">
        @foreach (\App\Models\User::ROLES as $roleKey => $role)
            <div class="adm-card p-5">
                <div class="flex items-center gap-2">
                    <span @class(['rounded-full px-2.5 py-1 text-xs font-bold', 'bg-brand-400 text-ink' => $roleKey === 'admin', 'bg-ink text-white' => $roleKey === 'editor', 'bg-slate-100 text-slate-700' => $roleKey === 'support'])>{{ $role['label'] }}</span>
                    <span class="text-xs text-slate-400">{{ $members->filter(fn ($m) => $m->roleKey() === $roleKey)->count() }}</span>
                </div>
                <p class="mt-2.5 text-sm leading-relaxed text-slate-500">{{ $role['description'] }}</p>
            </div>
        @endforeach
    </div>

    {{-- Members on phones: one card each, buttons always visible --}}
    <div class="space-y-3 md:hidden">
        @foreach ($members as $member)
            <div class="adm-card p-4">
                <div class="flex items-center gap-3">
                    <span class="flex size-10 shrink-0 items-center justify-center rounded-full bg-ink text-[13px] font-bold text-brand-400">{{ $member->initials() }}</span>
                    <div class="min-w-0 flex-1">
                        <p class="truncate font-semibold text-ink">{{ $member->name }} @if ($member->is($me))<span class="ml-1 rounded bg-slate-100 px-1.5 py-0.5 text-[10px] font-bold uppercase text-slate-500">You</span>@endif</p>
                        <p class="truncate text-xs text-slate-400">{{ $member->email }}</p>
                    </div>
                    <span @class(['shrink-0 rounded-full px-2.5 py-1 text-[11px] font-bold', 'bg-brand-400 text-ink' => $member->roleKey() === 'admin', 'bg-ink text-white' => $member->roleKey() === 'editor', 'bg-slate-100 text-slate-700' => $member->roleKey() === 'support'])>{{ $member->roleLabel() }}</span>
                </div>
                <div class="mt-3 flex items-center gap-2 border-t border-slate-100 pt-3">
                    <span class="mr-auto text-xs text-slate-400">Added {{ $member->created_at?->format('j M Y') }}</span>
                    <a href="{{ route('admin.team.edit', $member) }}" class="adm-btn-secondary adm-btn-sm" aria-label="Edit"><x-svg-icon name="pencil" class="size-4" /> Edit</a>
                    @unless ($member->is($me))
                        <form method="POST" action="{{ route('admin.team.password', $member) }}"
                              data-confirm="A new password will be created and emailed to {{ $member->email }}. Their old password will stop working."
                              data-confirm-title="Reset {{ $member->name }}'s password?" data-confirm-button="Reset and email it">
                            @csrf
                            <button type="submit" class="adm-btn-secondary adm-btn-sm" aria-label="Reset password" title="Reset password"><x-svg-icon name="lock" class="size-4" /></button>
                        </form>
                        <form method="POST" action="{{ route('admin.team.destroy', $member) }}"
                              data-confirm="{{ $member->name }} will no longer be able to sign in to the admin panel."
                              data-confirm-title="Remove from the team?" data-confirm-button="Yes, remove">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="adm-btn-danger adm-btn-sm" aria-label="Remove"><x-svg-icon name="trash" class="size-4" /></button>
                        </form>
                    @endunless
                </div>
            </div>
        @endforeach
    </div>

    {{-- Members on tablets and computers --}}
    <div class="adm-card hidden overflow-hidden md:block">
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-slate-50/80">
                    <tr>
                        <th class="adm-th">Name</th>
                        <th class="adm-th">Role</th>
                        <th class="adm-th">Added</th>
                        <th class="adm-th text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach ($members as $member)
                        <tr class="transition hover:bg-slate-50/60">
                            <td class="adm-td">
                                <div class="flex items-center gap-3">
                                    <span class="flex size-10 shrink-0 items-center justify-center rounded-full bg-ink text-[13px] font-bold text-brand-400">{{ $member->initials() }}</span>
                                    <div class="min-w-0">
                                        <p class="truncate font-semibold text-ink">{{ $member->name }} @if ($member->is($me))<span class="ml-1 rounded bg-slate-100 px-1.5 py-0.5 text-[10px] font-bold uppercase text-slate-500">You</span>@endif</p>
                                        <p class="truncate text-xs text-slate-400">{{ $member->email }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="adm-td">
                                <span @class(['rounded-full px-2.5 py-1 text-xs font-bold', 'bg-brand-400 text-ink' => $member->roleKey() === 'admin', 'bg-ink text-white' => $member->roleKey() === 'editor', 'bg-slate-100 text-slate-700' => $member->roleKey() === 'support'])>{{ $member->roleLabel() }}</span>
                            </td>
                            <td class="adm-td text-slate-500">{{ $member->created_at?->format('j M Y') }}</td>
                            <td class="adm-td">
                                <div class="flex justify-end gap-1.5">
                                    <a href="{{ route('admin.team.edit', $member) }}" class="adm-btn-secondary adm-btn-sm"><x-svg-icon name="pencil" class="size-4" /> Edit</a>
                                    @unless ($member->is($me))
                                        <form method="POST" action="{{ route('admin.team.password', $member) }}"
                                              data-confirm="A new password will be created and emailed to {{ $member->email }}. Their old password will stop working."
                                              data-confirm-title="Reset {{ $member->name }}'s password?" data-confirm-button="Reset and email it">
                                            @csrf
                                            <button type="submit" class="adm-btn-secondary adm-btn-sm" title="Reset password"><x-svg-icon name="lock" class="size-4" /> Reset password</button>
                                        </form>
                                        <form method="POST" action="{{ route('admin.team.destroy', $member) }}"
                                              data-confirm="{{ $member->name }} will no longer be able to sign in to the admin panel."
                                              data-confirm-title="Remove from the team?" data-confirm-button="Yes, remove">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="adm-btn-danger adm-btn-sm" title="Remove"><x-svg-icon name="trash" class="size-4" /></button>
                                        </form>
                                    @endunless
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</x-layouts::app>
