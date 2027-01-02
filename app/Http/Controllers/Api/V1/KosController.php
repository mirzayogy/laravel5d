<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\KosResource;
use App\Models\Kos;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Support\Facades\Gate;

class KosController extends Controller
{
    public function index(Request $request): AnonymousResourceCollection
    {
        return KosResource::collection(Kos::untuk($request->user())->withCount('kamar')->orderBy('nama_kos')->paginate(10));
    }

    public function show(Kos $kos): KosResource
    {
        Gate::authorize('view', $kos);

        return new KosResource($kos->loadCount('kamar'));
    }
}
