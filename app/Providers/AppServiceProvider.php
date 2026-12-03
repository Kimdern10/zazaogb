<?php

namespace App\Providers;

use App\Models\ActivityLog;
use App\Models\Setting;
use App\Models\User;
use Carbon\CarbonImmutable;
use Illuminate\Auth\Events\Failed;
use Illuminate\Auth\Events\Login;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Http\Middleware\TrustProxies;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Support\Facades\Date;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Password;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // While testing on your own computer, trust tunnels such as ngrok, so pages opened
        // through their https:// link load styles and images over https too.
        if ($this->app->environment('local')) {
            TrustProxies::at('*');
        }

        $this->configureDefaults();
        $this->watchActivity();

        // Password reset email in the ZazaOGB style.
        ResetPassword::toMailUsing(function ($user, string $token): MailMessage {
            $url = url(route('password.reset', ['token' => $token, 'email' => $user->getEmailForPasswordReset()], false));
            $company = Setting::get('company_name') ?: config('app.name');

            return (new MailMessage)
                ->subject("Reset your {$company} admin password")
                ->view('emails.password-reset', [
                    'url' => $url,
                    'name' => (string) $user->name,
                    'minutes' => config('auth.passwords.'.config('auth.defaults.passwords').'.expire', 60),
                ]);
        });
    }

    /**
     * Activity log (plugin): record what the team adds, changes, deletes and restores, and sign-ins.
     */
    protected function watchActivity(): void
    {
        foreach (array_keys(ActivityLog::WATCHED) as $model) {
            foreach (['created', 'updated', 'deleted'] as $event) {
                $model::$event(fn ($item) => ActivityLog::fromModel($event, $item));
            }
            if (method_exists($model, 'restored')) {
                $model::restored(fn ($item) => ActivityLog::fromModel('restored', $item));
            }
        }

        Event::listen(Login::class, function (Login $event) {
            if ($event->user instanceof User && $event->user->isAdmin()) {
                ActivityLog::record('signed_in', $event->user->name.' signed in', null, $event->user);
            }
        });

        Event::listen(Failed::class, function (Failed $event) {
            $email = (string) ($event->credentials['email'] ?? '');
            ActivityLog::record('failed_sign_in', 'Failed sign-in attempt'.($email !== '' ? ' for '.Str::limit($email, 120) : ''), null, null);
        });
    }

    /**
     * Configure default behaviors for production-ready applications.
     */
    protected function configureDefaults(): void
    {
        Date::use(CarbonImmutable::class);

        DB::prohibitDestructiveCommands(
            app()->isProduction(),
        );

        Password::defaults(fn (): ?Password => app()->isProduction()
            ? Password::min(12)
                ->mixedCase()
                ->letters()
                ->numbers()
                ->symbols()
                ->uncompromised()
            : null,
        );
    }
}
