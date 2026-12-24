<div class="row g-3">
    <div class="col-md-6">
        <label for="user-name" class="form-label">Nama Lengkap <span class="text-danger">*</span></label>
        <input id="user-name" type="text" name="name" value="{{ old('name', $user->name ?? '') }}" class="form-control" required>
    </div>
    <div class="col-md-6">
        <label for="user-username" class="form-label">Username <span class="text-danger">*</span></label>
        <input id="user-username" type="text" name="username" value="{{ old('username', $user->username ?? '') }}" class="form-control" required>
    </div>
    <div class="col-md-6">
        <label for="user-email" class="form-label">Email <span class="text-danger">*</span></label>
        <input id="user-email" type="email" name="email" value="{{ old('email', $user->email ?? '') }}" class="form-control" required>
    </div>
    <div class="col-md-3">
        <label for="user-phone" class="form-label">No. HP</label>
        <input id="user-phone" type="text" name="phone" value="{{ old('phone', $user->phone ?? '') }}" class="form-control tabular-nums">
    </div>
    <div class="col-md-3">
        <label for="user-role" class="form-label">Role <span class="text-danger">*</span></label>
        <select id="user-role" name="role" class="form-select" required>
            @foreach (['admin' => 'Admin', 'kasir' => 'Kasir', 'pelanggan' => 'Pelanggan'] as $val => $lbl)
                <option value="{{ $val }}" @selected(old('role', $user->role ?? 'kasir') === $val)>{{ $lbl }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-md-6">
        <label for="user-password" class="form-label">Password {{ isset($user) ? '(kosongkan jika tidak diubah)' : '*' }}</label>
        <input id="user-password" type="password" name="password" class="form-control" @required(! isset($user))>
    </div>
    <div class="col-md-6">
        <label for="user-password-confirm" class="form-label">Konfirmasi Password</label>
        <input id="user-password-confirm" type="password" name="password_confirmation" class="form-control" @required(! isset($user))>
    </div>
    <div class="col-12">
        <div class="form-check form-switch">
            <input class="form-check-input" type="checkbox" id="is_active" name="is_active" value="1"
                @checked(old('is_active', $user->is_active ?? true))>
            <label class="form-check-label" for="is_active">Akun aktif</label>
        </div>
    </div>
</div>
