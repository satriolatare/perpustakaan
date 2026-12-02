@extends('layout.app')
@section('title', 'Login')
@section('body-class', 'auth-page')
@section('content')
    <div class="auth-card">
        <div class="auth-logo">📚</div>
        <h2>Perpustakaan</h2>
        <p class="muted">Silakan masuk untuk melanjutkan</p>

        @if ($errors->any())
            <div class="alert alert-danger">{{ $errors->first() }}</div>
        @endif

        <form action="/login" method="POST">
            @csrf
            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" value="{{ old('email') }}" required>
            </div>
            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" required>
            </div>
            <button type="submit" class="btn btn-primary btn-block">Masuk</button>
        </form>
    </div>
@endsection