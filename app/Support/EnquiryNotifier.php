<?php

namespace App\Support;

use App\Mail\EnquiryReceived;
use App\Mail\NewEnquiryAlert;
use App\Models\Enquiry;
use App\Models\Plugin;
use App\Models\User;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

/**
 * Sends the notifications for a new enquiry:
 *  1. a thank-you email to the visitor          (plugin: Enquiry Emails)
 *  2. an email alert to the admin (and the team, if chosen)   (plugin: Enquiry Emails)
 *  3. a WhatsApp alert to the admin's phone     (plugin: WhatsApp Enquiry Alerts, via CallMeBot)
 *
 * Each step is independent: if one fails (e.g. email isn't set up yet) the others still go out,
 * and the enquiry is always saved in the admin dashboard.
 */
class EnquiryNotifier
{
    public static function send(Enquiry $enquiry): void
    {
        if ($config = Plugin::active('enquiry-notifications')) {
            foreach (static::alertRecipients($config) as $address) {
                static::attempt(fn () => Mail::to($address)->send(new NewEnquiryAlert($enquiry)));
            }
            if (($config['customer_reply'] ?? 'on') === 'on' && filter_var($enquiry->email, FILTER_VALIDATE_EMAIL)) {
                static::attempt(fn () => Mail::to($enquiry->email, $enquiry->name)->send(new EnquiryReceived($enquiry, $config)));
            }
        }

        if ($config = Plugin::active('whatsapp-alerts')) {
            static::attempt(fn () => static::whatsapp($config, static::whatsappText($enquiry)));
        }
    }

    /**
     * Who gets the enquiry alert email: the address in the plugin, plus the team if chosen.
     *
     * @param  array<string, string>  $config
     * @return array<int, string>
     */
    public static function alertRecipients(array $config): array
    {
        $addresses = [$config['notify_email'] ?? ''];

        $roles = match ($config['team_alerts'] ?? 'off') {
            'admins' => ['admin'],
            'enquiries' => ['admin', 'support'],
            default => [],
        };

        if ($roles) {
            try {
                User::query()->where('is_admin', true)->get()
                    ->filter(fn (User $user) => in_array($user->roleKey(), $roles, true))
                    ->each(function (User $user) use (&$addresses) {
                        $addresses[] = $user->email;
                    });
            } catch (\Throwable $e) {
                report($e);
            }
        }

        return collect($addresses)
            ->map(fn ($address) => Str::lower(trim((string) $address)))
            ->filter(fn (string $address): bool => filter_var($address, FILTER_VALIDATE_EMAIL) !== false)
            ->unique()->values()->all();
    }

    /**
     * Send a test message from the plugin settings page. Returns null on success or an error message.
     *
     * @param  array<string, string>  $config
     */
    public static function test(string $plugin, array $config): ?string
    {
        $sample = new Enquiry([
            'name' => 'Test Visitor', 'company' => 'Example Trading Ltd', 'email' => $config['notify_email'] ?? 'test@example.com',
            'phone' => '+1 555 0100', 'country' => 'United States', 'product' => 'Copper Cathode',
            'message' => 'This is a test enquiry sent from your admin panel to check that alerts work.',
        ]);
        $sample->id = 0;
        $sample->created_at = now();

        try {
            if ($plugin === 'enquiry-notifications') {
                if (! filter_var($config['notify_email'] ?? '', FILTER_VALIDATE_EMAIL)) {
                    return 'Enter the email address alerts should go to, then save before testing.';
                }
                Mail::to($config['notify_email'])->send(new NewEnquiryAlert($sample, true));
                Mail::to($config['notify_email'])->send(new EnquiryReceived($sample, $config));

                return null;
            }

            if ($plugin === 'whatsapp-alerts') {
                static::whatsapp($config, "✅ Test from your ZazaOGB website.\nWhatsApp enquiry alerts are working.");

                return null;
            }
        } catch (\Throwable $e) {
            return Str::limit($e->getMessage(), 300);
        }

        return 'This plugin has no test.';
    }

    /**
     * @param  array<string, string>  $config
     */
    protected static function whatsapp(array $config, string $text): void
    {
        $phone = preg_replace('/\D/', '', (string) ($config['phone'] ?? ''));
        $key = trim((string) ($config['api_key'] ?? ''));

        if ($phone === '' || $key === '') {
            throw new \RuntimeException('Enter your WhatsApp number and CallMeBot API key, then save before testing.');
        }

        $response = Http::timeout(15)->get('https://api.callmebot.com/whatsapp.php', [
            'phone' => '+'.$phone,
            'text' => $text,
            'apikey' => $key,
        ]);

        if ($response->failed() || Str::contains(Str::lower($response->body()), ['invalid', 'not activated', 'paused'])) {
            throw new \RuntimeException('CallMeBot did not accept the message: '.Str::limit(strip_tags($response->body()), 200));
        }
    }

    protected static function whatsappText(Enquiry $enquiry): string
    {
        return "📩 *New website enquiry*\n\n"
            ."*Name:* {$enquiry->name}\n"
            ."*Company:* {$enquiry->company}\n"
            ."*Email:* {$enquiry->email}\n"
            .($enquiry->phone ? "*Phone:* {$enquiry->phone}\n" : '')
            .($enquiry->country ? "*Country:* {$enquiry->country}\n" : '')
            .'*Product:* '.($enquiry->product ?: 'Not specified')."\n\n"
            .Str::limit($enquiry->message, 600)."\n\n"
            .'Open: '.route('admin.enquiries.show', $enquiry);
    }

    protected static function attempt(callable $send): void
    {
        try {
            $send();
        } catch (\Throwable $e) {
            report($e);
        }
    }
}
