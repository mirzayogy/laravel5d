<?php

namespace App\Http\Controllers;

use App\Models\Organizer;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class OrganizerController extends Controller
{
    public function index()
    {
        $organizers = Organizer::withCount('contests')->orderBy('name')->get();

        return view('organizers.index', compact('organizers'));
    }

    public function create()
    {
        return view('organizers.create');
    }

    public function store(Request $request)
    {
        Organizer::create($this->validated($request));

        return redirect()->route('organizers.index')->with('success', 'Penyelenggara berhasil ditambahkan.');
    }

    public function edit(Organizer $organizer)
    {
        return view('organizers.edit', compact('organizer'));
    }

    public function update(Request $request, Organizer $organizer)
    {
        $organizer->update($this->validated($request, $organizer));

        return redirect()->route('organizers.index')->with('success', 'Penyelenggara berhasil diubah.');
    }

    public function destroy(Organizer $organizer)
    {
        if ($organizer->contests()->exists()) {
            return redirect()->route('organizers.index')
                ->with('error', 'Penyelenggara tidak dapat dihapus karena masih memiliki data lomba.');
        }

        $organizer->delete();

        return redirect()->route('organizers.index')->with('success', 'Penyelenggara berhasil dihapus.');
    }

    /**
     * @return array<string, string|null>
     */
    private function validated(Request $request, ?Organizer $organizer = null): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:100', Rule::unique(Organizer::class)->ignore($organizer)],
            'city' => ['required', 'string', 'max:100'],
            'phone' => ['nullable', 'string', 'max:20', 'regex:/^[0-9+() -]+$/'],
            'email' => ['nullable', 'email', 'max:255'],
        ], [
            'name.required' => 'Nama penyelenggara wajib diisi.',
            'name.max' => 'Nama penyelenggara maksimal 100 karakter.',
            'name.unique' => 'Nama penyelenggara sudah dipakai.',
            'city.required' => 'Kota wajib diisi.',
            'city.max' => 'Kota maksimal 100 karakter.',
            'phone.max' => 'Nomor telepon maksimal 20 karakter.',
            'phone.regex' => 'Nomor telepon hanya boleh berisi angka, spasi, dan tanda + - ( ).',
            'email.email' => 'Format email tidak benar.',
            'email.max' => 'Email maksimal 255 karakter.',
        ]);
    }
}
