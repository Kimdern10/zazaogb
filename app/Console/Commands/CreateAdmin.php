<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Validator;

/**
 * Create (or promote) an admin account. Public sign-up is switched off,
 * so this is the only way to get a login for the website.
 *
 *   php artisan zaza:admin
 */
class CreateAdmin extends Command
{
    protected $signature = 'zaza:admin {--name= : Admin name} {--email= : Admin email}';

    protected $description = 'Create an administrator account for the ZazaOGB admin panel';

    public function handle(): int
    {
        $name = $this->option('name') ?: $this->ask('Admin name', 'ZazaOGB Admin');
        $email = $this->option('email') ?: $this->ask('Admin email');
        $password = $this->secret('Password (at least 8 characters)');
        $confirm = $this->secret('Confirm password');

        $validator = Validator::make(
            ['name' => $name, 'email' => $email, 'password' => $password, 'password_confirmation' => $confirm],
            [
                'name' => ['required', 'string', 'max:255'],
                'email' => ['required', 'email', 'max:255'],
                'password' => ['required', 'string', 'min:8', 'confirmed'],
            ],
        );

        if ($validator->fails()) {
            foreach ($validator->errors()->all() as $error) {
                $this->error($error);
            }

            return self::FAILURE;
        }

        $user = User::firstOrNew(['email' => $email]);
        $existed = $user->exists;
        $user->name = $name;
        $user->password = $password;
        $user->forceFill([
            'is_admin' => true,
            'role' => 'admin',
            'email_verified_at' => $user->email_verified_at ?? now(),
        ])->save();

        $this->info($existed
            ? "Updated {$email} and made it an admin."
            : "Admin {$email} created. Log in at ".route('login'));

        return self::SUCCESS;
    }
}
