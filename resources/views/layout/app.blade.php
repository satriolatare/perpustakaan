<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Perpustakaan')</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>

<body class="@yield('body-class')">

    @auth
        <nav class="navbar">
            <div class="nav-left">
                <a class="brand" href="{{ route('beranda') }}">📚 Perpustakaan</a>
                <a class="nav-link" href="{{ route('katalog.index') }}">Katalog</a>
                @if (auth()->user()->role === 'admin')
                    <a class="nav-link" href="{{ route('kategori.index') }}">Kategori</a>
                    <a class="nav-link" href="{{ route('buku.index') }}">Buku</a>
                @endif
            </div>
            <div class="nav-right">
                <span class="nav-user">
                    {{ auth()->user()->name }}
                    <span class="badge badge-{{ auth()->user()->role }}">{{ auth()->user()->role }}</span>
                </span>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="btn btn-danger btn-sm">Logout</button>
                </form>
            </div>
        </nav>
    @endauth

    <main class="container">
        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        @yield('content')
    </main>

</body>

</html>