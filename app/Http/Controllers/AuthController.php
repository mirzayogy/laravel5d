<?php

namespace App\Http\Controllers;

use App\Models\{Mahasiswa, User};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function form()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $data = $request->validate(['username' => ['required'], 'password' => ['required']]);
        $nama = trim($data['username']);

        // NPM untuk mahasiswa, nama untuk dosen, email untuk admin
        $calon = User::whereIn('id', Mahasiswa::where('nim', $nama)->select('user_id'))
            ->orWhere(fn ($q) => $q->where('role', 'dosen')->where('name', $nama))
            ->orWhere(fn ($q) => $q->where('role', 'admin')->where('email', $nama))
            ->get();

        foreach ($calon as $user) {
            if (Auth::attempt(['id' => $user->id, 'password' => $data['password']])) {
                $request->session()->regenerate();

                return redirect()->intended(route('dashboard'));
            }
        }

        return back()->withErrors(['username' => 'Username atau password salah.'])->onlyInput('username');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
