<?php

namespace App\Http\Controllers;

use App\Models\Enquiry;
use App\Support\SpamGuard;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

/**
 * Fallback for browsers with JavaScript switched off. The site normally
 * sends enquiries through the Livewire form (resources/views/pages/site).
 */
class EnquiryController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'company' => ['required', 'string', 'max:160'],
            'email' => ['required', 'email', 'max:160'],
            'phone' => ['nullable', 'string', 'max:40'],
            'country' => ['nullable', 'string', 'max:80'],
            'product' => ['nullable', 'string', 'max:160'],
            'message' => ['required', 'string', 'max:5000'],
        ]);

        [$verdict, $error] = SpamGuard::check($data + ['website' => $request->input('website')], $request->integer('started_at') ?: null, (string) $request->ip());

        if ($verdict === 'error') {
            return redirect()->to(url()->previous().'#enquiry')->withInput()->withErrors(['message' => $error]);
        }

        if ($verdict === 'ok') {
            $enquiry = Enquiry::create($data + ['ip' => $request->ip()]);
            $enquiry->notifyAdmin();
        }

        return redirect()
            ->to(url()->previous().'#enquiry')
            ->with('enquiry_success', 'Thank you, '.$data['name'].'. Your enquiry has been received and our team will be in touch shortly.');
    }
}
