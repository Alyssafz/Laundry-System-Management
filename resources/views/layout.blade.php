<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Sistem Manajemen Laundry</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    {{-- ?v= agar browser mengambil CSS terbaru --}}
    <link href="{{ asset('css/app.css') }}?v={{ filemtime(public_path('css/app.css')) }}" rel="stylesheet">
</head>
<body>
<div class="d-md-flex min-vh-100">
    @auth
    @php
        $menu = [['dashboard', 'house', 'Beranda'], ['transaksi.create', 'plus-square', 'Tambah transaksi'], ['transaksi.index', 'receipt', 'Transaksi']];
        if (auth()->user()->role === 'admin') {
            array_push($menu, ['karyawan', 'people', 'Data karyawan'], ['rekap', 'bar-chart', 'Rekap']);
        }
    @endphp
    <nav class="sidebar d-flex flex-column">
        <div class="logo">FM</div>
        @foreach ($menu as [$route, $ikon, $nama])
            <a href="{{ route($route) }}" title="{{ $nama }}" class="{{ request()->routeIs($route) ? 'aktif' : '' }}"><i class="bi bi-{{ $ikon }}"></i></a>
        @endforeach
        {{-- Profil dan logout menempel di bawah sidebar --}}
        <div class="mt-auto">
            @if (auth()->user()->role === 'karyawan')
                <a href="{{ route('profil') }}" title="Profil" class="{{ request()->routeIs('profil') ? 'aktif' : '' }}"><i class="bi bi-person-circle"></i></a>
            @endif
            <form method="post" action="{{ route('logout') }}">@csrf
                <button class="keluar" title="Logout"><i class="bi bi-power"></i></button>
            </form>
        </div>
    </nav>
    @endauth
    <main class="flex-grow-1">
        @auth
            <div class="info-user">
                <span class="pill">Username: {{ auth()->user()->name }} – Periode: {{ now()->format('m / Y') }}</span>
                <span class="avatar">{{ strtoupper(mb_substr(auth()->user()->name, 0, 1)) }}</span>
            </div>
        @endauth
        @yield('isi')
    </main>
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
