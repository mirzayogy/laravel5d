<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class UserController extends Controller
{
    /** Role yang dapat dibuat dari menu ini; penghuni dibuat lewat menu Penghuni. */
    public const ROLE_STAF = ['pemilik', 'pengelola'];

    /**
     * @return array<string, mixed>
     */
    private function aturan(?User $user = null): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users')->ignore($user)],
            'no_hp' => ['nullable', 'string', 'max:20'],
            'password' => [$user ? 'nullable' : 'required', 'string', 'min:8', 'confirmed'],
            // Role hanya dipilih saat akun dibuat
            ...($user ? [] : ['role' => ['required', Rule::in(self::ROLE_STAF)]]),
        ];
    }

    public function index(Request $request): View
    {
        $semuaUser = $this->daftar(User::orderBy('role')->orderBy('name'), $request);

        return view('user.index', compact('semuaUser'));
    }

    public function create(): View
    {
        return view('user.create');
    }

    public function store(Request $request): RedirectResponse
    {
        User::create($request->validate($this->aturan(), $this->pesan, ['name' => 'nama']));

        return redirect()->route('user.index')->with('success', 'Pengguna berhasil ditambahkan.');
    }

    public function edit(User $user): View
    {
        Gate::authorize('update', $user);

        return view('user.edit', compact('user'));
    }

    public function update(Request $request, User $user): RedirectResponse
    {
        Gate::authorize('update', $user);

        $data = $request->validate($this->aturan($user), $this->pesan, ['name' => 'nama']);

        // Password kosong berarti tidak diganti
        if (blank($data['password'] ?? null)) {
            unset($data['password']);
        }

        $user->update($data);

        return redirect()->route('user.index')->with('success', 'Pengguna berhasil diubah.');
    }

    public function destroy(User $user): RedirectResponse
    {
        Gate::authorize('delete', $user);

        return $this->hapus($user, 'user.index', 'Pengguna');
    }
}
