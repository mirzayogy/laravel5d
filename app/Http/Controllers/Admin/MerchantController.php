<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Merchant;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;

class MerchantController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();
        $merchants = Merchant::with('owner')
            ->withCount('menus')
            ->when($user->isMerchant(), fn ($q) => $q->where('user_id', $user->id))
            ->orderBy('store_name')
            ->get();

        return view('admin.merchants.index', compact('merchants'));
    }

    public function create()
    {
        Gate::authorize('create', Merchant::class);

        $users = User::orderBy('name')->get();
        return view('admin.merchants.form', compact('users'));
    }

    public function store(Request $request)
    {
        Gate::authorize('create', Merchant::class);
        $validated = $request->validate([
            'user_id' => 'required|exists:users,id',
            'store_name' => 'required|string|max:255',
            'slug' => 'required|string|max:255|unique:merchants',
            'description' => 'nullable|string',
            'address' => 'required|string',
            'phone_number' => 'required|string|max:20',
            'banner_image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'is_open' => 'boolean',
            'rating' => 'nullable|numeric|min:0|max:5',
        ]);

        $validated['is_open'] = $request->boolean('is_open');

        if ($request->hasFile('banner_image')) {
            $validated['banner_image'] = $request->file('banner_image')->store('merchants', 'public');
        }

        Merchant::create($validated);

        return redirect()->route('admin.merchants.index')->with('success', 'Merchant created successfully!');
    }

    public function edit(Merchant $merchant)
    {
        Gate::authorize('update', $merchant);

        $users = User::orderBy('name')->get();
        return view('admin.merchants.form', compact('merchant', 'users'));
    }

    public function update(Request $request, Merchant $merchant)
    {
        Gate::authorize('update', $merchant);

        $validated = $request->validate([
            'user_id' => 'required|exists:users,id',
            'store_name' => 'required|string|max:255',
            'slug' => 'required|string|max:255|unique:merchants,slug,' . $merchant->id,
            'description' => 'nullable|string',
            'address' => 'required|string',
            'phone_number' => 'required|string|max:20',
            'banner_image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'remove_banner' => 'nullable|boolean',
            'is_open' => 'boolean',
            'rating' => 'nullable|numeric|min:0|max:5',
        ]);

        $validated['is_open'] = $request->boolean('is_open');

        if ($request->boolean('remove_banner') && $merchant->banner_image) {
            Storage::disk('public')->delete($merchant->banner_image);
            $validated['banner_image'] = null;
        }

        if ($request->hasFile('banner_image')) {
            if ($merchant->banner_image) {
                Storage::disk('public')->delete($merchant->banner_image);
            }
            $validated['banner_image'] = $request->file('banner_image')->store('merchants', 'public');
        }

        unset($validated['remove_banner']);
        $merchant->update($validated);

        return redirect()->route('admin.merchants.index')->with('success', 'Merchant updated successfully!');
    }

    public function destroy(Merchant $merchant)
    {
        Gate::authorize('delete', $merchant);

        if ($merchant->banner_image) {
            Storage::disk('public')->delete($merchant->banner_image);
        }
        $merchant->delete();

        return redirect()->route('admin.merchants.index')->with('success', 'Merchant deleted successfully!');
    }
}
