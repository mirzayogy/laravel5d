<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Password;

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
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'pin'   => ['required', 'digits:6', 'confirmed'],
        ], [
            'name.required'  => 'Nama wajib diisi.',
            'phone.required' => 'Nomor HP wajib diisi.',
            'phone.regex'    => 'Nomor HP harus diawali 08 dan berisi 10–13 angka.',
            'phone.unique'   => 'Nomor HP ini sudah terdaftar.',
            'email.required' => 'Email wajib diisi (dipakai jika lupa PIN).',
            'email.email'    => 'Format email tidak valid.',
            'email.unique'   => 'Email ini sudah terdaftar.',
            'pin.required'   => 'PIN wajib diisi.',
            'pin.digits'     => 'PIN harus 6 digit angka.',
            'pin.confirmed'  => 'Konfirmasi PIN tidak cocok.',
        ]);

        $user = DB::transaction(function () use ($data) {
            $user = User::create([
                'name'     => $data['name'],
                'phone'    => $data['phone'],
                'email'    => $data['email'],
                'password' => $data['pin'], // di-hash otomatis oleh cast 'hashed'
            ]);
            $user->categories()->createMany(Category::DEFAULTS);

            return $user;
        });

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('dashboard');
    }

    public function updatePin(Request $request)
    {
        $data = $request->validate([
            'current_pin' => ['required', 'current_password'],
            'pin'         => ['required', 'digits:6', 'confirmed', 'different:current_pin'],
        ], [
            'current_pin.required'         => 'PIN lama wajib diisi.',
            'current_pin.current_password' => 'PIN lama salah.',
            'pin.required'                 => 'PIN baru wajib diisi.',
            'pin.digits'                   => 'PIN harus 6 digit angka.',
            'pin.confirmed'                => 'Konfirmasi PIN tidak cocok.',
            'pin.different'                => 'PIN baru harus berbeda dari PIN lama.',
        ]);

        $request->user()->update(['password' => $data['pin']]); // di-hash otomatis oleh cast 'hashed'

        return back()->with('success', 'PIN berhasil diganti.');
    }

    public function updateEmail(Request $request)
    {
        // PIN wajib: email menentukan siapa yang bisa me-reset PIN, jadi jangan bisa diganti tanpa PIN
        $data = $request->validate([
            'email'       => ['required', 'email', 'max:255', 'unique:users,email,' . $request->user()->id],
            'email_pin'   => ['required', 'current_password'],
        ], [
            'email.required'             => 'Email wajib diisi.',
            'email.email'                => 'Format email tidak valid.',
            'email.unique'               => 'Email ini sudah dipakai akun lain.',
            'email_pin.required'         => 'Masukkan PIN untuk menyimpan email.',
            'email_pin.current_password' => 'PIN salah.',
        ]);

        $request->user()->update(['email' => $data['email']]);

        return back()->with('success', 'Email berhasil disimpan.');
    }

    public function showForgotPin()
    {
        return view('auth.forgot-pin');
    }

    public function sendPinResetLink(Request $request)
    {
        $request->validate(['email' => ['required', 'email']], [
            'email.required' => 'Email wajib diisi.',
            'email.email'    => 'Format email tidak valid.',
        ]);

        Password::sendResetLink($request->only('email'));

        // Pesan sama apa pun hasilnya, agar orang tidak bisa mengecek email mana yang terdaftar
        return back()->with('success', 'Jika email itu terdaftar, tautan untuk membuat PIN baru sudah dikirim. Cek juga folder spam.');
    }

    public function showResetPin(Request $request, string $token)
    {
        return view('auth.reset-pin', ['token' => $token, 'email' => $request->query('email')]);
    }

    public function resetPin(Request $request)
    {
        $data = $request->validate([
            'token' => ['required'],
            'email' => ['required', 'email'],
            'pin'   => ['required', 'digits:6', 'confirmed'],
        ], [
            'pin.required'  => 'PIN baru wajib diisi.',
            'pin.digits'    => 'PIN harus 6 digit angka.',
            'pin.confirmed' => 'Konfirmasi PIN tidak cocok.',
        ]);

        $status = Password::reset(
            ['email' => $data['email'], 'token' => $data['token'], 'password' => $data['pin']],
            function (User $user, string $pin) {
                $user->forceFill(['password' => $pin])->setRememberToken(null); // putus sesi "ingat saya" lama
                $user->save();
            }
        );

        if ($status !== Password::PASSWORD_RESET) {
            return back()->withErrors(['email' => 'Tautan reset tidak valid atau sudah kedaluwarsa. Minta tautan baru.'])->onlyInput('email');
        }

        return redirect()->route('login')->with('success', 'PIN baru tersimpan. Silakan masuk.');
    }

    public function destroyAccount(Request $request)
    {
        $request->validate(
            ['delete_pin' => ['required', 'current_password']],
            ['delete_pin.required' => 'Masukkan PIN untuk menghapus akun.', 'delete_pin.current_password' => 'PIN salah.'],
        );

        $user = $request->user();
        // Logout dulu: logout menyimpan remember_token, yang akan membuat ulang user bila sudah terhapus
        Auth::logout();

        DB::transaction(function () use ($user) {
            // Transaksi dihapus dulu: kategori dilindungi restrictOnDelete, jadi cascade dari user bisa gagal
            Transaction::where('user_id', $user->id)->delete();
            $user->delete(); // akun, kategori, transfer ikut terhapus lewat cascadeOnDelete
        });

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('success', 'Akun dan seluruh datamu sudah dihapus.');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
