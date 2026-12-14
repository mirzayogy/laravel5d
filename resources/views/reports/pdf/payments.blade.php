@use('App\Support\Label')
<page>
<style>
h1{font-size:16pt;margin:0 0 4px 0} p{font-size:9pt;margin:0 0 8px 0}
table{border-collapse:collapse;width:100%} th,td{border:1px solid #999;padding:4px;font-size:8pt} th{background:#e9ecef}
</style>
<h1>Laporan Pembayaran</h1>
<p>Jatuh tempo {{ $start->locale('id')->translatedFormat('F Y') }} &middot; {{ $property?->name ?? 'Semua kos' }} &middot; dicetak {{ now('Asia/Makassar')->format('d/m/Y H:i') }}</p>
<table>
    <tr><th style="width:5%">No</th><th style="width:20%">Penghuni</th><th style="width:19%">Kamar</th><th style="width:12%">Jenis</th><th style="width:15%">Jumlah</th><th style="width:12%">Jatuh Tempo</th><th style="width:17%">Status</th></tr>
    @forelse ($rows as $i => $p)
        <tr>
            <td>{{ $i + 1 }}</td><td>{{ $p->booking->tenant->name }}</td>
            <td>{{ $p->booking->room->property->name }} / {{ $p->booking->room->room_number }}</td>
            <td>{{ Label::text('payment_type', $p->type) }}</td>
            <td style="text-align:right">{{ Label::rupiah($p->amount) }}</td>
            <td>{{ Label::date($p->due_date) }}</td>
            <td>{{ Label::text('payment_status', $p->status) }}</td>
        </tr>
    @empty
        <tr><td colspan="7" style="text-align:center">Tidak ada data.</td></tr>
    @endforelse
</table>
<p style="margin-top:8px">Lunas: {{ Label::rupiah($rows->where('status', 'paid')->whereIn('type', ['rent','late_fee'])->sum('amount')) }} (sewa + denda) &middot; Belum lunas: {{ Label::rupiah($rows->whereIn('status', ['unpaid','overdue','waiting_verification'])->sum('amount')) }}</p>
</page>
