<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Sistem Manajemen Laundry</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="{{ asset('css/app.css') }}" rel="stylesheet">
</head>
<body>
<div class="d-md-flex min-vh-100">
    @auth
    <nav class="sidebar p-3 d-flex flex-column">
        <h5 class="text-white mb-4">Laundry</h5>
        <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'aktif' : '' }}">Beranda</a>
        <a href="{{ route('transaksi.create') }}" class="{{ request()->routeIs('transaksi.create') ? 'aktif' : '' }}">Tambah transaksi</a>
        <a href="{{ route('transaksi.index') }}" class="{{ request()->routeIs('transaksi.index') ? 'aktif' : '' }}">Transaksi</a>
        @if (auth()->user()->role === 'admin')
            <a href="{{ route('karyawan') }}" class="{{ request()->routeIs('karyawan') ? 'aktif' : '' }}">Data karyawan</a>
            <a href="{{ route('rekap') }}" class="{{ request()->routeIs('rekap') ? 'aktif' : '' }}">Rekap</a>
        @endif
        {{-- Profil dan logout menempel di bawah sidebar --}}
        <div class="mt-auto">
            @if (auth()->user()->role === 'karyawan')
                <a href="{{ route('profil') }}" class="mb-2 {{ request()->routeIs('profil') ? 'aktif' : '' }}">Profil</a>
            @endif
            <form method="post" action="{{ route('logout') }}">@csrf
                <button class="btn btn-danger w-100">Logout</button>
            </form>
        </div>
    </nav>
    @endauth
    <main class="flex-grow-1 p-4">@yield('isi')</main>
</div>
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
    // Kirim token CSRF di setiap request AJAX
    $.ajaxSetup({ headers: { 'X-CSRF-TOKEN': $('meta[name=csrf-token]').attr('content') } });
</script>
@stack('js')
</body>
</html>
