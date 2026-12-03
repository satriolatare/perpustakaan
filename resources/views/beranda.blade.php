@extends('layout.app')
@section('title', 'Beranda')
@section('content')
    <div class="card">
        <h2>Halo, {{ auth()->user()->name }} 👋</h2>
        <p class="muted">Anda masuk sebagai <strong>{{ auth()->user()->role }}</strong>.</p>
        <a href="{{ route('katalog.index') }}" class="btn btn-primary">Lihat Katalog Buku</a>

        @if (auth()->user()->role === 'admin')
            <a href="{{ route('kategori.index') }}" class="btn btn-primary">Kelola Kategori</a>
            <a href="{{ route('buku.index') }}" class="btn btn-primary">Kelola Buku</a>
        @endif
    </div>
@endsection