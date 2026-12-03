<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Subscriber;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

/**
 * Admin → Subscribers: people who signed up to the newsletter on the website.
 */
class SubscriberController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));
        $status = $request->query('status', 'active');

        $subscribers = Subscriber::query()
            ->when($status === 'active', fn ($q) => $q->whereNull('unsubscribed_at'))
            ->when($status === 'unsubscribed', fn ($q) => $q->whereNotNull('unsubscribed_at'))
            ->when($search !== '', fn ($q) => $q->where('email', 'like', '%'.$search.'%'))
            ->latest()
            ->paginate(in_array($request->integer('per_page'), [10, 20, 50, 100], true) ? $request->integer('per_page') : 20)
            ->withQueryString();

        return view('admin.subscribers.index', [
            'subscribers' => $subscribers,
            'search' => $search,
            'status' => $status,
            'counts' => [
                'active' => Subscriber::query()->whereNull('unsubscribed_at')->count(),
                'unsubscribed' => Subscriber::query()->whereNotNull('unsubscribed_at')->count(),
                'month' => Subscriber::query()->whereNull('unsubscribed_at')->where('created_at', '>=', now()->startOfMonth())->count(),
            ],
        ]);
    }

    /**
     * Download the subscribers as a CSV file (opens in Excel, Google Sheets and Mailchimp imports).
     */
    public function export(): StreamedResponse
    {
        ActivityLog::record('updated', 'Downloaded the newsletter subscribers ('.Subscriber::query()->active()->count().')');

        return response()->streamDownload(function () {
            $out = fopen('php://output', 'w');
            if ($out === false) {
                return;
            }
            fwrite($out, "\xEF\xBB\xBF");
            fputcsv($out, ['Email', 'Signed up', 'Page']);
            Subscriber::query()->active()->oldest()->chunk(500, function ($rows) use ($out) {
                foreach ($rows as $row) {
                    fputcsv($out, [$row->email, $row->created_at?->format('Y-m-d H:i'), $row->source]);
                }
            });
            fclose($out);
        }, 'zazaogb-subscribers-'.now()->format('Y-m-d').'.csv', ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    public function destroy(Subscriber $subscriber): RedirectResponse
    {
        $email = $subscriber->email;
        $subscriber->delete();
        ActivityLog::record('deleted', 'Deleted newsletter subscriber "'.$email.'"');

        return back()->with('status', $email.' was removed from the newsletter list.');
    }
}
