<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Mail\TeamInvitation;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

/**
 * Admin → Team: administrators add people who may use the admin panel.
 * The new member's username (email), password and role are emailed to them.
 */
class TeamController extends Controller
{
    public function index(Request $request): View
    {
        return view('admin.team.index', [
            'members' => User::where('is_admin', true)->orderByRaw("CASE WHEN role = 'admin' OR role IS NULL THEN 0 WHEN role = 'editor' THEN 1 ELSE 2 END")->orderBy('name')->get(),
            'me' => $request->user(),
        ]);
    }

    public function create(): View
    {
        return view('admin.team.form', ['member' => new User(['role' => 'editor'])]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:190', Rule::unique('users', 'email')],
            'role' => ['required', Rule::in(array_keys(User::ROLES))],
            'password' => ['nullable', 'string', 'min:8', 'max:100'],
        ], ['email.unique' => 'Someone with this email is already on the team (or has an account).']);

        $password = filled($data['password'] ?? null) ? $data['password'] : $this->generatePassword();

        $member = new User;
        $member->name = $data['name'];
        $member->email = strtolower($data['email']);
        $member->password = $password;
        $member->forceFill([
            'is_admin' => true,
            'role' => $data['role'],
            'invited_by' => $request->user()->id,
            'email_verified_at' => now(),
        ])->save();

        return $this->finish($request, $member, $password, false, "{$member->name} was added to the team as {$member->roleLabel()}.");
    }

    public function edit(User $member): View
    {
        abort_unless($member->isAdmin(), 404);

        return view('admin.team.form', ['member' => $member]);
    }

    public function update(Request $request, User $member): RedirectResponse
    {
        abort_unless($member->isAdmin(), 404);

        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:190', Rule::unique('users', 'email')->ignore($member->id)],
            'role' => ['required', Rule::in(array_keys(User::ROLES))],
        ]);

        if ($member->isAdministrator() && $data['role'] !== 'admin' && $this->administratorCount() <= 1) {
            return back()->withInput()->with('error', 'There must always be at least one Administrator. Make someone else an Administrator first.');
        }

        $member->name = $data['name'];
        $member->email = strtolower($data['email']);
        $member->forceFill(['role' => $data['role']])->save();

        return redirect()->route('admin.team.index')->with('status', "{$member->name} was updated.");
    }

    /**
     * Give the member a new random password and email it to them.
     */
    public function resetPassword(Request $request, User $member): RedirectResponse
    {
        abort_unless($member->isAdmin(), 404);

        $password = $this->generatePassword();
        $member->password = $password;
        $member->save();

        return $this->finish($request, $member, $password, true, "A new password was set for {$member->name}.");
    }

    public function destroy(Request $request, User $member): RedirectResponse
    {
        abort_unless($member->isAdmin(), 404);

        if ($member->is($request->user())) {
            return back()->with('error', 'You cannot remove yourself from the team.');
        }
        if ($member->isAdministrator() && $this->administratorCount() <= 1) {
            return back()->with('error', 'You cannot remove the last Administrator.');
        }

        $name = $member->name;
        $member->delete();

        return redirect()->route('admin.team.index')->with('status', "{$name} was removed from the team and can no longer sign in.");
    }

    /**
     * Email the login details. If the email cannot be sent, show the password once so it can be shared another way.
     */
    private function finish(Request $request, User $member, string $password, bool $isReset, string $message): RedirectResponse
    {
        $redirect = redirect()->route('admin.team.index');

        if (! $request->boolean('send_email', true)) {
            return $redirect->with('status', $message)->with('team_credentials', $this->credentials($member, $password, 'Email not sent (you chose not to). Share these details with them securely.'));
        }

        try {
            Mail::to($member->email, $member->name)->send(new TeamInvitation($member, $password, $request->user()->name, $isReset));
        } catch (\Throwable $e) {
            Log::warning('Team invitation email failed: '.$e->getMessage());

            return $redirect->with('status', $message)->with('team_credentials', $this->credentials($member, $password, 'The email could not be sent ('.Str::limit($e->getMessage(), 120).'). Check the mail settings in your .env file, and share these details with them securely for now.'));
        }

        return $redirect->with('status', $message.' Their username, password and role were emailed to '.$member->email.'.');
    }

    /**
     * @return array<string, string>
     */
    private function credentials(User $member, string $password, string $note): array
    {
        return ['name' => $member->name, 'email' => $member->email, 'password' => $password, 'role' => $member->roleLabel(), 'note' => $note];
    }

    private function administratorCount(): int
    {
        return User::where('is_admin', true)->where(fn ($q) => $q->where('role', 'admin')->orWhereNull('role'))->count();
    }

    /**
     * Easy to read, hard to guess: e.g. "Gold-Ridge-4827-tq".
     */
    private function generatePassword(): string
    {
        $words = ['Gold', 'Copper', 'Silver', 'Cobalt', 'Nickel', 'Zinc', 'Iron', 'Lithium', 'Ridge', 'Delta', 'Harbor', 'Summit', 'Falcon', 'Cedar', 'Atlas', 'Orbit'];

        return $words[random_int(0, count($words) - 1)].'-'.$words[random_int(0, count($words) - 1)].'-'.random_int(1000, 9999).'-'.Str::lower(Str::random(2));
    }
}
