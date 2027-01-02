@props(['judul', 'data', 'kolom', 'tambah' => null])

<div class="card mb-4">
    <div class="card-header d-flex align-items-center">
        <h3 class="card-title me-auto">{{ $judul }}</h3>
        @if ($tambah)
            <a href="{{ $tambah }}" class="btn btn-sm btn-success"><i class="bi bi-plus-circle me-1"></i> Tambah Data</a>
        @endif
    </div>
    <div class="card-body table-responsive">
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
                        <td colspan="{{ count($kolom) + 1 }}" class="text-center text-secondary">Belum ada data.</td>
                    </tr>
                @endif
            </tbody>
        </table>
        {{ $data->links() }}
    </div>
</div>
