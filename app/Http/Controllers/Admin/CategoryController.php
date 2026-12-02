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
        return view('admin.simple', [
            'title' => 'Kategori',
            'base' => 'admin.categories',
            'items' => Category::withCount('albums')->orderBy('name')->get(),
            'countLabel' => 'album',
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate(['name' => ['required', 'string', 'max:80', 'unique:categories,name']]);
        Category::create($data);

        return back()->with('success', 'Kategori ditambahkan.');
    }

    public function update(Request $request, Category $category)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:80', Rule::unique('categories', 'name')->ignore($category->id)],
        ]);
        $category->update($data);

        return back()->with('success', 'Kategori disimpan.');
    }

    public function destroy(Category $category)
    {
        $category->delete(); // album terkait menjadi "tanpa kategori"

        return back()->with('success', 'Kategori dihapus.');
    }
}
