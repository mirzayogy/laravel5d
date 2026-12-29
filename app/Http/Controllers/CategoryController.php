<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CategoryController extends Controller
{
    public function index()
    {
        $categories = Category::withCount('recipes')->latest()->get();
        return view('categories.index', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:100|unique:categories,name',
        ]);

        Category::create([
            'name' => $request->name,
            'slug' => Str::slug($request->name) . '-' . time(),
        ]);

        return redirect()->route('categories.index')->with('success', 'Category successfully added!');
    }

    public function destroy(Category $category)
    {
        if ($category->recipes()->count() > 0) {
            return redirect()->route('categories.index')->with('error', 'Cannot delete category that still has recipes.');
        }

        $category->delete();
        return redirect()->route('categories.index')->with('success', 'Category successfully deleted!');
    }
}
