<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::latest()->get();
        $categories = Category::all();

        return view('admin.products.index', compact('products', 'categories'));
    }

    public function show($id)
    {
        $product = Product::findOrFail($id);
        return view('admin.products.show', compact('product'));
    }

    public function create(Request $request)
    {
        $categories = Category::all();
        return view('admin.products.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|numeric',
            'old_price' => 'nullable|numeric',
            'description' => 'nullable|string',
            'category_id' => 'nullable|exists:categories,id',
            'main_image' => 'nullable|image|mimes:jpg,jpeg,png|max:4096',
            'images.*' => 'nullable|image|mimes:jpg,jpeg,png|max:4096',
            'colors' => 'nullable|string',
            'capacities' => 'nullable|string',
        ]);

        // Status flags
        $data['is_new'] = $request->has('is_new');
        $data['is_bestseller'] = $request->has('is_bestseller');
        $data['is_featured'] = $request->has('is_featured');

        // Main Image
        if ($request->hasFile('main_image')) {
            $data['main_image'] = $request->file('main_image')->store('products', 'public');
        }

        // Additional Images
        $images = [];
        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $img) {
                $images[] = $img->store('products', 'public');
            }
        }
        $data['images'] = json_encode($images);

        // Colors & Capacities: from comma-separated string to JSON
        $data['colors'] = $request->colors ? json_encode(array_map('trim', explode(',', $request->colors))) : null;
        $data['capacities'] = $request->capacities ? json_encode(array_map('trim', explode(',', $request->capacities))) : null;

        Product::create($data);

        return redirect()->route('admin.products.index')
            ->with('success', '✅ Product added successfully');
    }

    public function edit(Product $product)
    {
        $categories = Category::all();

        // تحويل JSON للألوان والسعات لعرضها في input text
        $product->colors = $product->colors ? implode(',', json_decode($product->colors, true)) : '';
        $product->capacities = $product->capacities ? implode(',', json_decode($product->capacities, true)) : '';

        return view('admin.products.edit', compact('product', 'categories'));
    }

    public function update(Request $request, Product $product)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|numeric',
            'old_price' => 'nullable|numeric',
            'description' => 'nullable|string',
            'category_id' => 'nullable|exists:categories,id',
            'main_image' => 'nullable|image|mimes:jpg,jpeg,png|max:4096',
            'images.*' => 'nullable|image|mimes:jpg,jpeg,png|max:4096',
            'colors' => 'nullable|string',
            'capacities' => 'nullable|string',
        ]);

        // Status flags
        $data['is_new'] = $request->has('is_new');
        $data['is_bestseller'] = $request->has('is_bestseller');
        $data['is_featured'] = $request->has('is_featured');

        // Update Main Image
        if ($request->hasFile('main_image')) {
            if ($product->main_image) {
                Storage::disk('public')->delete($product->main_image);
            }
            $data['main_image'] = $request->file('main_image')->store('products', 'public');
        }

        // Update Additional Images
        $images = $product->images ? json_decode($product->images, true) : [];
        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $img) {
                $images[] = $img->store('products', 'public');
            }
        }
        $data['images'] = json_encode($images);

        // Colors & Capacities
        $data['colors'] = $request->colors ? json_encode(array_map('trim', explode(',', $request->colors))) : null;
        $data['capacities'] = $request->capacities ? json_encode(array_map('trim', explode(',', $request->capacities))) : null;

        $product->update($data);

        return redirect()->route('admin.products.index')
            ->with('success', '✏️ Product updated successfully');
    }

    public function destroy(Product $product)
    {
        if ($product->main_image) {
            Storage::disk('public')->delete($product->main_image);
        }

        if ($product->images) {
            foreach (json_decode($product->images, true) as $img) {
                Storage::disk('public')->delete($img);
            }
        }

        $product->delete();

        return redirect()->route('admin.products.index')
            ->with('success', '🗑️ Product deleted successfully');
    }
}
