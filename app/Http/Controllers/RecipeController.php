<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Recipe;
use App\Models\Category;
use App\Models\Ingredient;
use App\Models\Review;
use Illuminate\Support\Str;

class RecipeController extends Controller
{
    public function index(Request $request)
    {
        $categoriesCount  = Category::count();
        $recipesCount     = Recipe::count();
        $ingredientsCount = Ingredient::count();
        $reviewsCount     = Review::count();

        $categories = Category::all();
        $selectedCategory = $request->query('category');

        $recipesQuery = Recipe::with(['category', 'user', 'ingredients'])->latest();
        if ($selectedCategory) {
            $recipesQuery->where('category_id', $selectedCategory);
        }
        $recentRecipes = $recipesQuery->get();

        return view('resep.index', compact(
            'categoriesCount',
            'recipesCount',
            'ingredientsCount',
            'reviewsCount',
            'categories',
            'selectedCategory',
            'recentRecipes'
        ));
    }

    public function show(Recipe $recipe)
    {
        $recipe->load(['category', 'user', 'ingredients', 'reviews.user']);
        return view('resep.show', compact('recipe'));
    }

    public function create()
    {
        $categories = Category::all();
        $ingredients = Ingredient::all();
        return view('resep.create', compact('categories', 'ingredients'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title'             => 'required|string|max:255',
            'category_id'       => 'required|exists:categories,id',
            'cook_time_minutes' => 'required|integer|min:1',
            'prep_time_minutes' => 'nullable|integer|min:0',
            'difficulty'        => 'required|in:easy,medium,hard',
            'description'       => 'required',
            'ingredients'       => 'nullable|array',
            'ingredients.*'     => 'exists:ingredients,id',
        ]);

        $recipe = Recipe::create([
            'user_id'           => Auth::id(),
            'category_id'       => $request->category_id,
            'title'             => $request->title,
            'slug'              => Str::slug($request->title) . '-' . time(),
            'description'       => $request->description,
            'prep_time_minutes' => $request->prep_time_minutes ?? 10,
            'cook_time_minutes' => $request->cook_time_minutes,
            'difficulty'        => $request->difficulty,
            'is_published'      => true,
        ]);

        if ($request->filled('ingredients')) {
            $attachData = [];
            foreach ($request->ingredients as $ingredientId) {
                $attachData[$ingredientId] = ['quantity' => 'secukupnya'];
            }
            $recipe->ingredients()->attach($attachData);
        }

        return redirect()->route('resep.show', $recipe->id)->with('success', 'Recipe successfully added!');
    }

    public function edit(Recipe $recipe)
    {
        abort_if($recipe->user_id !== Auth::id(), 403, 'Unauthorized: You can only edit your own recipes.');

        $categories = Category::all();
        $ingredients = Ingredient::all();
        $selectedIngredients = $recipe->ingredients()->pluck('ingredients.id')->toArray();

        return view('resep.edit', compact('recipe', 'categories', 'ingredients', 'selectedIngredients'));
    }

    public function update(Request $request, Recipe $recipe)
    {
        abort_if($recipe->user_id !== Auth::id(), 403, 'Unauthorized: You can only update your own recipes.');

        $request->validate([
            'title'             => 'required|string|max:255',
            'category_id'       => 'required|exists:categories,id',
            'cook_time_minutes' => 'required|integer|min:1',
            'difficulty'        => 'nullable|in:easy,medium,hard',
            'description'       => 'required',
            'ingredients'       => 'nullable|array',
            'ingredients.*'     => 'exists:ingredients,id',
        ]);

        $recipe->update([
            'category_id'       => $request->category_id,
            'title'             => $request->title,
            'slug'              => Str::slug($request->title) . '-' . $recipe->id,
            'description'       => $request->description,
            'cook_time_minutes' => $request->cook_time_minutes,
            'difficulty'        => $request->difficulty ?? $recipe->difficulty,
        ]);

        $syncData = [];
        if ($request->filled('ingredients')) {
            foreach ($request->ingredients as $ingredientId) {
                $syncData[$ingredientId] = ['quantity' => 'secukupnya'];
            }
        }
        $recipe->ingredients()->sync($syncData);

        return redirect()->route('resep.show', $recipe->id)->with('success', 'Recipe successfully updated!');
    }

    public function destroy(Recipe $recipe)
    {
        abort_if($recipe->user_id !== Auth::id(), 403, 'Unauthorized: You can only delete your own recipes.');

        $recipe->delete();
        return redirect()->route('dashboard')->with('success', 'Recipe successfully deleted!');
    }
}
