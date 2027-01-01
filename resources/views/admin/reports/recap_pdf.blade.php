<style>
    table.report { width: 100%; border-collapse: collapse; margin-top: 12px; font-size: 10px; }
    table.report th, table.report td { border: 0.5px solid #333; padding: 6px; vertical-align: middle; }
    table.report th { background-color: #f2f2f2; font-weight: bold; text-align: left; }
    .header { text-align: center; border-bottom: 2px solid #222; padding-bottom: 8px; margin-bottom: 10px; }
    .header h2 { margin: 0; font-size: 16px; }
    .header p { margin: 2px 0; font-size: 10px; color: #555; }
    .text-right { text-align: right; }
    .text-center { text-align: center; }
</style>

<page backtop="10mm" backbottom="12mm" backleft="10mm" backright="10mm">
    <page_footer>
        <table style="width: 100%; font-size: 9px; color: #666;">
            <tr>
                <td style="width: 50%; text-align: left;">LokalBites - Merchant Sales Recap</td>
                <td style="width: 50%; text-align: right;">Page [[page_cu]] of [[page_nb]]</td>
            </tr>
        </table>
    </page_footer>

    <div class="header">
        <h2>LOKALBITES FOOD &amp; CATERING</h2>
        <p>Merchant Sales &amp; Performance Recap</p>
        <p>Generated on: {{ now()->format('d M Y H:i') }}</p>
    </div>

    <table class="report">
        <thead>
            <tr>
                <th style="width: 6%;">No</th>
                <th style="width: 30%;">Merchant</th>
                <th style="width: 10%;" class="text-center">Menus</th>
                <th style="width: 10%;" class="text-center">Orders</th>
                <th style="width: 10%;" class="text-center">Reviews</th>
                <th style="width: 12%;" class="text-center">Avg Rating</th>
                <th style="width: 22%;" class="text-right">Total Revenue (Rp)</th>
            </tr>
        </thead>
        <tbody>
            @forelse($merchantStats as $i => $m)
                <tr>
                    <td class="text-center">{{ $i + 1 }}</td>
                    <td>{{ $m->store_name }}</td>
                    <td class="text-center">{{ $m->menus_count }}</td>
                    <td class="text-center">{{ $m->orders_count }}</td>
                    <td class="text-center">{{ $m->reviews_count }}</td>
                    <td class="text-center">{{ $m->avg_rating ? number_format($m->avg_rating, 2) : '-' }}</td>
                    <td class="text-right">{{ number_format($m->total_revenue ?? 0, 0, ',', '.') }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="text-center">No merchant data available.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</page>
