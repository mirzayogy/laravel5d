<style>
    table.report { width: 100%; border-collapse: collapse; margin-top: 12px; font-size: 10px; }
    table.report th, table.report td { border: 0.5px solid #333; padding: 6px; vertical-align: middle; }
    table.report th { background-color: #f2f2f2; font-weight: bold; text-align: left; }
    .header { text-align: center; border-bottom: 2px solid #222; padding-bottom: 8px; margin-bottom: 10px; }
    .header h2 { margin: 0; font-size: 16px; }
    .header p { margin: 2px 0; font-size: 10px; color: #555; }
    .text-right { text-align: right; }
    .text-center { text-align: center; }
    .signature { margin-top: 28px; width: 100%; font-size: 10px; }
</style>

<page backtop="10mm" backbottom="12mm" backleft="10mm" backright="10mm">
    <page_footer>
        <table style="width: 100%; font-size: 9px; color: #666;">
            <tr>
                <td style="width: 50%; text-align: left;">LokalBites - Orders Report</td>
                <td style="width: 50%; text-align: right;">Page [[page_cu]] of [[page_nb]]</td>
            </tr>
        </table>
    </page_footer>

    <div class="header">
        <h2>LOKALBITES FOOD &amp; CATERING</h2>
        <p>Official Orders Summary Report</p>
        <p>Generated on: {{ now()->format('d M Y H:i') }}</p>
    </div>

    <table class="report">
        <thead>
            <tr>
                <th style="width: 5%;">No</th>
                <th style="width: 16%;">Order Code</th>
                <th style="width: 17%;">Customer</th>
                <th style="width: 20%;">Merchant</th>
                <th style="width: 7%;" class="text-center">Items</th>
                <th style="width: 12%;" class="text-right">Total (Rp)</th>
                <th style="width: 11%;" class="text-center">Payment</th>
                <th style="width: 12%;" class="text-center">Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse($orders as $i => $order)
                @php
                    $statusValue = $order->status instanceof \BackedEnum ? $order->status->value : $order->status;
                    $paymentValue = $order->payment_status instanceof \BackedEnum ? $order->payment_status->value : $order->payment_status;
                @endphp
                <tr>
                    <td class="text-center">{{ $i + 1 }}</td>
                    <td>{{ $order->order_code }}</td>
                    <td>{{ $order->customer->name ?? '-' }}</td>
                    <td>{{ $order->merchant->store_name ?? '-' }}</td>
                    <td class="text-center">{{ $order->items->count() }}</td>
                    <td class="text-right">{{ number_format($order->total_amount, 0, ',', '.') }}</td>
                    <td class="text-center">{{ ucfirst($paymentValue) }}</td>
                    <td class="text-center">{{ ucfirst($statusValue) }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" class="text-center">No orders available.</td>
                </tr>
            @endforelse
            <tr>
                <th colspan="5" class="text-right">Grand Total</th>
                <th class="text-right">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</th>
                <th colspan="2"></th>
            </tr>
        </tbody>
    </table>

    <table class="signature">
        <tr>
            <td style="width: 65%;">
                <qrcode value="{{ url('/admin/orders') }}" ec="M" style="width: 22mm; background-color: white; color: black;"></qrcode>
            </td>
            <td style="width: 35%; text-align: center;">
                <p>Banjarmasin, {{ now()->format('d F Y') }}</p>
                <p style="margin-top: 36px;"><strong>Administrator</strong><br>LokalBites Management</p>
            </td>
        </tr>
    </table>
</page>
