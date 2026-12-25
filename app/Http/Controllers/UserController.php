<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $users = User::withCount('birds')
            ->when($this->searchPattern($request), fn ($query, $pattern) => $query->whereAny(['name', 'email'], 'like', $pattern))
            ->when($request->query('level'), fn ($query, $level) => $query->where('level', $level))
            ->orderBy('name')
            ->orderBy('id')
            ->paginate(10)
            ->withQueryString();

        return view('users.index', compact('users'));
    }

    public function create()
    {
        return view('users.create');
    }

    public function store(Request $request)
    {
        User::create($this->validated($request));

        return redirect()->route('users.index')->with('success', 'Pengguna berhasil ditambahkan.');
    }

    public function edit(User $user)
    {
        return view('users.edit', compact('user'));
    }

    public function update(Request $request, User $user)
    {
        $data = $this->validated($request, $user);

        // Otherwise the last administrator could lock everyone out of the admin menus.
        if ($user->is($request->user()) && $data['level'] !== $user->level) {
            throw ValidationException::withMessages(['level' => 'Anda tidak dapat mengubah level akun Anda sendiri.']);
        }

        $user->update($data);

        return redirect()->route('users.index')->with('success', 'Pengguna berhasil diubah.');
    }

    public function destroy(Request $request, User $user)
    {
        if ($user->is($request->user())) {
            return redirect()->route('users.index')->with('error', 'Anda tidak dapat menghapus akun Anda sendiri.');
        }

        // The database would also delete the birds and their contest results.
        if ($user->birds()->exists()) {
            return redirect()->route('users.index')->with('error', 'Pengguna tidak dapat dihapus karena masih memiliki burung.');
        }

        $user->delete();

        return redirect()->route('users.index')->with('success', 'Pengguna berhasil dihapus.');
    }

    private function validated(Request $request, ?User $user = null): array
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'string', 'email', 'max:100', Rule::unique(User::class)->ignore($user)],
            'level' => ['required', Rule::in(array_keys(User::LEVELS))],
            'password' => [$user ? 'nullable' : 'required', 'string', 'min:8', 'max:72', 'confirmed'],
        ], [
            'name.required' => 'Nama wajib diisi.',
            'name.max' => 'Nama maksimal 100 karakter.',
            'email.required' => 'Email wajib diisi.',
            'email.max' => 'Email maksimal 100 karakter.',
            'email.unique' => 'Email sudah dipakai pengguna lain.',
            'email.*' => 'Format email tidak benar.',
            'level.*' => 'Level wajib dipilih.',
            'password.required' => 'Password wajib diisi.',
            'password.confirmed' => 'Ulangi password dengan isi yang sama.',
            'password.*' => 'Password harus 8 sampai 72 karakter.',
        ]);

        // An empty password on the edit form means: keep the old one.
        return array_filter($data, fn ($value) => $value !== null);
    }
}
