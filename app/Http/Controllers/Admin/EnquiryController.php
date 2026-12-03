<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Enquiry;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class EnquiryController extends Controller
{
    public function index(Request $request): View
    {
        $perPage = in_array($request->integer('per_page'), [10, 20, 50, 100], true) ? $request->integer('per_page') : 20;

        return view('admin.enquiries.index', [
            'enquiries' => Enquiry::latest()->paginate($perPage)->withQueryString(),
        ]);
    }

    /**
     * Download enquiries as a CSV file that opens in Excel (optionally between two dates).
     */
    public function export(Request $request): StreamedResponse
    {
        $data = $request->validate([
            'from' => ['nullable', 'date'],
            'to' => ['nullable', 'date'],
        ]);

        $query = Enquiry::query()->latest()
            ->when($data['from'] ?? null, fn ($q, $from) => $q->whereDate('created_at', '>=', $from))
            ->when($data['to'] ?? null, fn ($q, $to) => $q->whereDate('created_at', '<=', $to));

        ActivityLog::record('updated', 'Downloaded enquiries as a spreadsheet ('.$query->count().')');

        $filename = 'zazaogb-enquiries-'.now()->format('Y-m-d').'.csv';

        return response()->streamDownload(function () use ($query) {
            $out = fopen('php://output', 'w');
            if ($out === false) {
                return;
            }
            fwrite($out, "\xEF\xBB\xBF"); // so Excel shows accents and symbols correctly
            fputcsv($out, ['Date', 'Name', 'Company', 'Email', 'Phone / WhatsApp', 'Country', 'Product', 'Message', 'Read']);

            $query->chunk(500, function ($enquiries) use ($out) {
                foreach ($enquiries as $enquiry) {
                    fputcsv($out, [
                        $enquiry->created_at?->format('Y-m-d H:i'),
                        static::cell($enquiry->name),
                        static::cell($enquiry->company),
                        static::cell($enquiry->email),
                        static::cell($enquiry->phone),
                        static::cell($enquiry->country),
                        static::cell($enquiry->product),
                        static::cell($enquiry->message),
                        $enquiry->is_read ? 'Yes' : 'No',
                    ]);
                }
            });

            fclose($out);
        }, $filename, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    /**
     * Stop spreadsheet formulas sneaking in through the form (e.g. a name starting with "=").
     */
    protected static function cell(?string $value): string
    {
        $value = (string) $value;

        return $value !== '' && in_array($value[0], ['=', '+', '-', '@', "\t", "\r"], true) ? "'".$value : $value;
    }

    public function show(Enquiry $enquiry): View
    {
        if (! $enquiry->is_read) {
            $enquiry->update(['is_read' => true]);
        }

        return view('admin.enquiries.show', ['enquiry' => $enquiry]);
    }

    public function markUnread(Enquiry $enquiry): RedirectResponse
    {
        $enquiry->update(['is_read' => false]);

        return redirect()->route('admin.enquiries.index')->with('status', 'Marked as unread.');
    }

    public function destroy(Enquiry $enquiry): RedirectResponse
    {
        $enquiry->delete();

        return redirect()->route('admin.enquiries.index')->with('status', 'Enquiry moved to the Trash.');
    }
}
