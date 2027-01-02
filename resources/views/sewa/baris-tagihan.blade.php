<tr>
    @foreach (['jenis', 'periode', 'jumlah', 'jatuh_tempo'] as $kolom)
        @php
            $salah = $errors->first("tagihan.$i.$kolom");
            $label = str($kolom)->replace('_', ' ')->ucfirst();
        @endphp
        <td>
            @if ($kolom === 'jenis')
                <select name="tagihan[{{ $i }}][jenis]" aria-label="{{ $label }}" class="form-select {{ $salah ? 'is-invalid' : '' }}">
                    @foreach (App\Models\Tagihan::JENIS as $jenis)
                        <option value="{{ $jenis }}" @selected(($baris['jenis'] ?? '') === $jenis)>{{ ucfirst($jenis) }}</option>
                    @endforeach
                </select>
            @else
                <input type="{{ ['periode' => 'month', 'jumlah' => 'number', 'jatuh_tempo' => 'date'][$kolom] }}"
                    name="tagihan[{{ $i }}][{{ $kolom }}]" aria-label="{{ $label }}" data-kolom="{{ $kolom }}"
                    value="{{ $baris[$kolom] ?? '' }}" class="form-control {{ $salah ? 'is-invalid' : '' }}"
                    @if ($kolom === 'jumlah') min="1" step="any" @endif />
            @endif
            @if ($salah)
                <div class="invalid-feedback">{{ $salah }}</div>
            @endif
        </td>
    @endforeach
    <td>
        <button type="button" class="btn btn-outline-danger" data-hapus-baris aria-label="Hapus baris"><i class="bi bi-trash"></i></button>
    </td>
</tr>
