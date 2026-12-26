<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use Spipu\Html2Pdf\Html2Pdf;

class ReportController extends Controller
{
    public function products()
    {
        $items = Product::with('category')->orderBy('name')->get();

        return $this->pdf('reports.products', compact('items'), 'laporan-produk.pdf');
    }

    public function orders()
    {
        $items = Order::with('user')->orderBy('id')->get();

        return $this->pdf('reports.orders', compact('items'), 'laporan-pesanan.pdf');
    }

    private function pdf(string $view, array $data, string $nama)
    {
        $pdf = new Html2Pdf('P', 'A4', 'en', true, 'UTF-8', [15, 10, 15, 10]);
        $pdf->writeHTML(view($view, $data)->render());

        return response($pdf->output($nama, 'S'))
            ->header('Content-Type', 'application/pdf')
            ->header('Content-Disposition', 'inline; filename="' . $nama . '"');
    }
}
