<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class CategoryController extends Controller
{
    public function index()
    {
        $categories = Category::withCount(['albums', 'videos'])->orderBy('name')->get();

        return view('admin.categories.index', compact('categories'));
    }

    public function store(Request $request)
    {
        $data = $request->validate(['name' => ['required', 'string', 'max:80', 'unique:categories,name']]);
        Category::create($data + ['slug' => Category::makeSlug($data['name'])]);

        return back()->with('success', 'Kategori ditambahkan.');
    }

    public function update(Request $request, Category $category)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:80', Rule::unique('categories', 'name')->ignore($category->id)],
        ]);
        $category->update($data + ['slug' => Category::makeSlug($data['name'], $category->id)]);

        return back()->with('success', 'Kategori diperbarui.');
    }

    public function destroy(Category $category)
    {
        if ($category->albums()->exists()) {
            return back()->withErrors(['category' => 'Kategori masih dipakai oleh album. Pindahkan album terlebih dahulu.']);
        }
        $category->delete();

        return back()->with('success', 'Kategori dihapus.');
    }
}
