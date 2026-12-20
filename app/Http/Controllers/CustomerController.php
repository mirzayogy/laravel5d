<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\UserProfile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class CustomerController extends Controller
{
    private array $pesan = [
        'name.required' => 'Nama wajib diisi.',
        'email.required' => 'Email wajib diisi.',
        'email.email' => 'Format email tidak valid.',
        'email.unique' => 'Email sudah dipakai pelanggan lain.',
        'password.required' => 'Password wajib diisi.',
        'password.min' => 'Password minimal 8 karakter.',
        'phone.regex' => 'Telepon hanya boleh berisi angka (8 sampai 15 digit).',
        'city.in' => 'Kota yang dipilih tidak valid.',
    ];

    public function index()
    {
        $semua_pelanggan = User::where('role', 'pelanggan')
            ->with('profile')
            ->withCount('orders')
            ->withSum('orders as total_belanja', 'total_amount')
            ->orderBy('name')
            ->get();

        return view('pelanggan.index', compact('semua_pelanggan'));
    }

    public function create()
    {
        return view('pelanggan.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:150', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8'],
            'phone' => ['nullable', 'regex:/^[0-9]{8,15}$/'],
            'address' => ['nullable', 'string', 'max:255'],
            'city' => ['nullable', Rule::in(UserProfile::KOTA)],
        ], $this->pesan);

        DB::transaction(function () use ($data) {
            $user = User::create([
                'name' => $data['name'],
                'email' => $data['email'],
                'password' => $data['password'],
                'role' => 'pelanggan',
            ]);

            $user->profile()->create([
                'phone' => $data['phone'] ?? null,
                'address' => $data['address'] ?? null,
                'city' => $data['city'] ?? null,
            ]);
        });

        return redirect()->route('pelanggan.index')
            ->with('success', 'Pelanggan berhasil ditambahkan.');
    }

    public function edit(User $pelanggan)
    {
        $pelanggan->load('profile');

        return view('pelanggan.edit', compact('pelanggan'));
    }

    public function update(Request $request, User $pelanggan)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:150', Rule::unique('users', 'email')->ignore($pelanggan->id)],
            'password' => ['nullable', 'string', 'min:8'],
            'phone' => ['nullable', 'regex:/^[0-9]{8,15}$/'],
            'address' => ['nullable', 'string', 'max:255'],
            'city' => ['nullable', Rule::in(UserProfile::KOTA)],
        ], $this->pesan);

        DB::transaction(function () use ($data, $pelanggan) {
            $akun = ['name' => $data['name'], 'email' => $data['email']];

            if (! empty($data['password'])) {
                $akun['password'] = $data['password'];
            }

            $pelanggan->update($akun);

            $pelanggan->profile()->updateOrCreate([], [
                'phone' => $data['phone'] ?? null,
                'address' => $data['address'] ?? null,
                'city' => $data['city'] ?? null,
            ]);
        });

        return redirect()->route('pelanggan.index')
            ->with('success', 'Pelanggan berhasil diubah.');
    }

    public function destroy(User $pelanggan)
    {
        if ($pelanggan->orders()->exists()) {
            return redirect()->route('pelanggan.index')
                ->with('error', 'Pelanggan sudah memiliki pesanan dan tidak bisa dihapus.');
        }

        $pelanggan->delete();

        return redirect()->route('pelanggan.index')
            ->with('success', 'Pelanggan berhasil dihapus.');
    }
}
