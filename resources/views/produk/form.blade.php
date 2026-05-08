@csrf

<div class="form-grid">
    <label>
        Nama Produk
        <input type="text" name="nama" value="{{ old('nama', $produk->nama ?? '') }}" required>
    </label>

    <label>
        Deskripsi
        <textarea name="deskripsi">{{ old('deskripsi', $produk->deskripsi ?? '') }}</textarea>
    </label>

    <label>
        Harga
        <input type="number" name="harga" min="0" value="{{ old('harga', $produk->harga ?? 0) }}" required>
    </label>

    <label>
        Stok
        <input type="number" name="stok" min="0" value="{{ old('stok', $produk->stok ?? 0) }}" required>
    </label>

    <div class="form-actions">
        <button class="btn btn-primary" type="submit">{{ $submitLabel }}</button>
        <a class="btn btn-muted" href="{{ route('produk.index') }}">Batal</a>
    </div>
</div>
