<?php

namespace App\Http\Controllers;

use App\Models\Pewangi;
use Illuminate\Http\Request;

class PewangiController extends Controller
{
    public function index(Request $request)
    {
        $search = trim((string) $request->query('q'));

        $pewangis = Pewangi::withCount(['layanans', 'transaksis'])
            ->when($search !== '', function ($q) use ($search) {
                $q->where('nama', 'like', "%{$search}%")
                    ->orWhere('aroma', 'like', "%{$search}%");
            })
            ->orderBy('nama')
            ->paginate(10)
            ->withQueryString();

        return view('pewangi.index', compact('pewangis', 'search'));
    }
}
