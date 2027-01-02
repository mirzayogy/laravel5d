<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\PembayaranRequest;
use App\Http\Resources\PembayaranResource;
use App\Http\Resources\TagihanResource;
use App\Models\Tagihan;
use App\Services\TagihanService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;

class TagihanController extends Controller
{
    /**
     * Penghuni mendapat tagihannya sendiri, staf mendapat tagihan di kosnya.
     */
    public function index(Request $request): AnonymousResourceCollection
    {
        $saring = $request->validate(['status' => ['nullable', Rule::in(Tagihan::STATUS)]], $this->pesan);

        $semuaTagihan = Tagihan::untuk($request->user())
            ->with('sewa.kamar', 'pembayaran')
            ->where(array_filter($saring))
            ->orderByDesc('jatuh_tempo')
            ->orderByDesc('id')
            ->paginate(10)
            ->withQueryString();

        return TagihanResource::collection($semuaTagihan);
    }

    public function show(Tagihan $tagihan): TagihanResource
    {
        Gate::authorize('view', $tagihan);

        return new TagihanResource($tagihan->load('sewa.kamar', 'pembayaran'));
    }

    public function bayar(PembayaranRequest $request, Tagihan $tagihan, TagihanService $tagihanService): JsonResponse
    {
        $pembayaran = $tagihanService->bayar($tagihan, $request->validated(), $request->user());

        return (new PembayaranResource($pembayaran))->response()->setStatusCode(201);
    }
}
