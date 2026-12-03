<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;
use Laravel\Fortify\Contracts\PasskeyUser;
use Laravel\Fortify\PasskeyAuthenticatable;
use Laravel\Fortify\TwoFactorAuthenticatable;

/**
 * @property int $id
 * @property string $name
 * @property string $email
 * @property Carbon|null $email_verified_at
 * @property string $password
 * @property string|null $two_factor_secret
 * @property string|null $two_factor_recovery_codes
 * @property Carbon|null $two_factor_confirmed_at
 * @property string|null $remember_token
 * @property bool $is_admin
 * @property string|null $role
 * @property int|null $invited_by
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 */
#[Fillable(['name', 'email', 'password'])]
#[Hidden(['password', 'two_factor_secret', 'two_factor_recovery_codes', 'remember_token'])]
class User extends Authenticatable implements MustVerifyEmail, PasskeyUser
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable, PasskeyAuthenticatable, TwoFactorAuthenticatable;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_admin' => 'boolean',
        ];
    }

    /**
     * Team roles and the admin pages each one may open (route names, * = wildcard).
     */
    public const ROLES = [
        'admin' => [
            'label' => 'Administrator',
            'description' => 'Full access: content, enquiries, plugins, company settings and the team.',
            'routes' => ['*'],
        ],
        'editor' => [
            'label' => 'Content editor',
            'description' => 'Products, news, gallery, enquiries, newsletter subscribers and the Trash. No plugins, settings or team.',
            'routes' => ['dashboard', 'admin.search', 'admin.products.*', 'admin.posts.*', 'admin.gallery.*', 'admin.enquiries.*', 'admin.subscribers.*', 'admin.trash.*'],
        ],
        'support' => [
            'label' => 'Enquiries officer',
            'description' => 'Reads and answers enquiries only.',
            'routes' => ['dashboard', 'admin.search', 'admin.enquiries.*'],
        ],
    ];

    /**
     * Only team members (any role) can use the admin panel.
     */
    public function isAdmin(): bool
    {
        return (bool) $this->is_admin;
    }

    public function roleKey(): string
    {
        return array_key_exists((string) $this->role, self::ROLES) ? $this->role : 'admin';
    }

    public function roleLabel(): string
    {
        return self::ROLES[$this->roleKey()]['label'];
    }

    public function isAdministrator(): bool
    {
        return $this->isAdmin() && $this->roleKey() === 'admin';
    }

    /**
     * Can this team member open the admin page with this route name?
     */
    public function canOpen(?string $routeName): bool
    {
        if (! $this->isAdmin()) {
            return false;
        }

        return Str::is(self::ROLES[$this->roleKey()]['routes'], (string) $routeName);
    }

    /**
     * Get the user's initials
     */
    public function initials(): string
    {
        $initials = Str::initials($this->name, true);

        return Str::length($initials) > 1
            ? Str::substr($initials, 0, 1).Str::substr($initials, -1)
            : $initials;
    }
}
