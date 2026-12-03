@extends('layout.app')
@section('title', 'Tambah Buku')
@section('content')
    <div class="page-header">
        <h2>Tambah Buku</h2>
    </div>

    <div class="card form-card">
        <form action="{{ route('buku.store') }}" method="POST">
            @csrf
            @include('buku._form')
            <button type="submit" class="btn btn-primary">Simpan</button>
            <a href="{{ route('buku.index') }}" class="btn btn-secondary">Batal</a>
        </form>
    </div>
@endsection