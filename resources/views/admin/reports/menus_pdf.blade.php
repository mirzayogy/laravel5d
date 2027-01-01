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
                <td style="width: 50%; text-align: left;">LokalBites - Menus Report</td>
                <td style="width: 50%; text-align: right;">Page [[page_cu]] of [[page_nb]]</td>
            </tr>
        </table>
    </page_footer>

    <div class="header">
        <h2>LOKALBITES FOOD &amp; CATERING</h2>
        <p>Official Menu Catalog Report</p>
        <p>Generated on: {{ now()->format('d M Y H:i') }}</p>
    </div>

    <table class="report">
        <thead>
            <tr>
                <th style="width: 6%;">No</th>
                <th style="width: 28%;">Menu Name</th>
                <th style="width: 24%;">Merchant</th>
                <th style="width: 18%;">Category</th>
                <th style="width: 13%;" class="text-right">Price (Rp)</th>
                <th style="width: 11%;" class="text-center">Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse($menus as $i => $menu)
                <tr>
                    <td class="text-center">{{ $i + 1 }}</td>
                    <td>{{ $menu->name }}</td>
                    <td>{{ $menu->merchant->store_name ?? '-' }}</td>
                    <td>{{ $menu->category->name ?? '-' }}</td>
                    <td class="text-right">{{ number_format($menu->price, 0, ',', '.') }}</td>
                    <td class="text-center">{{ $menu->is_available ? 'Available' : 'Unavailable' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="text-center">No menus available.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <table class="signature">
        <tr>
            <td style="width: 60%;">
                <qrcode value="{{ url('/admin/menus') }}" ec="M" style="width: 22mm; background-color: white; color: black;"></qrcode>
            </td>
            <td style="width: 40%; text-align: center;">
                <p>Banjarmasin, {{ now()->format('d F Y') }}</p>
                <p style="margin-top: 36px;"><strong>Administrator</strong><br>LokalBites Management</p>
            </td>
        </tr>
    </table>
</page>
