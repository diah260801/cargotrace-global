<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\ProductCategory;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Illuminate\View\View;

class OperatorProductController extends Controller
{
    public function index(): View
    {
        abort_unless(Auth::user()->isStaff(), 403);
        $products = Product::with('category')->latest()->paginate(15);
        $categories = ProductCategory::orderBy('name')->get();

        return view('operator.products.index', compact('products', 'categories'));
    }

    public function store(Request $request): RedirectResponse
    {
        abort_unless(Auth::user()->isStaff(), 403);

        $validated = $request->validate([
            'category_id' => ['required', 'exists:product_categories,id'],
            'name' => ['required', 'string', 'max:255'],
            'sku' => ['required', 'string', 'max:40', 'unique:products,sku'],
            'description' => ['required', 'string', 'max:2000'],
            'price' => ['required', 'numeric', 'min:100'],
            'stock' => ['required', 'integer', 'min:0'],
            'unit' => ['required', 'string', 'max:30'],
            'origin_region' => ['nullable', 'string', 'max:100'],
            'image' => ['nullable', 'image', 'max:2048'],
        ]);

        $imagePath = 'assets/images/products/kopi-gayo-bubuk.svg';
        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $filename = time() . '_' . Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME)) . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('assets/images/products/uploads'), $filename);
            $imagePath = 'assets/images/products/uploads/' . $filename;
        }

        Product::create([
            'category_id' => $validated['category_id'],
            'name' => $validated['name'],
            'slug' => Str::slug($validated['name']) . '-' . strtolower(Str::random(4)),
            'sku' => $validated['sku'],
            'description' => $validated['description'],
            'price' => $validated['price'],
            'stock' => $validated['stock'],
            'unit' => $validated['unit'],
            'origin_region' => $validated['origin_region'] ?? null,
            'image_path' => $imagePath,
            'is_active' => true,
        ]);

        return redirect()->route('operator.products.index')->with('success', 'Produk berhasil ditambahkan ke katalog.');
    }

    public function update(Request $request, Product $product): RedirectResponse
    {
        abort_unless(Auth::user()->isStaff(), 403);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'price' => ['required', 'numeric', 'min:100'],
            'stock' => ['required', 'integer', 'min:0'],
            'unit' => ['required', 'string', 'max:30'],
            'is_active' => ['nullable', 'boolean'],
            'image' => ['nullable', 'image', 'max:2048'],
        ]);

        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $filename = time() . '_' . Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME)) . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('assets/images/products/uploads'), $filename);
            $product->image_path = 'assets/images/products/uploads/' . $filename;
        }

        $product->name = $validated['name'];
        $product->price = $validated['price'];
        $product->stock = $validated['stock'];
        $product->unit = $validated['unit'];
        $product->is_active = $request->boolean('is_active');
        $product->save();

        return back()->with('success', "Produk {$product->name} berhasil diperbarui.");
    }

    public function destroy(Product $product): RedirectResponse
    {
        abort_unless(Auth::user()->isStaff(), 403);
        $product->delete();

        return back()->with('success', 'Produk dihapus dari katalog.');
    }
}
