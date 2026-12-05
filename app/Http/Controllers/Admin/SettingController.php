<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Setting;
use App\Support\RichText;
use App\Support\SiteFiles;
use App\Support\StockPhotos;
use App\Support\Theme;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class SettingController extends Controller
{
    /**
     * Website photos the admin can change. Saved as public/images/site/{key}.{ext}.
     *
     * @var array<string, string>
     */
    public const PHOTOS = [
        'hero' => 'Home page slideshow: photo 1',
        'hero-2' => 'Home page slideshow: photo 2',
        'hero-3' => 'Home page slideshow: photo 3',
        'why' => 'Home page: "Why ZazaOGB" section',
        'office-ng' => 'Nigeria office',
        'office-us' => 'USA office',
        'cta' => 'Home page: closing band near the bottom',
        'banner' => 'Banner on About, Values, Products and Contact pages',
        'login' => 'Admin login page',
        'foundation' => 'Foundation page and home page section',
    ];

    private const EXTENSIONS = ['jpg', 'jpeg', 'png', 'webp'];

    public function edit(): View
    {
        $values = collect(Setting::DEFAULTS)->map(fn ($default, $key) => Setting::get($key))->all();

        $photos = collect(self::PHOTOS)->map(fn ($label, $key) => [
            'label' => $label,
            'own' => (bool) $this->photoFile($key),
            'url' => StockPhotos::resolve($key, 800),
        ])->all();

        return view('admin.settings', [
            'values' => $values,
            'photos' => $photos,
            'heroVideo' => SiteFiles::heroVideoUrl(),
            'profile' => SiteFiles::profileUrl(),
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $rules = collect(Setting::DEFAULTS)->map(fn () => ['nullable', 'string', 'max:10000'])->all();

        $rules['email'] = ['nullable', 'email', 'max:160'];
        $rules['privacy_text'] = ['nullable', 'string', 'max:100000'];
        $rules['terms_text'] = ['nullable', 'string', 'max:100000'];
        foreach (array_keys(Setting::LISTS) as $key) {
            $rules[$key] = ['nullable', 'string', 'max:60000'];
        }
        $rules['theme'] = ['required', Rule::in(array_keys(Theme::all()))];
        foreach (['linkedin_url', 'facebook_url', 'instagram_url', 'x_url'] as $key) {
            $rules[$key] = ['nullable', 'url', 'max:255'];
        }
        foreach (array_keys(self::PHOTOS) as $key) {
            $rules['photo_'.$key] = ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:8192'];
        }
        $rules['hero_mode'] = ['nullable', Rule::in(['video', 'photos'])];
        $rules['hero_video'] = ['nullable', 'file', 'mimetypes:video/mp4,video/x-m4v,video/quicktime,video/webm', 'max:51200'];
        $rules['hero_poster'] = ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'];
        $rules['company_profile'] = ['nullable', 'file', 'mimes:pdf', 'max:20480'];
        $rules['remove_hero_video'] = ['nullable', 'boolean'];
        $rules['remove_company_profile'] = ['nullable', 'boolean'];
        $rules['remove_photos'] = ['nullable', 'array'];
        $rules['remove_photos.*'] = [Rule::in(array_keys(self::PHOTOS))];

        $data = $request->validate($rules, [
            'photo_*.max' => 'Each photo must be 8 MB or smaller.',
            'photo_*.image' => 'Please choose a JPG, PNG or WebP photo.',
            'hero_video.max' => 'The video must be 50 MB or smaller.',
            'hero_video.mimetypes' => 'Please choose an MP4 or WebM video.',
            'company_profile.max' => 'The PDF must be 20 MB or smaller.',
        ]);

        foreach (array_keys(Setting::LISTS) as $key) {
            $data[$key] = Setting::cleanList($key, $data[$key] ?? null);
        }
        foreach (['privacy_text', 'terms_text'] as $key) {
            $data[$key] = RichText::clean($data[$key] ?? null);
        }

        $before = collect(Setting::DEFAULTS)->map(fn ($default, $key) => (string) Setting::get($key))->all();
        $after = collect(Setting::DEFAULTS)->map(fn ($default, $key) => $data[$key] ?? '')->all();
        Setting::setMany($after);

        $changed = array_keys(array_filter($after, fn ($value, $key) => (string) $value !== ($before[$key] ?? ''), ARRAY_FILTER_USE_BOTH));
        /** @var array<int, string> $removedPhotos */
        $removedPhotos = $data['remove_photos'] ?? [];
        $uploads = collect(array_keys(self::PHOTOS))->filter(fn ($key) => $request->hasFile('photo_'.$key))->map(fn ($key) => self::PHOTOS[$key])
            ->merge($request->hasFile('hero_video') ? ['home page video'] : [])
            ->merge($request->hasFile('company_profile') ? ['company profile PDF'] : [])
            ->merge(collect($removedPhotos)->map(fn (string $key) => 'removed '.self::PHOTOS[$key]));
        if ($changed || $uploads->isNotEmpty()) {
            $parts = collect($changed)->map(fn ($key) => str_replace('_', ' ', $key))->take(8)
                ->when(count($changed) > 8, fn ($c) => $c->push('and '.(count($changed) - 8).' more'))
                ->merge($uploads);
            ActivityLog::record('settings', 'Changed Company & Theme: '.$parts->implode(', '));
        }

        $folder = public_path('images/site');
        File::ensureDirectoryExists($folder);

        foreach ($data['remove_photos'] ?? [] as $key) {
            $this->deletePhoto($key);
        }

        foreach (array_keys(self::PHOTOS) as $key) {
            if ($upload = $request->file('photo_'.$key)) {
                $this->deletePhoto($key);
                $extension = strtolower($upload->getClientOriginalExtension());
                $extension = in_array($extension, self::EXTENSIONS, true) ? $extension : 'jpg';
                $upload->move($folder, $key.'.'.$extension);
            }
        }

        if ($request->boolean('remove_hero_video')) {
            SiteFiles::deleteHeroVideo();
        }
        if ($video = $request->file('hero_video')) {
            SiteFiles::deleteHeroVideo();
            $video->move(public_path('images/site'), 'hero-video.'.(strtolower($video->getClientOriginalExtension()) === 'webm' ? 'webm' : 'mp4'));
            // The first frame, made in the browser when the video was chosen: shown while the video loads.
            if ($poster = $request->file('hero_poster')) {
                $poster->move(public_path('images/site'), basename(SiteFiles::HERO_POSTER));
            }
        }

        if ($request->boolean('remove_company_profile')) {
            File::delete(public_path(SiteFiles::PROFILE));
        }
        if ($pdf = $request->file('company_profile')) {
            File::ensureDirectoryExists(public_path('files'));
            $pdf->move(public_path('files'), basename(SiteFiles::PROFILE));
        }

        return redirect()->route('admin.settings.edit')->with('status', 'Website details saved.');
    }

    private function photoFile(string $key): ?string
    {
        foreach (self::EXTENSIONS as $extension) {
            $path = public_path("images/site/{$key}.{$extension}");
            if (is_file($path)) {
                return $path;
            }
        }

        return null;
    }

    private function deletePhoto(string $key): void
    {
        foreach (self::EXTENSIONS as $extension) {
            File::delete(public_path("images/site/{$key}.{$extension}"));
        }
    }
}
