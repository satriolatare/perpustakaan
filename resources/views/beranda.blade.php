@extends('layout.app')
@section('title', 'Beranda')
@section('content')
    <div class="card">
        <h2>Halo, {{ auth()->user()->name }} 👋</h2>
        <p class="muted">Anda masuk sebagai <strong>{{ auth()->user()->role }}</strong>.</p>

        @if (auth()->user()->role === 'admin')
            <a href="{{ route('admin.tes') }}" class="btn btn-primary">Halaman khusus admin (uji)</a>
        @endif
    </div>
@endsection