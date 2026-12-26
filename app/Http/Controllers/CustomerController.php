<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class CustomerController extends Controller
{
    public function index(Request $request)
    {
        $cari = $request->string('cari')->toString();

        $items = User::where('level', 'pelanggan')
            ->where('name', 'like', "%{$cari}%")
            ->withCount('addresses')
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        return view('customers.index', compact('items', 'cari'));
    }

    public function create()
    {
        return view('customers.form', ['customer' => new User]);
    }

    public function store(Request $request)
    {
        User::create($this->validasi($request) + ['level' => 'pelanggan']);

        return redirect()->route('customers.index')->with('success', 'Pelanggan berhasil ditambahkan.');
    }

    public function edit(User $customer)
    {
        $this->pastikanPelanggan($customer);

        return view('customers.form', compact('customer'));
    }

    public function update(Request $request, User $customer)
    {
        $this->pastikanPelanggan($customer);

        $data = $this->validasi($request, $customer);

        if (empty($data['password'])) {
            unset($data['password']);
        }

        $customer->update($data);

        return redirect()->route('customers.index')->with('success', 'Pelanggan berhasil diubah.');
    }

    public function destroy(User $customer)
    {
        $this->pastikanPelanggan($customer);

        if ($customer->orders()->exists()) {
            return back()->with('error', 'Pelanggan sudah punya pesanan.');
        }

        $customer->delete();

        return redirect()->route('customers.index')->with('success', 'Pelanggan berhasil dihapus.');
    }

    private function pastikanPelanggan(User $customer): void
    {
        abort_unless($customer->level === 'pelanggan', 404);
    }

    private function validasi(Request $request, ?User $customer = null): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', Rule::unique('users')->ignore($customer)],
            'phone' => ['nullable', 'string', 'max:20'],
            'password' => [$customer ? 'nullable' : 'required', 'string', 'min:8'],
        ]);
    }
}
