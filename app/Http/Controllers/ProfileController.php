<?php

namespace App\Http\Controllers;

use App\Models\Profile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class ProfileController extends Controller
{
    public function edit(Request $request)
    {
        $user = $request->user();

        return view('profile.edit', [
            'user' => $user,
            'profile' => $user->profile ?? new Profile(['gender' => 'male']),
        ]);
    }

    public function update(Request $request)
    {
        $user = $request->user();

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
            'password' => ['nullable', 'string', 'min:8', 'confirmed'],
            'gender' => [Rule::requiredIf($user->isTenant()), 'nullable', 'in:male,female'],
            'phone' => [Rule::requiredIf($user->isTenant()), 'nullable', 'string', 'max:20'],
            'occupation' => ['nullable', 'string', 'max:100'],
            'address' => ['nullable', 'string', 'max:255'],
            'emergency_contact' => ['nullable', 'string', 'max:100'],
        ]);

        DB::transaction(function () use ($user, $data) {
            $user->fill(['name' => $data['name'], 'email' => $data['email']]);
            if (! empty($data['password'])) {
                $user->password = Hash::make($data['password']);
            }
            $user->save();

            if ($user->isTenant()) {
                Profile::updateOrCreate(['user_id' => $user->id], [
                    'gender' => $data['gender'],
                    'phone' => $data['phone'],
                    'occupation' => $data['occupation'] ?? null,
                    'address' => $data['address'] ?? null,
                    'emergency_contact' => $data['emergency_contact'] ?? null,
                ]);
            }
        });

        return back()->with('success', 'Profil berhasil diperbarui.');
    }
}
