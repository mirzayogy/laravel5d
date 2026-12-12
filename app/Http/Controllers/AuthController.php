<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $data = $request->validate([
            'phone' => ['required', 'string'],
            'pin'   => ['required', 'digits:6'],
        ], [
            'phone.required' => 'Nomor HP wajib diisi.',
            'pin.required'   => 'PIN wajib diisi.',
            'pin.digits'     => 'PIN harus 6 digit angka.',
        ]);

        // PIN disimpan (ter-hash) di kolom password, jadi Auth bawaan Laravel bisa dipakai
        if (! Auth::attempt(['phone' => $data['phone'], 'password' => $data['pin']], $request->boolean('remember'))) {
            return back()->withErrors(['pin' => 'Nomor HP atau PIN salah.'])->onlyInput('phone');
        }

        $request->session()->regenerate();

        return redirect()->intended(route('dashboard'));
    }

    public function showRegister()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $data = $request->validate([
            'name'  => ['required', 'string', 'max:100'],
            'phone' => ['required', 'regex:/^08[0-9]{8,11}$/', 'unique:users,phone'],
            'pin'   => ['required', 'digits:6', 'confirmed'],
        ], [
            'name.required'  => 'Nama wajib diisi.',
            'phone.required' => 'Nomor HP wajib diisi.',
            'phone.regex'    => 'Nomor HP harus diawali 08 dan berisi 10–13 angka.',
            'phone.unique'   => 'Nomor HP ini sudah terdaftar.',
            'pin.required'   => 'PIN wajib diisi.',
            'pin.digits'     => 'PIN harus 6 digit angka.',
            'pin.confirmed'  => 'Konfirmasi PIN tidak cocok.',
        ]);

        $user = DB::transaction(function () use ($data) {
            $user = User::create([
                'name'     => $data['name'],
                'phone'    => $data['phone'],
                'password' => $data['pin'], // di-hash otomatis oleh cast 'hashed'
            ]);
            $user->categories()->createMany(Category::DEFAULTS);

            return $user;
        });

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('dashboard');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
