@props(['judul', 'data', 'kolom', 'tambah' => null, 'cari' => null])

<div class="card mb-4">
    <div class="card-header d-flex align-items-center">
        <h3 class="card-title me-auto">{{ $judul }}</h3>
        @if ($tambah)
            <a href="{{ $tambah }}" class="btn btn-sm btn-success"><i class="bi bi-plus-circle me-1"></i> Tambah Data</a>
        @endif
    </div>
    <div class="card-body table-responsive">
        @if ($cari)
            <form method="GET" role="search" class="input-group mb-3" style="max-width: 420px">
                <input type="search" name="cari" value="{{ request()->string('cari') }}" class="form-control" placeholder="{{ $cari }}" aria-label="{{ $cari }}" />
                <button type="submit" class="btn btn-primary"><i class="bi bi-search me-1"></i> Cari</button>
                @if (request()->filled('cari'))
                    <a href="{{ url()->current() }}" class="btn btn-outline-secondary">Reset</a>
                @endif
            </form>
        @endif
        <table {{ $attributes->class("table table-bordered align-middle") }}>
            <thead>
                <tr>
                    <th style="width: 10px">#</th>
                    @foreach ($kolom as $nama)
                        <th>{{ $nama }}</th>
                    @endforeach
                </tr>
            </thead>
            <tbody>
                {{ $slot }}
                @if ($data->isEmpty())
                    <tr>
                        <td colspan="{{ count($kolom) + 1 }}" class="text-center text-secondary">{{ $cari && request()->filled('cari') ? 'Data tidak ditemukan.' : 'Belum ada data.' }}</td>
                    </tr>
                @endif
            </tbody>
        </table>
        {{ $data->links() }}
    </div>
</div>
