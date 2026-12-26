<?php

namespace App\Http\Controllers;

use App\Models\Address;
use App\Models\User;
use Illuminate\Http\Request;

class AddressController extends Controller
{
    public function index(User $customer)
    {
        abort_unless($customer->level === 'pelanggan', 404);

        $items = $customer->addresses()->latest()->get();

        return view('addresses.index', compact('customer', 'items'));
    }

    public function store(Request $request, User $customer)
    {
        abort_unless($customer->level === 'pelanggan', 404);

        $customer->addresses()->create($request->validate([
            'recipient_name' => ['required', 'string', 'max:100'],
            'address' => ['required', 'string', 'max:255'],
            'city' => ['required', 'string', 'max:100'],
            'postal_code' => ['required', 'string', 'max:10'],
        ]));

        return back()->with('success', 'Alamat berhasil ditambahkan.');
    }

    public function destroy(Address $address)
    {
        if ($address->orders()->exists()) {
            return back()->with('error', 'Alamat sudah dipakai di pesanan.');
        }

        $address->delete();

        return back()->with('success', 'Alamat berhasil dihapus.');
    }
}
