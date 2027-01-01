<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Menu;
use App\Models\Merchant;
use App\Models\Tag;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;

class MenuController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();
        $menus = Menu::with(['merchant', 'category', 'tags'])
            ->when($user->isMerchant(), fn ($q) => $q->whereHas('merchant', fn ($m) => $m->where('user_id', $user->id)))
            ->orderBy('name')
            ->get();

        return view('admin.menus.index', compact('menus'));
    }

    public function create(Request $request)
    {
        Gate::authorize('create', Menu::class);

        $user = $request->user();
        $merchants = Merchant::when($user->isMerchant(), fn ($q) => $q->where('user_id', $user->id))
            ->orderBy('store_name')
            ->get();
        $categories = Category::orderBy('name')->get();
        $tags = Tag::orderBy('name')->get();

        return view('admin.menus.form', compact('merchants', 'categories', 'tags'));
    }

    public function store(Request $request)
    {
        Gate::authorize('create', Menu::class);

        $validated = $request->validate([
            'merchant_id' => 'required|exists:merchants,id',
            'category_id' => 'required|exists:categories,id',
            'name' => 'required|string|max:255',
            'slug' => 'required|string|max:255|unique:menus',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'is_available' => 'boolean',
            'preparation_time_minutes' => 'nullable|integer|min:1',
            'tags' => 'nullable|array',
        ]);

        if ($request->user()->isMerchant()) {
            $merchant = Merchant::findOrFail($validated['merchant_id']);
            Gate::authorize('update', $merchant);
        }

        $validated['is_available'] = $request->boolean('is_available');

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('menus', 'public');
        }

        $menu = Menu::create($validated);
        if ($request->has('tags')) {
            $menu->tags()->sync($request->tags);
        }

        return redirect()->route('admin.menus.index')->with('success', 'Menu created successfully!');
    }

    public function edit(Request $request, Menu $menu)
    {
        Gate::authorize('update', $menu);

        $user = $request->user();
        $merchants = Merchant::when($user->isMerchant(), fn ($q) => $q->where('user_id', $user->id))
            ->orderBy('store_name')
            ->get();
        $categories = Category::orderBy('name')->get();
        $tags = Tag::orderBy('name')->get();
        $menu->load('tags');

        return view('admin.menus.form', compact('menu', 'merchants', 'categories', 'tags'));
    }

    public function update(Request $request, Menu $menu)
    {
        Gate::authorize('update', $menu);

        $validated = $request->validate([
            'merchant_id' => 'required|exists:merchants,id',
            'category_id' => 'required|exists:categories,id',
            'name' => 'required|string|max:255',
            'slug' => 'required|string|max:255|unique:menus,slug,' . $menu->id,
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'remove_image' => 'nullable|boolean',
            'is_available' => 'boolean',
            'preparation_time_minutes' => 'nullable|integer|min:1',
            'tags' => 'nullable|array',
        ]);

        $validated['is_available'] = $request->boolean('is_available');

        if ($request->boolean('remove_image') && $menu->image) {
            Storage::disk('public')->delete($menu->image);
            $validated['image'] = null;
        }

        if ($request->hasFile('image')) {
            if ($menu->image) {
                Storage::disk('public')->delete($menu->image);
            }
            $validated['image'] = $request->file('image')->store('menus', 'public');
        }

        unset($validated['remove_image']);
        $menu->update($validated);
        $menu->tags()->sync($request->tags ?? []);

        return redirect()->route('admin.menus.index')->with('success', 'Menu updated successfully!');
    }

    public function destroy(Menu $menu)
    {
        Gate::authorize('delete', $menu);

        if ($menu->orderItems()->exists()) {
            return redirect()->route('admin.menus.index')
                ->with('error', "Cannot delete '{$menu->name}' because it is already referenced by existing orders.");
        }

        if ($menu->image) {
            Storage::disk('public')->delete($menu->image);
        }
        $menu->tags()->detach();
        $menu->delete();

        return redirect()->route('admin.menus.index')->with('success', 'Menu deleted successfully!');
    }
}
