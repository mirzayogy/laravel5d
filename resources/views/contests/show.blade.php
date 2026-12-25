@extends('layouts.app')

@section('title', $contest->name)

@section('breadcrumb')
    @include('layouts.components.content-header', [
        'title' => $contest->name,
        'parent' => ['Lomba', route('contests.index')],
    ])
@endsection

@section('content')
    @php($scoring = $contest->status === 'ongoing' && auth()->user()->isAdmin())
    <div class="col-12">
        @include('layouts.components.alert')
    </div>

    <div class="col-12 col-lg-4">
        <div class="card mb-4">
            <div class="card-header d-flex align-items-center">
                <h2 class="card-title me-auto">Data Lomba</h2>
                @include('contests.status')
            </div>
            <div class="card-body">
                <dl class="mb-0">
                    <dt>Penyelenggara</dt>
                    <dd>{{ $contest->organizer->name }}</dd>
                    <dt>Tempat</dt>
                    <dd>{{ $contest->venue }}, {{ $contest->city }}</dd>
                    <dt>Tanggal</dt>
                    <dd>{{ $contest->held_on->format('d-m-Y') }}</dd>
                    <dt>Juri Ketua</dt>
                    <dd>{{ $contest->chiefJudge->name ?? '-' }}</dd>
                    <dt>Biaya Pendaftaran</dt>
                    <dd class="mb-0">Rp {{ number_format($contest->registration_fee, 0, ',', '.') }}</dd>
                </dl>
            </div>
        </div>

        @if ($contest->status === 'upcoming')
            <div class="card mb-4">
                <div class="card-header">
                    <h2 class="card-title">Daftarkan Burung</h2>
                </div>
                <div class="card-body">
                    <form action="{{ route('contests.entries.store', $contest) }}" method="POST">
                        @csrf
                        <x-select name="bird_id" label="Burung" :options="$birdOptions" required />
                        <x-radio name="division" label="Kelas" :options="\App\Models\ContestEntry::DIVISIONS" />
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-plus-circle me-1" aria-hidden="true"></i> Daftarkan
                        </button>
                    </form>
                </div>
            </div>
        @endif
    </div>

    <div class="col-12 col-lg-8">
        <div class="card mb-4">
            <div class="card-header d-flex align-items-center">
                <h2 class="card-title me-auto">Peserta ({{ $birds->count() }})</h2>
                @if ($contest->status === 'finished')
                    <a href="{{ route('contests.report', $contest) }}" class="btn btn-sm btn-outline-danger" target="_blank">
                        <i class="bi bi-file-earmark-pdf me-1" aria-hidden="true"></i> Cetak Hasil
                    </a>
                @endif
            </div>
            <div class="card-body">
                @if ($scoring)
                    <form id="form-nilai" action="{{ route('contests.entries.update', $contest) }}" method="POST">
                        @csrf
                        @method('PUT')
                    </form>
                    <p class="text-secondary">Isi nilai 0 sampai 100. Peringkat dihitung otomatis saat disimpan.</p>
                @endif

                <div class="table-responsive">
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>No. Peserta</th>
                                <th>Burung</th>
                                <th>Spesies</th>
                                <th>Pemilik</th>
                                <th>Kelas</th>
                                @if ($contest->status === 'upcoming')
                                    <th style="width: 40px">Opsi</th>
                                @else
                                    <th>Nilai</th>
                                    <th>Peringkat</th>
                                @endif
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($birds as $bird)
                                <tr class="align-middle">
                                    <td>{{ $bird->entry->entry_number }}</td>
                                    <td>{{ $bird->name }}<br><small class="text-secondary text-nowrap">{{ $bird->ring_number }}</small></td>
                                    <td>{{ $bird->species->name }}</td>
                                    <td>{{ $bird->owner->name }}</td>
                                    <td>{{ \App\Models\ContestEntry::DIVISIONS[$bird->entry->division] }}</td>
                                    @if ($contest->status === 'upcoming')
                                        <td class="text-end">
                                            @if (auth()->user()->canManage($bird))
                                                <button type="button" class="btn btn-sm btn-outline-danger" data-bs-toggle="modal"
                                                    data-bs-target="#modal-hapus-{{ $bird->id }}" aria-label="Batalkan {{ $bird->name }}">
                                                    <i class="bi bi-trash" aria-hidden="true"></i>
                                                </button>
                                                @include('layouts.components.modal-hapus', [
                                                    'id' => $bird->id,
                                                    'name' => "{$bird->name} dari lomba ini",
                                                    'url' => route('contests.entries.destroy', [$contest, $bird]),
                                                ])
                                            @endif
                                        </td>
                                    @else
                                        <td>
                                            @if ($scoring)
                                                <input type="number" form="form-nilai" name="scores[{{ $bird->id }}]"
                                                    value="{{ old("scores.{$bird->id}", $bird->entry->total_score) }}" min="0" max="100"
                                                    step="0.01" style="min-width: 6rem" aria-label="Nilai {{ $bird->name }}"
                                                    class="form-control form-control-sm @error("scores.{$bird->id}") is-invalid @enderror" />
                                                @error("scores.{$bird->id}")
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            @else
                                                {{ $bird->entry->total_score ?? '-' }}
                                            @endif
                                        </td>
                                        <td>{{ $bird->entry->final_rank ?? '-' }}</td>
                                    @endif
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="text-center text-secondary">Belum ada peserta.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if ($scoring && $birds->isNotEmpty())
                    <div class="text-end">
                        <button type="submit" form="form-nilai" class="btn btn-primary">
                            <i class="bi bi-save me-1" aria-hidden="true"></i> Simpan Nilai
                        </button>
                    </div>
                @endif
            </div>
        </div>
    </div>
@endsection
