@php
    $dipilih = old('kategori_id', isset($buku) ? $buku->kategoris->pluck('id')->toArray() : []);
@endphp

<div class="form-group">
    <label for="judul">Judul</label>
    <input type="text" id="judul" name="judul" value="{{ old('judul', $buku->judul ?? '') }}" required>
    @error('judul') <small class="error-text">{{ $message }}</small> @enderror
</div>

<div class="form-group">
    <label for="penulis">Penulis</label>
    <input type="text" id="penulis" name="penulis" value="{{ old('penulis', $buku->penulis ?? '') }}" required>
    @error('penulis') <small class="error-text">{{ $message }}</small> @enderror
</div>

<div class="form-group">
    <label for="penerbit">Penerbit (boleh kosong)</label>
    <input type="text" id="penerbit" name="penerbit" value="{{ old('penerbit', $buku->penerbit ?? '') }}">
    @error('penerbit') <small class="error-text">{{ $message }}</small> @enderror
</div>

<div class="form-group">
    <label for="tahun_terbit">Tahun Terbit (boleh kosong)</label>
    <input type="number" id="tahun_terbit" name="tahun_terbit" value="{{ old('tahun_terbit', $buku->tahun_terbit ?? '') }}">
    @error('tahun_terbit') <small class="error-text">{{ $message }}</small> @enderror
</div>

<div class="form-group">
    <label for="stok">Stok</label>
    <input type="number" id="stok" name="stok" min="0" value="{{ old('stok', $buku->stok ?? 0) }}" required>
    @error('stok') <small class="error-text">{{ $message }}</small> @enderror
</div>

<div class="form-group">
    <label>Kategori (boleh pilih lebih dari satu)</label>
    <div class="checkbox-group">
        @forelse ($kategori as $item)
            <label class="checkbox-item">
                <input type="checkbox" name="kategori_id[]" value="{{ $item->id }}"
                    {{ in_array($item->id, $dipilih) ? 'checked' : '' }}>
                {{ $item->nama }}
            </label>
        @empty
            <span class="muted">Belum ada kategori. Buat dulu di menu Kategori.</span>
        @endforelse
    </div>
    @error('kategori_id.*') <small class="error-text">{{ $message }}</small> @enderror
</div>