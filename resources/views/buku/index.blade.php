@extends('layout.app')
@section('title', 'Buku')
@section('content')
    <div class="page-header">
        <h2>Data Buku</h2>
        <a href="{{ route('buku.create') }}" class="btn btn-primary">+ Tambah Buku</a>
    </div>

    <div class="card">
        <table class="table">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Judul</th>
                    <th>Penulis</th>
                    <th>Kategori</th>
                    <th>Stok</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($buku as $item)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>
                            <strong>{{ $item->judul }}</strong><br>
                            <span class="muted small">{{ $item->penerbit }} {{ $item->tahun_terbit ? '(' . $item->tahun_terbit . ')' : '' }}</span>
                        </td>
                        <td>{{ $item->penulis }}</td>
                        <td>
                            @forelse ($item->kategoris as $k)
                                <span class="chip">{{ $k->nama }}</span>
                            @empty
                                <span class="muted">-</span>
                            @endforelse
                        </td>
                        <td>{{ $item->stok }}</td>
                        <td class="actions">
                            <a href="{{ route('buku.edit', $item->id) }}" class="btn btn-warning btn-sm">Edit</a>
                            <form action="{{ route('buku.destroy', $item->id) }}" method="POST"
                                onsubmit="return confirm('Yakin hapus buku ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="empty">Belum ada buku</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection