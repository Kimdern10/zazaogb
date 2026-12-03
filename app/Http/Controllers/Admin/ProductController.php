<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Support\ImageOptimizer;
use App\Support\RichText;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function index(): View
    {
        return view('admin.products.index', [
            'products' => Product::orderBy('sort_order')->orderBy('name')->get(),
        ]);
    }

    public function create(): View
    {
        return view('admin.products.form', [
            'product' => new Product(['is_published' => true, 'sort_order' => Product::max('sort_order') + 1]),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $product = new Product;
        $this->save($request, $product);

        return redirect()->route('admin.products.index')->with('status', "{$product->name} was added.");
    }

    public function edit(Product $product): View
    {
        return view('admin.products.form', ['product' => $product]);
    }

    public function update(Request $request, Product $product): RedirectResponse
    {
        $this->save($request, $product);

        return redirect()->route('admin.products.index')->with('status', "{$product->name} was updated.");
    }

    public function destroy(Product $product): RedirectResponse
    {
        $product->delete();

        return redirect()->route('admin.products.index')->with('status', "{$product->name} was moved to the Trash.");
    }

    private function save(Request $request, Product $product): void
    {
        $request->merge(['slug' => Str::slug($request->input('slug') ?: $request->input('name', ''))]);

        $data = $request->validate([
            'name' => ['required', 'string', 'max:160'],
            'slug' => ['required', 'alpha_dash', 'max:180', Rule::unique('products', 'slug')->ignore($product->id)],
            'category' => ['nullable', Rule::in(array_keys(Product::categories()))],
            'summary' => ['nullable', 'string', 'max:300'],
            'description' => ['nullable', 'string', 'max:100000'],
            'characteristics' => ['nullable', 'string', 'max:2000'],
            'applications' => ['nullable', 'string', 'max:2000'],
            'sourcing' => ['nullable', 'string', 'max:5000'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:9999'],
            'image' => ['nullable', 'image', 'max:5120'],
            'spec_sheet' => ['nullable', 'file', 'mimes:pdf', 'max:20480'],
        ], [
            'spec_sheet.mimes' => 'The spec sheet must be a PDF file.',
            'spec_sheet.max' => 'The spec sheet must be 20 MB or smaller.',
        ]);

        $data['sort_order'] = (int) ($data['sort_order'] ?? 0);
        $data['is_published'] = $request->boolean('is_published');
        unset($data['image'], $data['spec_sheet']);
        $data['description'] = RichText::clean($data['description'] ?? null);

        if ($request->boolean('remove_image')) {
            static::deleteImage($product->image);
            $data['image'] = null;
        }

        if ($request->hasFile('image')) {
            $saved = ImageOptimizer::store($request->file('image'), 'uploads/products', $data['slug'].'-'.time());
            static::deleteImage($product->image);
            $data['image'] = $saved;
        }

        if ($request->boolean('remove_spec_sheet')) {
            static::deleteImage($product->spec_sheet);
            $data['spec_sheet'] = null;
        }

        if ($request->hasFile('spec_sheet')) {
            $pdf = $request->file('spec_sheet');
            $name = $data['slug'].'-spec-sheet-'.time().'.pdf';
            File::ensureDirectoryExists(public_path('uploads/spec-sheets'));
            $pdf->move(public_path('uploads/spec-sheets'), $name);
            static::deleteImage($product->spec_sheet);
            $data['spec_sheet'] = 'uploads/spec-sheets/'.$name;
        }

        $product->fill($data)->save();
    }

    /**
     * Only delete images that were uploaded through the admin panel.
     */
    public static function deleteImage(?string $path): void
    {
        if ($path && Str::startsWith($path, 'uploads/') && File::exists(public_path($path))) {
            File::delete(public_path($path));
        }
    }
}
