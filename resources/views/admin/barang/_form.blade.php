@foreach (['kode' => ['Kode', 'text'], 'nama' => ['Nama Barang', 'text'], 'stok' => ['Stok', 'number']] as $field => [$label, $type])
    <div class="form-group">
        <label for="{{ $field }}">{{ $label }}</label>
        <input type="{{ $type }}" id="{{ $field }}" name="{{ $field }}"
               value="{{ old($field, isset($barang) ? $barang->$field : '') }}"
               class="form-control @error($field) is-invalid @enderror"
               @if ($type === 'number') min="0" @endif required>
        @error($field)
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
@endforeach
