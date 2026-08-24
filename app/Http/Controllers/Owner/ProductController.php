<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use App\Models\ProductImage;
use App\Models\StockLog;
use App\Services\ActivityLogger;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $products = Product::with('category')
            ->when($request->filled('q'), function ($query) use ($request) {
                $q = $request->string('q')->toString();
                $query->where('name', 'like', "%{$q}%");
            })
            ->latest()
            ->paginate(12)
            ->withQueryString();

        return view('owner.products.index', compact('products'));
    }

    public function create()
    {
        $categories = Category::where('is_active', true)->orderBy('name')->get();

        return view('owner.products.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        $data['slug'] = $this->uniqueSlug($data['slug'] ?? $data['name']);

        if ($request->filled('cropped_image')) {
            $data['image_path'] = $this->storeCroppedImage($request->cropped_image, $request->name);
        } elseif ($request->hasFile('image')) {
            $data['image_path'] = $this->storeImage($request);
        }

        $product = Product::create($data);

        if (! empty($data['image_path'])) {
            ProductImage::create([
                'product_id' => $product->id,
                'path' => $data['image_path'],
                'alt_text' => $product->name,
                'is_primary' => true,
            ]);
        }

        ActivityLogger::log('product.create', "Menambah produk {$product->name}.", ['product_id' => $product->id]);

        return redirect()->route('owner.products.index')->with('success', 'Produk berhasil ditambahkan.');
    }

    public function edit(Product $product)
    {
        $categories = Category::orderBy('name')->get();

        return view('owner.products.edit', compact('product', 'categories'));
    }

    public function update(Request $request, Product $product)
    {
        $data = $this->validated($request, $product);
        $oldStock = $product->stock;
        $data['slug'] = $this->uniqueSlug($data['slug'] ?? $data['name'], $product->id);

        if ($request->filled('cropped_image')) {
            $data['image_path'] = $this->storeCroppedImage($request->cropped_image, $request->name);
        } elseif ($request->hasFile('image')) {
            $data['image_path'] = $this->storeImage($request);
        }

        $product->update($data);

        if (! empty($data['image_path'])) {
            ProductImage::updateOrCreate(
                ['product_id' => $product->id, 'is_primary' => true],
                ['path' => $product->image_path, 'alt_text' => $product->name]
            );
        }

        if ($oldStock !== $product->stock) {
            StockLog::create([
                'product_id' => $product->id,
                'user_id' => Auth::id(),
                'type' => 'manual_adjustment',
                'quantity_before' => $oldStock,
                'quantity_change' => $product->stock - $oldStock,
                'quantity_after' => $product->stock,
                'notes' => 'Penyesuaian stok oleh owner.',
            ]);
        }

        ActivityLogger::log('product.update', "Mengubah produk {$product->name}.", ['product_id' => $product->id]);

        return redirect()->route('owner.products.index')->with('success', 'Produk berhasil diperbarui.');
    }

    public function destroy(Product $product)
    {
        $product->delete();
        ActivityLogger::log('product.delete', "Menghapus produk {$product->name}.", ['product_id' => $product->id]);

        return back()->with('success', 'Produk dihapus.');
    }

    public function toggle(Product $product)
    {
        $product->update(['is_active' => ! $product->is_active]);
        ActivityLogger::log('product.toggle', "Mengubah status produk {$product->name}.", ['product_id' => $product->id]);

        return back()->with('success', 'Status produk diperbarui.');
    }

    private function validated(Request $request, ?Product $product = null): array
    {
        return $request->validate([
            'category_id' => ['required', 'exists:categories,id'],
            'name' => ['required', 'string', 'max:160'],
            'slug' => ['nullable', 'string', 'max:180', Rule::unique('products', 'slug')->ignore($product?->id)],
            'description' => ['nullable', 'string', 'max:2000'],
            'price' => ['required', 'numeric', 'min:0'],
            'stock' => ['required', 'integer', 'min:0'],
            'is_active' => ['nullable', 'boolean'],
            'image' => ['nullable', 'file', 'mimes:jpg,jpeg,png', 'max:2048'],
            'cropped_image' => ['nullable', 'string'],
        ]) + ['is_active' => false];
    }

    private function storeImage(Request $request): string
    {
        
        $file = $request->file('image');
        $filename = Str::slug($request->name).'-'.now()->format('YmdHis').'-'.Str::random(8).'.'.$file->extension();

        return $file->storeAs('products', $filename, 'public');
        
    }

    private function storeCroppedImage(string $base64Image, string $name): string
    {
    $image = str_replace('data:image/jpeg;base64,', '', $base64Image);
    $image = str_replace('data:image/png;base64,', '', $image);
    $image = str_replace(' ', '+', $image);

    $filename = Str::slug($name).'-'.now()->format('YmdHis').'-'.Str::random(8).'.jpg';
    $path = 'products/'.$filename;

    Storage::disk('public')->put($path, base64_decode($image));

    return $path;
    }

    private function uniqueSlug(string $value, ?int $ignoreId = null): string
    {
        $base = Str::slug($value);
        $slug = $base;
        $counter = 2;

        while (Product::where('slug', $slug)->when($ignoreId, fn ($query) => $query->where('id', '!=', $ignoreId))->exists()) {
            $slug = "{$base}-{$counter}";
            $counter++;
        }

        return $slug;
    }
}
