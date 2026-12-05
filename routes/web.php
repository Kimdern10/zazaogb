<?php

use App\Http\Controllers\Admin;
use App\Http\Controllers\EnquiryController;
use App\Http\Controllers\NewsletterController;
use App\Http\Controllers\SiteController;
use App\Mail\EnquiryReceived;
use App\Mail\NewEnquiryAlert;
use App\Mail\TeamInvitation;
use App\Models\Enquiry;
use App\Models\Plugin;
use App\Support\PluginRegistry;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Public website
|--------------------------------------------------------------------------
*/
Route::middleware('coming-soon')->group(function () {
    Route::get('/', [SiteController::class, 'home'])->name('home');
    Route::get('/about', [SiteController::class, 'about'])->name('about');
    Route::get('/our-values', [SiteController::class, 'values'])->name('values');
    Route::get('/metals-and-minerals', [SiteController::class, 'metals'])->name('metals.index');
    Route::get('/metals-and-minerals/{product:slug}', [SiteController::class, 'product'])->name('metals.show');
    Route::get('/foundation', [SiteController::class, 'foundation'])->name('foundation');
    Route::get('/gallery', [SiteController::class, 'gallery'])->name('gallery');
    Route::get('/news', [SiteController::class, 'news'])->name('news.index');
    Route::get('/news/{post:slug}', [SiteController::class, 'post'])->name('news.show');
    Route::get('/contact', [SiteController::class, 'contact'])->name('contact');
    Route::get('/privacy-policy', [SiteController::class, 'privacy'])->name('privacy');
    Route::get('/terms', [SiteController::class, 'terms'])->name('terms');
    Route::get('/sitemap.xml', [SiteController::class, 'sitemap'])->name('sitemap');
});

// ads.txt for Google AdSense (Admin → Plugins → Google AdSense). Outside "Coming soon" so Google can always read it.
Route::get('/ads.txt', [SiteController::class, 'adsTxt'])->name('ads.txt');

Route::post('/newsletter', [NewsletterController::class, 'store'])
    ->middleware('throttle:20,1')
    ->name('newsletter.subscribe');
Route::get('/newsletter/unsubscribe/{token}', [NewsletterController::class, 'unsubscribe'])
    ->name('newsletter.unsubscribe');

Route::post('/enquiry', [EnquiryController::class, 'store'])
    ->middleware('throttle:20,1')
    ->name('enquiry.store');

