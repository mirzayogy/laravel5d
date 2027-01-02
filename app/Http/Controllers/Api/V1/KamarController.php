<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\KamarRequest;
use App\Http\Resources\KamarResource;
use App\Models\Kamar;
use App\Services\KamarService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;

class KamarController extends Controller
{
    public function __construct(private KamarService $kamarService) {}

    /**
     * Daftar kamar, dapat disaring: ?status=kosong&kos_id=1
     */
    public function index(Request $request): AnonymousResourceCollection
    {
        $saring = $request->validate([
            'status' => ['nullable', Rule::in(Kamar::STATUS)],
            'kos_id' => ['nullable', 'integer'],
        ], $this->pesan);

        $semuaKamar = Kamar::untuk($request->user())
            ->with('kos', 'tipeKamar', 'fasilitas')
            ->where(array_filter($saring))
            ->orderBy('kos_id')
            ->orderBy('nomor_kamar')
            ->paginate(10)
            ->withQueryString();

        return KamarResource::collection($semuaKamar);
    }

    public function store(KamarRequest $request): JsonResponse
    {
        $kamar = new Kamar;
        $this->kamarService->simpan($kamar, $request->validated());

        return $this->resource($kamar)->response()->setStatusCode(201);
    }

    public function show(Kamar $kamar): KamarResource
    {
        Gate::authorize('view', $kamar);

        return $this->resource($kamar);
    }

    public function update(KamarRequest $request, Kamar $kamar): KamarResource
    {
        $this->kamarService->simpan($kamar, $request->validated());

        return $this->resource($kamar);
    }

    public function destroy(Kamar $kamar): Response
    {
        Gate::authorize('delete', $kamar);

        abort_if($kamar->sewa()->exists() || $kamar->booking()->exists() || $kamar->keluhan()->exists() || $kamar->meterUtilitas()->exists(), 409, 'Kamar tidak dapat dihapus karena masih dipakai data lain.');

        $kamar->delete();

        return response()->noContent();
    }

    private function resource(Kamar $kamar): KamarResource
    {
        return new KamarResource($kamar->load('kos', 'tipeKamar', 'fasilitas'));
    }
}
