@use('App\Support\Label')
<page>
<style>
h1{font-size:16pt;margin:0 0 4px 0} p{font-size:9pt;margin:0 0 8px 0}
table{border-collapse:collapse;width:100%} th,td{border:1px solid #999;padding:4px;font-size:8pt} th{background:#e9ecef}
</style>
<h1>Ringkasan Pendapatan</h1>
<p>Dibayar pada {{ $start->locale('id')->translatedFormat('F Y') }} &middot; {{ $property?->name ?? 'Semua kos' }} &middot; dicetak {{ now('Asia/Makassar')->format('d/m/Y H:i') }}</p>
<table>
    <tr><th style="width:28%">Kos</th><th style="width:18%">Sewa</th><th style="width:18%">Denda</th><th style="width:18%">Pendapatan</th><th style="width:18%">Deposit masuk</th></tr>
    @forelse ($perProperty as $name => $r)
        <tr>
            <td>{{ $name }}</td>
            <td style="text-align:right">{{ Label::rupiah($r['rent']) }}</td>
            <td style="text-align:right">{{ Label::rupiah($r['late_fee']) }}</td>
            <td style="text-align:right"><b>{{ Label::rupiah($r['rent'] + $r['late_fee']) }}</b></td>
            <td style="text-align:right">{{ Label::rupiah($r['deposit']) }}</td>
        </tr>
    @empty
        <tr><td colspan="5" style="text-align:center">Tidak ada pembayaran lunas pada periode ini.</td></tr>
    @endforelse
    @if ($perProperty->isNotEmpty())
        <tr>
            <td><b>Total</b></td>
            <td style="text-align:right">{{ Label::rupiah($perProperty->sum('rent')) }}</td>
            <td style="text-align:right">{{ Label::rupiah($perProperty->sum('late_fee')) }}</td>
            <td style="text-align:right"><b>{{ Label::rupiah($perProperty->sum('rent') + $perProperty->sum('late_fee')) }}</b></td>
            <td style="text-align:right">{{ Label::rupiah($perProperty->sum('deposit')) }}</td>
        </tr>
    @endif
</table>
<p style="margin-top:8px">Pendapatan = sewa + denda yang sudah lunas. Deposit adalah titipan dan tidak dihitung sebagai pendapatan.</p>
</page>
