<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ProductController extends Controller
{
    public function index()
    {
        return ['products' => Product::with('category')->orderBy('name')->get(), 'categories' => Category::orderBy('sort')->get()];
    }

    public function store(Request $request)
    {
        $product = Product::create($this->data($request));

        return response()->json($product->load('category'), 201);
    }

    public function update(Request $request, Product $product)
    {
        $product->update($this->data($request, $product));

        return $product->load('category');
    }

    public function destroy(Product $product)
    {
        $product->delete();

        return response()->noContent();
    }

    private function data(Request $request, ?Product $product = null): array
    {
        $data = $request->validate([
            'category_id' => 'required|exists:categories,id',
            'name' => 'required|string|max:120',
            'description' => 'nullable|string|max:500',
            'price' => 'required|numeric|min:0|max:99999',
            'is_active' => 'nullable|boolean',
            'image' => 'nullable|image|max:3072',
        ]);

        $data['is_active'] = $request->boolean('is_active', true);
        unset($data['image']);

        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $name = Str::random(12).'.'.$file->extension();
            $file->move(public_path('uploads/products'), $name);
            $data['image'] = 'uploads/products/'.$name;
        }

        return $data;
    }
}
