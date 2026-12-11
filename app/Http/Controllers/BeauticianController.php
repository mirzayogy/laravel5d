<?php

namespace App\Http\Controllers;

use App\Models\Beautician;
use Illuminate\Http\Request;

class BeauticianController extends Controller
{
    private function rules(): array
    {
        return [
            'name'      => 'required|string|max:100',
            'specialty' => 'nullable|string|max:150',
            'status'    => 'required|in:active,inactive',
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
        Beautician::create($request->validate($this->rules()));

        return redirect()->route('beauticians.index')
            ->with('success', 'Beautician berhasil ditambahkan');
    }

    public function edit(Beautician $beautician)
    {
        return view('beauticians.form', compact('beautician'));
    }

    public function update(Request $request, Beautician $beautician)
    {
        $beautician->update($request->validate($this->rules()));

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

        return redirect()->route('beauticians.index')
            ->with('success', 'Beautician berhasil dihapus');
    }
}