/*
|--------------------------------------------------------------------------
| Admin panel (admins only — public sign-up is switched off)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'verified', 'admin'])->group(function () {
    Route::get('admin', Admin\DashboardController::class)->name('dashboard');
    Route::redirect('dashboard', '/admin');

    Route::prefix('admin')->name('admin.')->group(function () {
        Route::get('search', Admin\SearchController::class)->name('search');

        Route::resource('products', Admin\ProductController::class)->except('show');
        Route::resource('posts', Admin\PostController::class)->except('show');

        Route::get('enquiries', [Admin\EnquiryController::class, 'index'])->name('enquiries.index');
        Route::get('enquiries/export', [Admin\EnquiryController::class, 'export'])->name('enquiries.export');
        Route::get('subscribers', [Admin\SubscriberController::class, 'index'])->name('subscribers.index');
        Route::get('subscribers/export', [Admin\SubscriberController::class, 'export'])->name('subscribers.export');
        Route::delete('subscribers/{subscriber}', [Admin\SubscriberController::class, 'destroy'])->name('subscribers.destroy');
        Route::get('enquiries/{enquiry}', [Admin\EnquiryController::class, 'show'])->name('enquiries.show');
        Route::post('enquiries/{enquiry}/unread', [Admin\EnquiryController::class, 'markUnread'])->name('enquiries.unread');
        Route::delete('enquiries/{enquiry}', [Admin\EnquiryController::class, 'destroy'])->name('enquiries.destroy');

        Route::get('plugins', [Admin\PluginController::class, 'index'])->name('plugins.index');
        Route::get('plugins/create', [Admin\PluginController::class, 'create'])->name('plugins.create');
        Route::post('plugins', [Admin\PluginController::class, 'store'])->name('plugins.store');
        Route::delete('plugins/{key}', [Admin\PluginController::class, 'destroy'])->name('plugins.destroy');
        Route::get('plugins/{key}', [Admin\PluginController::class, 'edit'])->name('plugins.edit');
        Route::put('plugins/{key}', [Admin\PluginController::class, 'update'])->name('plugins.update');
        Route::post('plugins/{key}/toggle', [Admin\PluginController::class, 'toggle'])->name('plugins.toggle');
        Route::post('plugins/{key}/test', [Admin\PluginController::class, 'test'])->name('plugins.test');
        Route::post('plugins/{key}/upload', [Admin\PluginController::class, 'upload'])->name('plugins.upload');

        Route::get('gallery', [Admin\GalleryController::class, 'index'])->name('gallery.index');
        Route::post('gallery', [Admin\GalleryController::class, 'store'])->name('gallery.store');
        Route::put('gallery/{image}', [Admin\GalleryController::class, 'update'])->name('gallery.update');
        Route::delete('gallery/{image}', [Admin\GalleryController::class, 'destroy'])->name('gallery.destroy');

        Route::get('trash', [Admin\TrashController::class, 'index'])->name('trash.index');
        Route::delete('trash', [Admin\TrashController::class, 'empty'])->name('trash.empty');
        Route::post('trash/{type}/{id}/restore', [Admin\TrashController::class, 'restore'])->whereNumber('id')->name('trash.restore');
        Route::delete('trash/{type}/{id}', [Admin\TrashController::class, 'destroy'])->whereNumber('id')->name('trash.destroy');

        // Preview the website's emails in the browser (administrators only).
        Route::get('emails/{type}', function (string $type) {
            $enquiry = new Enquiry([
                'name' => 'Ada Okafor', 'company' => 'Okafor Metals Ltd', 'email' => 'ada@example.com', 'phone' => '+234 800 000 0000',
                'country' => 'Nigeria', 'product' => 'Copper Cathode', 'message' => "We need 500 MT of Grade A copper cathode, CIF Rotterdam, monthly for 12 months.\nPayment by SBLC.",
            ]);
            $enquiry->created_at = now();
            $plugin = Plugin::active('enquiry-notifications') ?? PluginRegistry::defaults('enquiry-notifications');

            return match ($type) {
                'enquiry-received' => new EnquiryReceived($enquiry, $plugin),
                'enquiry-alert' => new NewEnquiryAlert($enquiry),
                'team-invitation' => new TeamInvitation(request()->user(), 'Copper-Atlas-4827-tq', request()->user()->name),
                'password-reset' => view('emails.password-reset', ['url' => url('/reset-password/example-token'), 'name' => request()->user()->name, 'minutes' => 60]),
                default => abort(404),
            };
        })->name('emails.preview');

        Route::get('activity', Admin\ActivityController::class)->name('activity.index');

        Route::get('team', [Admin\TeamController::class, 'index'])->name('team.index');
        Route::get('team/create', [Admin\TeamController::class, 'create'])->name('team.create');
        Route::post('team', [Admin\TeamController::class, 'store'])->name('team.store');
        Route::get('team/{member}/edit', [Admin\TeamController::class, 'edit'])->name('team.edit');
        Route::put('team/{member}', [Admin\TeamController::class, 'update'])->name('team.update');
        Route::post('team/{member}/password', [Admin\TeamController::class, 'resetPassword'])->name('team.password');
        Route::delete('team/{member}', [Admin\TeamController::class, 'destroy'])->name('team.destroy');

        Route::get('settings', [Admin\SettingController::class, 'edit'])->name('settings.edit');
        Route::put('settings', [Admin\SettingController::class, 'update'])->name('settings.update');
    });
});

require __DIR__.'/settings.php';
