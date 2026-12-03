<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Enquiry;
use App\Models\GalleryImage;
use App\Models\Plugin;
use App\Models\Post;
use App\Models\Product;
use App\Models\Setting;
use App\Support\PluginRegistry;
use App\Support\SiteFiles;
use Illuminate\Support\Carbon;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        $now = now();

        $thisMonth = Enquiry::where('created_at', '>=', $now->copy()->startOfMonth())->count();
        $lastMonth = Enquiry::whereBetween('created_at', [$now->copy()->subMonthNoOverflow()->startOfMonth(), $now->copy()->subMonthNoOverflow()->endOfMonth()])->count();

        // Enquiries per day for the last 30 days (oldest first)
        $since = $now->copy()->subDays(29)->startOfDay();
        $perDay = Enquiry::where('created_at', '>=', $since)->get(['created_at'])
            ->countBy(fn (Enquiry $e) => $e->created_at->format('Y-m-d'));
        $daily = collect(range(0, 29))->map(function (int $i) use ($since, $perDay) {
            $day = $since->copy()->addDays($i);

            return ['date' => $day->format('Y-m-d'), 'label' => $day->format('j M'), 'count' => (int) ($perDay[$day->format('Y-m-d')] ?? 0)];
        });

        $ownPhotos = collect(array_keys(SettingController::PHOTOS))
            ->filter(fn (string $key) => collect(['jpg', 'jpeg', 'png', 'webp'])->contains(fn ($ext) => is_file(public_path("images/site/{$key}.{$ext}"))))
            ->count();

        return view('admin.dashboard', [
            'unreadCount' => Enquiry::where('is_read', false)->count(),
            'weekCount' => Enquiry::where('created_at', '>=', $now->copy()->subDays(6)->startOfDay())->count(),
            'monthCount' => $thisMonth,
            'monthChange' => $lastMonth > 0 ? (int) round(($thisMonth - $lastMonth) / $lastMonth * 100) : null,
            'productCount' => Product::count(),
            'publishedCount' => Product::where('is_published', true)->count(),
            'activePlugins' => Plugin::where('is_enabled', true)->count(),
            'pluginTotal' => count(PluginRegistry::all()),
            'daily' => $daily,
            'recentEnquiries' => Enquiry::latest()->limit(6)->get(),
            'status' => [
                'live' => ! Plugin::active('coming-soon'),
                'theme' => 'Logo Gold',
                'topOfHome' => Setting::get('hero_mode') === 'photos' ? 'Photo slideshow' : (SiteFiles::heroVideoUrl() ? 'Your video' : 'Stock video'),
                'posts' => $this->safeCount(fn () => Post::where('is_published', true)->count()),
                'gallery' => $this->safeCount(fn () => GalleryImage::count()),
                'ownPhotos' => $ownPhotos,
                'photoTotal' => count(SettingController::PHOTOS),
                'profile' => (bool) SiteFiles::profileUrl(),
            ],
        ]);
    }

    /**
     * Count rows from a table that may not exist until `php artisan migrate` has run.
     */
    private function safeCount(callable $count): ?int
    {
        try {
            return $count();
        } catch (\Throwable) {
            return null;
        }
    }
}
