<?php

namespace App\Http\Controllers;

use App\Models\Ingredient;
use Illuminate\Http\Request;

class IngredientController extends Controller
{
    public function index()
    {
        $ingredients = Ingredient::withCount('recipes')->latest()->get();
        return view('ingredients.index', compact('ingredients'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:100|unique:ingredients,name',
        ]);

        Ingredient::create([
            'name' => $request->name,
        ]);

        return redirect()->route('ingredients.index')->with('success', 'Ingredient successfully added!');
    }

    public function destroy(Ingredient $ingredient)
    {
        $ingredient->delete();
        return redirect()->route('ingredients.index')->with('success', 'Ingredient successfully deleted!');
    }
}
