<?php

namespace App\Http\Controllers;

use App\Models\Category;

class CategoryController extends Controller
{
    public function index()
    {
        $semua_kategori = Category::withCount('products')
            ->orderBy('name')
            ->get();

        return view('kategori.index', compact('semua_kategori'));
    }
}
