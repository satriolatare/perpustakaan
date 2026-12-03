@extends('layout.app')
@section('title', 'Katalog Buku')
@section('content')
    <div class="page-header">
        <h2>Katalog Buku</h2>
    </div>

    <form action="{{ route('katalog.index') }}" method="GET" class="filter-bar">
        <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari judul atau penulis...">
        <select name="kategori">
            <option value="">Semua kategori</option>
            @foreach ($kategori as $item)
                <option value="{{ $item->id }}" {{ request('kategori') == $item->id ? 'selected' : '' }}>
                    {{ $item->nama }}
                </option>
            @endforeach
        </select>
        <button type="submit" class="btn btn-primary">Cari</button>
        @if (request('q') || request('kategori'))
            <a href="{{ route('katalog.index') }}" class="btn btn-secondary">Reset</a>
        @endif
    </form>

    <div class="book-grid">
        @forelse ($buku as $item)
            <div class="book-card">
                <div class="book-cover">📖</div>
                <h3>{{ $item->judul }}</h3>
                <p class="muted small">{{ $item->penulis }}</p>
                <p class="muted small">
                    {{ $item->penerbit }} {{ $item->tahun_terbit ? '(' . $item->tahun_terbit . ')' : '' }}
                </p>
                <div>
                    @foreach ($item->kategoris as $k)
                        <span class="chip">{{ $k->nama }}</span>
                    @endforeach
                </div>
                <div class="book-stock">
                    @if ($item->stok > 0)
                        <span class="stock stock-ok">Tersedia: {{ $item->stok }}</span>
                    @else
                        <span class="stock stock-empty">Stok habis</span>
                    @endif
                </div>
            </div>
        @empty
            <div class="card empty-card">Buku tidak ditemukan.</div>
        @endforelse
    </div>
@endsection