<?php

namespace App\Http\Controllers;

use App\Models\BahanBaku;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BahanBakuController extends Controller
{
    public function index(Request $request)
    {
        $search = trim((string) $request->query('q'));
        $menipis = $request->query('menipis') === '1';

        $bahans = BahanBaku::withCount('mutasis')
            ->when($search !== '', function ($q) use ($search) {
                $q->where('kode_bahan', 'like', "%{$search}%")
                    ->orWhere('nama', 'like', "%{$search}%")
                    ->orWhere('pemasok', 'like', "%{$search}%");
            })
            ->when($menipis, fn ($q) => $q->whereColumn('stok', '<=', 'stok_minimum'))
            ->orderBy('nama')
            ->paginate(10)
            ->withQueryString();

        $jumlahMenipis = BahanBaku::whereColumn('stok', '<=', 'stok_minimum')->count();

        return view('bahan.index', compact('bahans', 'search', 'menipis', 'jumlahMenipis'));
    }

    public function create()
    {
        return view('bahan.create');
    }

    public function store(Request $request)
    {
        $data = $this->validateBahan($request);
        $bahan = BahanBaku::create($data);

        return redirect()->route('bahan.show', $bahan)
            ->with('success', 'Bahan baku berhasil ditambahkan.');
    }

    public function show(BahanBaku $bahan)
    {
        $bahan->load([
            'mutasis' => fn ($q) => $q->with('user')->latest('tgl_mutasi')->latest('id'),
        ]);

        return view('bahan.show', compact('bahan'));
    }

    public function edit(BahanBaku $bahan)
    {
        return view('bahan.edit', compact('bahan'));
    }

    public function update(Request $request, BahanBaku $bahan)
    {
        $data = $this->validateBahan($request, $bahan->id);
        unset($data['stok']);
        $bahan->update($data);

        return redirect()->route('bahan.index')
            ->with('success', 'Data bahan baku berhasil diperbarui.');
    }

    public function destroy(BahanBaku $bahan)
    {
        if ($bahan->mutasis()->exists()) {
            return back()->with('error', 'Bahan baku tidak dapat dihapus karena sudah memiliki riwayat mutasi.');
        }

        $bahan->delete();

        return redirect()->route('bahan.index')
            ->with('success', 'Bahan baku berhasil dihapus.');
    }

    public function catatMutasi(Request $request, BahanBaku $bahan)
    {
        $data = $request->validate([
            'jenis' => ['required', 'in:masuk,keluar'],
            'jumlah' => ['required', 'numeric', 'min:0.01'],
            'tgl_mutasi' => ['required', 'date'],
            'keterangan' => ['nullable', 'string', 'max:255'],
        ], [
            'jenis.required' => 'Jenis mutasi wajib dipilih.',
            'jumlah.required' => 'Jumlah mutasi wajib diisi.',
            'jumlah.min' => 'Jumlah mutasi harus lebih dari nol.',
        ]);

        $error = DB::transaction(function () use ($request, $bahan, $data) {
            $locked = BahanBaku::whereKey($bahan->id)->lockForUpdate()->firstOrFail();
            $jumlah = (float) $data['jumlah'];

            if ($data['jenis'] === 'keluar' && $jumlah > (float) $locked->stok) {
                return 'Stok tidak mencukupi untuk pengeluaran sebesar ' . $jumlah . ' ' . $locked->satuan . '.';
            }

            $locked->mutasis()->create([
                'user_id' => $request->user()->id,
                'jenis' => $data['jenis'],
                'jumlah' => $jumlah,
                'tgl_mutasi' => $data['tgl_mutasi'],
                'keterangan' => $data['keterangan'] ?? null,
            ]);

            if ($data['jenis'] === 'masuk') {
                $locked->increment('stok', $jumlah);
            } else {
                $locked->decrement('stok', $jumlah);
            }

            return null;
        });

        if ($error) {
            return back()->withInput()->withErrors(['jumlah' => $error]);
        }

        return back()->with('success', 'Mutasi stok berhasil dicatat.');
    }

    /**
     * @return array<string, mixed>
     */
    private function validateBahan(Request $request, ?int $ignoreId = null): array
    {
        $uniqueKode = 'unique:bahan_bakus,kode_bahan' . ($ignoreId ? ',' . $ignoreId : '');

        $rules = [
            'kode_bahan' => ['required', 'string', 'max:20', $uniqueKode],
            'nama' => ['required', 'string', 'max:100'],
            'satuan' => ['required', 'in:liter,kg,pcs,pack'],
            'stok_minimum' => ['required', 'numeric', 'min:0'],
            'harga_beli' => ['required', 'numeric', 'min:0'],
            'pemasok' => ['nullable', 'string', 'max:100'],
        ];

        if (! $ignoreId) {
            $rules['stok'] = ['required', 'numeric', 'min:0'];
        }

        return $request->validate($rules, [
            'kode_bahan.required' => 'Kode bahan wajib diisi.',
            'kode_bahan.unique' => 'Kode bahan sudah digunakan.',
            'nama.required' => 'Nama bahan wajib diisi.',
        ]);
    }
}
