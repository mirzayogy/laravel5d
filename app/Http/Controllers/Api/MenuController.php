<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\MenuResource;
use App\Models\Menu;
use Illuminate\Http\Request;

class MenuController extends Controller
{
    public function index(Request $request)
    {
        $menus = Menu::with(['merchant', 'category', 'tags'])
            ->search($request->input('search'))
            ->when($request->filled('category_id'), fn ($q) => $q->where('category_id', $request->integer('category_id')))
            ->when($request->filled('merchant_id'), fn ($q) => $q->where('merchant_id', $request->integer('merchant_id')))
            ->when($request->boolean('available_only'), fn ($q) => $q->available())
            ->orderBy('name')
            ->paginate($request->integer('per_page', 10));

        return MenuResource::collection($menus);
    }

    public function show(Menu $menu): MenuResource
    {
        $menu->load(['merchant', 'category', 'tags']);

        return new MenuResource($menu);
    }
}
