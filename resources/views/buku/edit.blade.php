@extends('layout.app')
@section('title', 'Edit Buku')
@section('content')
    <div class="page-header">
        <h2>Edit Buku</h2>
    </div>

    <div class="card form-card">
        <form action="{{ route('buku.update', $buku->id) }}" method="POST">
            @csrf
            @method('PUT')
            @include('buku._form')
            <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
            <a href="{{ route('buku.index') }}" class="btn btn-secondary">Batal</a>
        </form>
    </div>
@endsection