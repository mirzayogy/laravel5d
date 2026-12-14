<?php

namespace App\Http\Controllers;

use App\Models\Profile;
use App\Models\User;
use App\Support\Access;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class TenantController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        $tenants = User::tenants()
            ->with('profile')
            ->withCount('bookings')
            ->when($user && $user->isOwner(), fn ($query) => $query->whereHas('bookings', fn ($b) => $b->visibleTo($user)))
            ->when($request->q, fn ($query, $q) => $query->where(
                fn ($w) => $w->where('name', 'like', "%{$q}%")->orWhere('email', 'like', "%{$q}%")
            ))
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        return view('tenants.index', compact('tenants'));
    }

    public function show(Request $request, User $tenant)
    {
        abort_unless($tenant->isTenant(), 404);

        $user = $request->user();
        $tenant->load('profile');

        $bookings = $tenant->bookings()->visibleTo($user)->with('room.property')->latest('start_date')->get();

        abort_if($user && $user->isOwner() && $bookings->isEmpty(), 404);

        $requests = $tenant->maintenanceRequests()->visibleTo($user)->with('room.property')->latest()->get();

        return view('tenants.show', compact('tenant', 'bookings', 'requests'));
    }

    public function create()
    {
        abort_unless(Access::admin(), 403);

        return view('tenants.form', ['tenant' => new User(['role' => 'tenant']), 'profile' => new Profile(['gender' => 'male'])]);
    }

    public function store(Request $request)
    {
        abort_unless(Access::admin(), 403);

        $data = $request->validate($this->rules(null, true));

        $tenant = DB::transaction(function () use ($data) {
            $tenant = new User(['name' => $data['name'], 'email' => $data['email'], 'password' => Hash::make($data['password'])]);
            $tenant->role = 'tenant';
            $tenant->save();

            $tenant->profile()->create($this->profileData($data));

            return $tenant;
        });

        return redirect()->route('tenants.show', $tenant)->with('success', 'Penghuni berhasil ditambahkan.');
    }

    public function edit(User $tenant)
    {
        abort_unless(Access::admin() && $tenant->isTenant(), 403);

        return view('tenants.form', ['tenant' => $tenant, 'profile' => $tenant->profile ?? new Profile(['gender' => 'male'])]);
    }

    public function update(Request $request, User $tenant)
    {
        abort_unless(Access::admin() && $tenant->isTenant(), 403);

        $data = $request->validate($this->rules($tenant, false));

        DB::transaction(function () use ($data, $tenant) {
            $tenant->name = $data['name'];
            $tenant->email = $data['email'];

            if (! empty($data['password'])) {
                $tenant->password = Hash::make($data['password']);
            }

            $tenant->save();
            $tenant->profile()->updateOrCreate(['user_id' => $tenant->id], $this->profileData($data));
        });

        return redirect()->route('tenants.show', $tenant)->with('success', 'Data penghuni berhasil diperbarui.');
    }

    public function destroy(User $tenant)
    {
        abort_unless(Access::admin() && $tenant->isTenant(), 403);

        if ($tenant->bookings()->exists()) {
            return back()->withErrors(['tenant' => 'Penghuni tidak dapat dihapus karena memiliki riwayat booking.']);
        }

        $tenant->delete(); // profil ikut terhapus lewat foreign key cascade

        return redirect()->route('tenants.index')->with('success', 'Penghuni berhasil dihapus.');
    }

    private function profileData(array $data): array
    {
        return [
            'gender' => $data['gender'],
            'phone' => $data['phone'],
            'address' => $data['address'] ?? null,
            'occupation' => $data['occupation'] ?? null,
            'emergency_contact' => $data['emergency_contact'] ?? null,
        ];
    }

    private function rules(?User $tenant, bool $creating): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($tenant?->id)],
            'password' => [$creating ? 'required' : 'nullable', 'string', 'min:8', 'confirmed'],
            'gender' => ['required', Rule::in(['male', 'female'])],
            'phone' => ['required', 'string', 'max:20'],
            'address' => ['nullable', 'string'],
            'occupation' => ['nullable', 'string', 'max:100'],
            'emergency_contact' => ['nullable', 'string', 'max:100'],
        ];
    }
}
