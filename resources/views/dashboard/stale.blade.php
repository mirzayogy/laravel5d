@use('App\Support\Format')
@php
    $items = $stale['items'] ?? [];
    $tampil = array_slice($items, 0, 10);
@endphp

<div class="col-12">
    <div class="card mb-4 {{ count($items) > 0 ? 'card-warning card-outline' : '' }}">
        <div class="card-header d-flex flex-wrap align-items-center gap-2">
            <h3 class="card-title me-auto">
                <i class="bi bi-exclamation-triangle me-1" aria-hidden="true"></i> Perlu Perhatian
            </h3>
            @if ($stale)
                <small class="text-secondary">
                    Dicek otomatis {{ Format::tanggalWaktu($stale['checked_at']) }}
                    &middot; Diterima &gt; {{ $stale['accepted_days'] }} hari,
                    Diproses &gt; {{ $stale['processing_days'] }} hari
                </small>
            @endif
        </div>

        @if (! $stale)
            <div class="card-body text-center text-secondary">
                Belum ada hasil pengecekan. Scheduler belum pernah berjalan.
            </div>
        @elseif (count($items) === 0)
            <div class="card-body text-center text-secondary">Tidak ada pengaduan yang menggantung.</div>
        @else
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-sm table-striped mb-0">
                        <thead>
                            <tr>
                                <th>Kode</th>
                                <th>Judul</th>
                                <th>Status</th>
                                <th>Menggantung</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($tampil as $item)
                                <tr class="align-middle">
                                    <td>{{ $item['ticket_code'] }}</td>
                                    <td>
                                        <a href="{{ route('complaints.show', $item['id']) }}">{{ Str::limit($item['title'], 40) }}</a>
                                    </td>
                                    <td>
                                        <span class="badge text-bg-{{ Format::statusClass($item['status']) }}">
                                            {{ Format::statusLabel($item['status']) }}
                                        </span>
                                    </td>
                                    <td>{{ $item['days'] }} hari</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
            @if (count($items) > count($tampil))
                <div class="card-footer text-secondary small">
                    dan {{ count($items) - count($tampil) }} pengaduan lainnya.
                </div>
            @endif
        @endif
    </div>
</div>