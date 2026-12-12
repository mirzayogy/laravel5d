@php
    $currentType = old('type', $category?->type ?? (request('type') === 'income' ? 'income' : 'expense'));
    $currentIcon = old('icon', $category?->icon ?? '');
@endphp

<div class="field">
    <span class="label" id="type-label">Tipe</span>
    <div class="segmented" role="radiogroup" aria-labelledby="type-label">
        <input type="radio" name="type" id="type_expense" value="expense" @checked($currentType === 'expense')>
        <label for="type_expense" class="is-expense"><x-icon name="arrow-down-circle" size="18" /> Pengeluaran</label>

        <input type="radio" name="type" id="type_income" value="income" @checked($currentType === 'income')>
        <label for="type_income" class="is-income"><x-icon name="arrow-up-circle" size="18" /> Pemasukan</label>
    </div>
    @error('type') <div class="error-text">{{ $message }}</div> @enderror
</div>

<div class="field">
    <label class="label" for="name">Nama Kategori</label>
    <input class="input @error('name') is-invalid @enderror" type="text" name="name" id="name" maxlength="50" required
           placeholder="Contoh: Belanja, Pulsa, Bonus" value="{{ old('name', $category?->name) }}"
           @error('name') aria-invalid="true" aria-describedby="name-error" @enderror>
    @error('name') <div class="error-text" id="name-error">{{ $message }}</div> @enderror
</div>

<fieldset class="field emoji-field">
    <legend class="label">Ikon <span class="label-opt">(opsional)</span></legend>
    <div class="emoji-grid">
        <input type="radio" name="icon" id="icon_none" value="" @checked($currentIcon === '')>
        <label for="icon_none" title="Tanpa ikon"><span class="sr-only">Tanpa ikon</span>–</label>
        @foreach (\App\Models\Category::ICONS as $i => $emoji)
            <input type="radio" name="icon" id="icon_{{ $i }}" value="{{ $emoji }}" @checked($currentIcon === $emoji)>
            <label for="icon_{{ $i }}">{{ $emoji }}</label>
        @endforeach
        {{-- Ikon lama di luar daftar tetap bisa dipertahankan --}}
        @if ($currentIcon !== '' && ! in_array($currentIcon, \App\Models\Category::ICONS, true))
            <input type="radio" name="icon" id="icon_custom" value="{{ $currentIcon }}" checked>
            <label for="icon_custom">{{ $currentIcon }}</label>
        @endif
    </div>
</fieldset>

<button type="submit" class="btn btn-block">{{ $submitLabel }}</button>
