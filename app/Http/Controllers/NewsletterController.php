<?php

namespace App\Http\Controllers;

use App\Mail\NewsletterWelcome;
use App\Models\Plugin;
use App\Models\Subscriber;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\View\View;

/**
 * Newsletter sign-ups saved on the website itself (plugin: Newsletter Signup, "On this website").
 */
class NewsletterController extends Controller
{
    public function store(Request $request): JsonResponse|RedirectResponse
    {
        $config = Plugin::active('newsletter');
        abort_unless($config !== null && ($config['provider'] ?? 'site') === 'site', 404);

        $done = fn (string $message, bool $ok = true) => $request->expectsJson()
            ? response()->json(['ok' => $ok, 'message' => $message], $ok ? 200 : 422)
            : back()->with($ok ? 'newsletter_success' : 'newsletter_error', $message)->withFragment('newsletter');

        $thanks = ($config['success'] ?? '') ?: 'Thank you! You are now subscribed.';

        // Bots fill in the hidden "website" box: pretend it worked.
        if (filled($request->input('website'))) {
            return $done($thanks);
        }

        $key = 'newsletter:'.$request->ip();
        if (RateLimiter::tooManyAttempts($key, 5)) {
            return $done('Too many sign-ups from your connection. Please try again later.', false);
        }
        RateLimiter::hit($key, 3600);

        $validator = validator($request->all(), [
            'email' => ['required', 'email:rfc', 'max:190'],
        ], [
            'email.required' => 'Please enter your email address.',
            'email.email' => 'Please enter a valid email address.',
        ]);

        if ($validator->fails()) {
            return $done($validator->errors()->first('email'), false);
        }

        $email = Str::lower(trim($request->input('email')));
        $subscriber = Subscriber::query()->firstOrNew(['email' => $email]);
        $isNew = ! $subscriber->exists || $subscriber->unsubscribed_at !== null;

        $subscriber->fill([
            'source' => Str::limit((string) parse_url((string) $request->headers->get('referer'), PHP_URL_PATH) ?: '/', 110, ''),
            'ip' => $request->ip(),
            'unsubscribed_at' => null,
        ])->save();

        if ($isNew && ($config['welcome'] ?? 'on') === 'on') {
            try {
                Mail::to($email)->send(new NewsletterWelcome($subscriber, $config));
            } catch (\Throwable $e) {
                report($e); // a mail problem must never stop the sign-up
            }
        }

        return $done($isNew ? $thanks : 'You are already subscribed. Thank you!');
    }

    public function unsubscribe(string $token): View
    {
        $subscriber = Subscriber::query()->where('token', $token)->first();
        $subscriber?->update(['unsubscribed_at' => $subscriber->unsubscribed_at ?? now()]);

        return view('site.unsubscribed', ['found' => $subscriber !== null]);
    }
}
