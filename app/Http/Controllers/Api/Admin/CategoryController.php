<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function index()
    {
        return Category::withCount('products')->orderBy('sort')->get();
    }

    public function store(Request $request)
    {
        return response()->json(Category::create($this->data($request)), 201);
    }

    public function update(Request $request, Category $category)
    {
        $category->update($this->data($request));

        return $category;
    }

    public function destroy(Category $category)
    {
        abort_if($category->products()->exists(), 422, 'This category still has dishes. Move or delete them first.');
        $category->delete();

        return response()->noContent();
    }

    private function data(Request $request): array
    {
        $data = $request->validate(['name' => 'required|string|max:80', 'sort' => 'nullable|integer|min:0|max:9999']);
        $data['sort'] = $data['sort'] ?? 0;

        return $data;
    }
}
