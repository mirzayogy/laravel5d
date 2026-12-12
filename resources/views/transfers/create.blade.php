@extends('layouts.app')

@section('title', 'Transfer Baru')
@section('back', route('transfers.index'))

@section('content')
@if ($accounts->count() < 2)
    <section class="panel empty">
        <span class="empty-icon"><x-icon name="wallet" size="26" /></span>
        <strong>Butuh minimal 2 akun</strong>
        <span>Transfer memindahkan saldo antar akun Anda sendiri.</span>
        <a href="{{ route('accounts.create') }}" class="btn"><x-icon name="plus" size="18" /> Tambah Akun</a>
    </section>
@else
    <form action="{{ route('transfers.store') }}" method="POST" class="panel form-card">
        @csrf
        @foreach (['from_account_id' => 'Dari Akun', 'to_account_id' => 'Ke Akun'] as $field => $label)
            <div class="field">
                <label class="label" for="{{ $field }}">{{ $label }}</label>
                <select class="input @error($field) is-invalid @enderror" name="{{ $field }}" id="{{ $field }}" required
                        @error($field) aria-invalid="true" aria-describedby="{{ $field }}-error" @enderror>
                    <option value="">-- Pilih akun --</option>
                    @foreach ($accounts as $account)
                        <option value="{{ $account->id }}" @selected((string) old($field) === (string) $account->id)>
                            {{ $account->name }} (Rp {{ number_format($account->balance, 0, ',', '.') }})
                        </option>
                    @endforeach
                </select>
                @error($field) <div class="error-text" id="{{ $field }}-error">{{ $message }}</div> @enderror
            </div>
        @endforeach

        <div class="field">
            <label class="label" for="amount">Jumlah</label>
            <div class="input-group">
                <span class="prefix" aria-hidden="true">Rp</span>
                <input class="input @error('amount') is-invalid @enderror" type="number" name="amount" id="amount"
                       step="0.01" min="0.01" placeholder="0" required value="{{ old('amount') }}"
                       @error('amount') aria-invalid="true" aria-describedby="amount-error" @enderror>
            </div>
            @error('amount') <div class="error-text" id="amount-error">{{ $message }}</div> @enderror
        </div>

        <div class="field">
            <label class="label" for="transfer_date">Tanggal</label>
            <input class="input @error('transfer_date') is-invalid @enderror" type="date" name="transfer_date" id="transfer_date"
                   required value="{{ old('transfer_date', now()->format('Y-m-d')) }}">
            @error('transfer_date') <div class="error-text">{{ $message }}</div> @enderror
        </div>

        <div class="field">
            <label class="label" for="description">Catatan <span class="label-opt">(opsional)</span></label>
            <input class="input @error('description') is-invalid @enderror" type="text" name="description" id="description"
                   maxlength="255" placeholder="Contoh: tarik tunai" value="{{ old('description') }}">
            @error('description') <div class="error-text">{{ $message }}</div> @enderror
        </div>

        <button type="submit" class="btn btn-block"><x-icon name="repeat" size="18" /> Transfer Sekarang</button>
    </form>
@endif
@endsection
