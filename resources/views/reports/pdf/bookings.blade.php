@use('App\Support\Label')
<page>
<style>
h1{font-size:16pt;margin:0 0 4px 0} p{font-size:9pt;margin:0 0 8px 0}
table{border-collapse:collapse;width:100%} th,td{border:1px solid #999;padding:4px;font-size:8pt} th{background:#e9ecef}
</style>
<h1>Laporan Booking</h1>
<p>Periode {{ $start->locale('id')->translatedFormat('F Y') }} &middot; {{ $property?->name ?? 'Semua kos' }} &middot; dicetak {{ now('Asia/Makassar')->format('d/m/Y H:i') }}</p>
<table>
    <tr><th style="width:6%">No</th><th style="width:15%">Kode</th><th style="width:19%">Penghuni</th><th style="width:19%">Kamar</th><th style="width:11%">Mulai</th><th style="width:11%">Selesai</th><th style="width:19%">Status</th></tr>
    @forelse ($rows as $i => $b)
        <tr>
            <td>{{ $i + 1 }}</td><td>{{ $b->code }}</td><td>{{ $b->tenant->name }}</td>
            <td>{{ $b->room->property->name }} / {{ $b->room->room_number }}</td>
            <td>{{ Label::date($b->start_date) }}</td><td>{{ Label::date($b->end_date) }}</td>
            <td>{{ Label::text('booking_status', $b->status) }}</td>
        </tr>
    @empty
        <tr><td colspan="7" style="text-align:center">Tidak ada data.</td></tr>
    @endforelse
</table>
<p style="margin-top:8px">Total booking: {{ $rows->count() }}</p>
</page>
