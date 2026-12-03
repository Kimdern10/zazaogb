@php $editing = $member->exists; @endphp
<x-layouts::app :title="$editing ? 'Edit team member' : 'Add team member'">
    @include('admin.partials.page-header', [
        'heading' => $editing ? 'Edit '.$member->name : 'Add a team member',
        'subheading' => $editing ? 'Change their name, email or role.' : 'They will get an email with their username, password and role.',
        'back' => route('admin.team.index'),
    ])

    @include('admin.partials.status')

    <form method="POST" action="{{ $editing ? route('admin.team.update', $member) : route('admin.team.store') }}" class="grid gap-6 lg:grid-cols-3"
          x-data="{ role: @js(old('role', $member->roleKey())), auto: @js(! old('password')), show: false }">
        @csrf
        @if ($editing) @method('PUT') @endif

        <div class="space-y-6 lg:col-span-2">
            <div class="adm-card space-y-5 p-6">
                <h2 class="font-semibold text-ink">Their details</h2>
                <div class="grid gap-5 sm:grid-cols-2">
                    <div>
                        <label for="name" class="adm-label">Full name <span class="text-red-500">*</span></label>
                        <div class="relative">
                            <x-svg-icon name="user" class="pointer-events-none absolute left-3.5 top-1/2 size-4 -translate-y-1/2 text-slate-400" />
                            <input id="name" name="name" value="{{ old('name', $member->name) }}" required maxlength="120" class="adm-input pl-10" placeholder="e.g. Ada Okafor">
                        </div>
                        @error('name')<p class="adm-error">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label for="email" class="adm-label">Email (this is their username) <span class="text-red-500">*</span></label>
                        <div class="relative">
                            <x-svg-icon name="mail" class="pointer-events-none absolute left-3.5 top-1/2 size-4 -translate-y-1/2 text-slate-400" />
                            <input id="email" name="email" type="email" value="{{ old('email', $member->email) }}" required maxlength="190" class="adm-input pl-10" placeholder="name@zazaogb.com">
                        </div>
                        @error('email')<p class="adm-error">{{ $message }}</p>@enderror
                    </div>
                </div>

                @unless ($editing)
                    <div class="border-t border-slate-100 pt-5">
                        <p class="adm-label">Password</p>
                        <div class="flex flex-col gap-2 sm:flex-row">
                            <label class="flex flex-1 cursor-pointer items-center gap-3 rounded-lg p-3.5 ring-1 transition" :class="auto ? 'bg-brand-50 ring-brand-400' : 'ring-slate-200 hover:ring-slate-300'">
                                <input type="radio" x-model="auto" :value="true" class="accent-[var(--color-brand-600)]" x-on:change="auto = true">
                                <span><span class="block text-sm font-semibold text-ink">Create one for me</span><span class="text-xs text-slate-500">A strong password is made and emailed</span></span>
                            </label>
                            <label class="flex flex-1 cursor-pointer items-center gap-3 rounded-lg p-3.5 ring-1 transition" :class="! auto ? 'bg-brand-50 ring-brand-400' : 'ring-slate-200 hover:ring-slate-300'">
                                <input type="radio" x-model="auto" :value="false" class="accent-[var(--color-brand-600)]" x-on:change="auto = false">
                                <span><span class="block text-sm font-semibold text-ink">I'll type it</span><span class="text-xs text-slate-500">At least 8 characters</span></span>
                            </label>
                        </div>
                        <div x-show="! auto" x-cloak class="relative mt-3">
                            <x-svg-icon name="lock" class="pointer-events-none absolute left-3.5 top-1/2 size-4 -translate-y-1/2 text-slate-400" />
                            <input name="password" :type="show ? 'text' : 'password'" :disabled="auto" minlength="8" maxlength="100" value="{{ old('password') }}" class="adm-input pl-10 pr-12" placeholder="Type a password" autocomplete="new-password">
                            <button type="button" x-on:click="show = ! show" class="absolute right-2 top-1/2 flex size-8 -translate-y-1/2 items-center justify-center rounded-md text-slate-400 hover:bg-slate-100 hover:text-slate-600" aria-label="Show password"><x-svg-icon name="eye" class="size-4" /></button>
                        </div>
                        @error('password')<p class="adm-error">{{ $message }}</p>@enderror
                    </div>
                @endunless
            </div>

            <div class="adm-card space-y-3 p-6">
                <h2 class="font-semibold text-ink">Role</h2>
                <p class="text-sm text-slate-500">Choose what they can do in the admin panel.</p>
                <div class="grid gap-3 md:grid-cols-3">
                    @foreach (\App\Models\User::ROLES as $roleKey => $role)
                        <label class="flex cursor-pointer flex-col rounded-lg p-4 ring-1 transition" :class="role === @js($roleKey) ? 'bg-brand-50 ring-2 ring-brand-400' : 'ring-slate-200 hover:ring-slate-300'">
                            <span class="flex items-center justify-between gap-2">
                                <span class="text-sm font-semibold text-ink">{{ $role['label'] }}</span>
                                <input type="radio" name="role" value="{{ $roleKey }}" x-model="role" class="accent-[var(--color-brand-600)]">
                            </span>
                            <span class="mt-1.5 text-xs leading-relaxed text-slate-500">{{ $role['description'] }}</span>
                        </label>
                    @endforeach
                </div>
                @error('role')<p class="adm-error">{{ $message }}</p>@enderror
            </div>
        </div>

        <div class="space-y-6">
            <div class="adm-card space-y-4 p-6">
                <h2 class="font-semibold text-ink">{{ $editing ? 'Save changes' : 'Send invitation' }}</h2>
                @unless ($editing)
                    <label class="flex cursor-pointer items-start gap-3 rounded-md bg-slate-50 p-4 ring-1 ring-slate-200/70">
                        <input type="hidden" name="send_email" value="0">
                        <input type="checkbox" name="send_email" value="1" checked class="mt-0.5 size-4 accent-[var(--color-brand-600)]">
                        <span><span class="block text-sm font-bold text-ink">Email their login details</span><span class="text-xs text-slate-500">Username, password, role and the login link go to their email.</span></span>
                    </label>
                @endunless
                <button type="submit" class="adm-btn-primary w-full">
                    <x-svg-icon name="{{ $editing ? 'check' : 'mail' }}" class="size-4" /> {{ $editing ? 'Save changes' : 'Add and send email' }}
                </button>
                <a href="{{ route('admin.team.index') }}" class="adm-btn-secondary w-full">Cancel</a>
            </div>
            <div class="rounded-xl bg-paper p-5 text-xs leading-relaxed text-slate-500 ring-1 ring-line">
                <p class="font-semibold text-ink">Good to know</p>
                <p class="mt-1.5">Their username is their email address. They can change their password any time under My account → Security.</p>
                @if ($editing)<p class="mt-1.5">To send them a new password, use <strong>Reset password</strong> on the Team page.</p>@endif
            </div>
        </div>
    </form>
</x-layouts::app>
