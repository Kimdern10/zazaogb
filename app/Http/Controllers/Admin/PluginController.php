<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Plugin;
use App\Support\EnquiryNotifier;
use App\Support\MetalPrices;
use App\Support\PluginRegistry;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class PluginController extends Controller
{
    public function index(): View
    {
        $saved = Plugin::all()->keyBy('key');

        $plugins = collect(PluginRegistry::all())->map(fn (array $definition, string $key) => [
            'key' => $key,
            'definition' => $definition,
            'enabled' => (bool) $saved->get($key)?->is_enabled,
            'missing' => PluginRegistry::missing($key, $saved->get($key)?->values() ?? PluginRegistry::defaults($key)),
            'where' => PluginRegistry::where($key),
        ]);

        return view('admin.plugins.index', ['plugins' => $plugins]);
    }

    public function create(): View
    {
        return view('admin.plugins.create', ['definition' => PluginRegistry::customDefinition()]);
    }

    /**
     * Save a plugin the admin created.
     */
    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:80'],
            'description' => ['nullable', 'string', 'max:200'],
            'location' => ['required', Rule::in(array_keys(PluginRegistry::LOCATIONS))],
            'code' => ['required', 'string', 'max:20000'],
        ], ['code.required' => 'Paste the code this plugin should add to your website.']);

        $base = 'custom-'.(Str::slug($data['name']) ?: 'plugin');
        $key = $base;
        for ($n = 2; Plugin::where('key', $key)->exists() || PluginRegistry::has($key); $n++) {
            $key = $base.'-'.$n;
        }

        Plugin::create([
            'key' => $key,
            'is_enabled' => $request->boolean('is_enabled', true),
            'config' => [
                'name' => $data['name'],
                'description' => (string) ($data['description'] ?? ''),
                'location' => $data['location'],
                'code' => $data['code'],
            ],
        ]);

        Plugin::forgetLoaded();
        ActivityLog::record('plugin', 'Created the plugin "'.$data['name'].'"');

        return redirect()->route('admin.plugins.index')->with('status', "{$data['name']} was created.");
    }

    /**
     * Delete a plugin the admin created. Built-in plugins can only be switched off.
     */
    public function destroy(string $key): RedirectResponse
    {
        abort_unless(str_starts_with($key, 'custom-'), 403);

        $plugin = Plugin::where('key', $key)->firstOrFail();
        $name = $plugin->config['name'] ?? 'The plugin';
        $plugin->delete();

        Plugin::forgetLoaded();
        ActivityLog::record('plugin', 'Deleted the plugin "'.$name.'"');

        return redirect()->route('admin.plugins.index')->with('status', "{$name} was deleted.");
    }

    public function edit(string $key): View
    {
        $definition = PluginRegistry::get($key) ?? abort(404);
        $plugin = $this->find($key);

        return view('admin.plugins.edit', [
            'key' => $key,
            'definition' => $definition,
            'plugin' => $plugin,
            'values' => $plugin->values(),
        ]);
    }

    public function update(Request $request, string $key): RedirectResponse
    {
        $definition = PluginRegistry::get($key) ?? abort(404);

        $rules = [];
        foreach ($definition['fields'] as $field => $options) {
            $rules[$field] = $options['type'] === 'select'
                ? ['nullable', Rule::in(array_keys($options['options']))]
                : ['nullable', 'string', 'max:20000'];
        }

        if (! empty($definition['custom'])) {
            $rules['name'] = ['required', 'string', 'max:80'];
        }

        $data = $request->validate($rules);

        foreach ($definition['fields'] as $field => $options) {
            if ($options['type'] === 'list') {
                $data[$field] = PluginRegistry::cleanRows($options['columns'], $data[$field] ?? null);
            }
            if (in_array($field, ['max_per_hour', 'min_seconds', 'max_links', 'max_width', 'quality', 'keep_days', 'zoom', 'delay', 'refresh_hours'], true) && filled($data[$field] ?? null)) {
                $data[$field] = (string) max(0, (int) $data[$field]);
            }
        }

        $plugin = $this->find($key);
        $wasOn = (bool) $plugin->is_enabled;
        /** @var array<string, array<string, mixed>> $fields */
        $fields = $definition['fields'];
        $plugin->config = collect($fields)->map(fn ($options, $field) => (string) ($data[$field] ?? ''))->all();
        $plugin->is_enabled = $request->boolean('is_enabled');
        $plugin->save();

        Plugin::forgetLoaded();
        if ($key === 'metal-prices') {
            MetalPrices::forget();
        }
        $pluginName = $data['name'] ?? $definition['name'];
        ActivityLog::record('plugin', 'Saved the settings of "'.$pluginName.'"'
            .($wasOn !== $plugin->is_enabled ? ' and switched it '.($plugin->is_enabled ? 'on' : 'off') : ''));

        return redirect()->route('admin.plugins.index')->with('status', ($data['name'] ?? $definition['name']).' settings saved.');
    }

    /**
     * Send a test email or WhatsApp message using the plugin's saved settings.
     */
    public function test(string $key): RedirectResponse
    {
        $definition = PluginRegistry::get($key) ?? abort(404);
        abort_unless(! empty($definition['test']), 404);

        $error = EnquiryNotifier::test($key, $this->find($key)->values());

        return back()->with($error ? 'error' : 'status', $error
            ? 'The test did not go through: '.$error
            : ($key === 'whatsapp-alerts' ? 'Test sent. Check WhatsApp on your phone.' : 'Test sent. Check your inbox (and spam folder) for 2 emails.'));
    }

    /**
     * Upload a file for a plugin list (e.g. a certificate PDF or photo). Returns its web address.
     */
    public function upload(Request $request, string $key): JsonResponse
    {
        PluginRegistry::get($key) ?? abort(404);

        $request->validate([
            'file' => ['required', 'file', 'mimes:pdf,jpg,jpeg,png,webp,gif', 'max:10240'],
        ], [
            'file.mimes' => 'Please choose a PDF, JPG, PNG, WebP or GIF file.',
            'file.max' => 'The file must be 10 MB or smaller.',
        ]);

        $file = $request->file('file');
        $name = Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME)) ?: 'file';
        $name = Str::limit($name, 60, '').'-'.Str::lower(Str::random(6)).'.'.strtolower($file->getClientOriginalExtension());
        File::ensureDirectoryExists(public_path('uploads/plugins'));
        $file->move(public_path('uploads/plugins'), $name);

        return response()->json(['url' => '/uploads/plugins/'.$name, 'name' => $file->getClientOriginalName()]);
    }

    public function toggle(string $key): RedirectResponse
    {
        $definition = PluginRegistry::get($key) ?? abort(404);

        $plugin = $this->find($key);
        $plugin->is_enabled = ! $plugin->is_enabled;
        $plugin->save();

        Plugin::forgetLoaded();
        ActivityLog::record('plugin', 'Switched '.($plugin->is_enabled ? 'on' : 'off').' "'.$definition['name'].'"');

        return back()->with('status', $definition['name'].($plugin->is_enabled ? ' is now ON.' : ' is now OFF.'));
    }

    private function find(string $key): Plugin
    {
        return Plugin::firstOrNew(['key' => $key], [
            'is_enabled' => false,
            'config' => PluginRegistry::defaults($key),
        ]);
    }
}
