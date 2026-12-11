<?php

namespace App\Http\Controllers;

use App\Models\Beautician;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class BeauticianController extends Controller
{
    private function rules(): array
    {
        return [
            'name'      => 'required|string|max:100',
            'specialty' => 'nullable|string|max:150',
            'status'    => 'required|in:active,inactive',
            'photo'     => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ];
    }

    public function index()
    {
        $beauticians = Beautician::orderBy('name')->get();
        return view('beauticians.index', compact('beauticians'));
    }

    public function create()
    {
        return view('beauticians.form', ['beautician' => new Beautician()]);
    }

    public function store(Request $request)
    {
        $data = $request->validate($this->rules());

        if ($request->hasFile('photo')) {
            $data['photo'] = $request->file('photo')->store('beauticians', 'public');
        }

        Beautician::create($data);

        return redirect()->route('beauticians.index')
            ->with('success', 'Beautician berhasil ditambahkan');
    }

    public function edit(Beautician $beautician)
    {
        return view('beauticians.form', compact('beautician'));
    }

    public function update(Request $request, Beautician $beautician)
    {
        $data = $request->validate($this->rules());

        if ($request->hasFile('photo')) {
            if ($beautician->photo) {
                Storage::disk('public')->delete($beautician->photo);
            }
            $data['photo'] = $request->file('photo')->store('beauticians', 'public');
        } else {
            unset($data['photo']);
        }

        $beautician->update($data);

        return redirect()->route('beauticians.index')
            ->with('success', 'Beautician berhasil diubah');
    }

    public function destroy(Beautician $beautician)
    {
        try {
            $beautician->delete();
        } catch (\Illuminate\Database\QueryException $e) {
            return redirect()->route('beauticians.index')
                ->with('error', 'Beautician tidak bisa dihapus karena sudah punya booking');
        }

        if ($beautician->photo) {
            Storage::disk('public')->delete($beautician->photo);
        }

        return redirect()->route('beauticians.index')
            ->with('success', 'Beautician berhasil dihapus');
    }
}