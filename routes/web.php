<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\RecipeController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\IngredientController;
use App\Http\Controllers\ReviewController;

// Auth Routes
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.post');
});
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

// Public Read Routes
Route::get('/', [RecipeController::class, 'index'])->name('dashboard');
Route::get('/categories', [CategoryController::class, 'index'])->name('categories.index');
Route::get('/ingredients', [IngredientController::class, 'index'])->name('ingredients.index');
Route::get('/reviews', [ReviewController::class, 'index'])->name('reviews.index');

// Protected Write Routes (Must Login)
Route::middleware('auth')->group(function () {
    Route::get('/resep/create', [RecipeController::class, 'create'])->name('resep.create');
    Route::post('/resep', [RecipeController::class, 'store'])->name('resep.store');
    Route::get('/resep/{recipe}/edit', [RecipeController::class, 'edit'])->name('resep.edit');
    Route::put('/resep/{recipe}', [RecipeController::class, 'update'])->name('resep.update');
    Route::delete('/resep/{recipe}', [RecipeController::class, 'destroy'])->name('resep.destroy');

    Route::post('/categories', [CategoryController::class, 'store'])->name('categories.store');
    Route::delete('/categories/{category}', [CategoryController::class, 'destroy'])->name('categories.destroy');

    Route::post('/ingredients', [IngredientController::class, 'store'])->name('ingredients.store');
    Route::delete('/ingredients/{ingredient}', [IngredientController::class, 'destroy'])->name('ingredients.destroy');

    Route::post('/reviews', [ReviewController::class, 'store'])->name('reviews.store');
    Route::delete('/reviews/{review}', [ReviewController::class, 'destroy'])->name('reviews.destroy');
});

// Recipe Detail (placed after /resep/create so 'create' is not matched as {recipe})
Route::get('/resep/{recipe}', [RecipeController::class, 'show'])->name('resep.show');
