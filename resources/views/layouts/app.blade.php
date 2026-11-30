<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title') - UKS PPLG</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        /* Warna: #972828  #E45742  #EB7F31  #FCAD38 */
        body { background: #f7f4f1; }
        .navbar-uks { background: #972828; border-bottom: 4px solid #FCAD38; }
        .navbar-uks .nav-link { color: rgba(255,255,255,.8); }
        .navbar-uks .nav-link.active { color: #fff; border-bottom: 2px solid #FCAD38; }
        .btn-utama { background: #972828; border-color: #972828; color: #fff; }
        .btn-utama:hover { background: #E45742; border-color: #E45742; color: #fff; }
        .btn-ubah { background: #FCAD38; border-color: #FCAD38; color: #000; }
        .btn-ubah:hover { background: #EB7F31; border-color: #EB7F31; color: #fff; }
        .table thead th { background: #fdf1e3; color: #972828; border-bottom: 2px solid #EB7F31; }
        .judul { color: #972828; font-weight: 700; }
        .kartu-angka { font-size: 2rem; font-weight: 700; }
    </style>
</head>
<body>
<nav class="navbar navbar-expand navbar-dark navbar-uks mb-4">
    <div class="container">
        <a class="navbar-brand fw-bold" href="{{ route('dashboard') }}">UKS PPLG</a>
        <div class="navbar-nav">
            <a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}">Dashboard</a>
            <a class="nav-link {{ request()->routeIs('kunjungan.*') ? 'active' : '' }}" href="{{ route('kunjungan.index') }}">Kunjungan</a>
            <a class="nav-link {{ request()->routeIs('siswa.*') ? 'active' : '' }}" href="{{ route('siswa.index') }}">Siswa</a>
            <a class="nav-link {{ request()->routeIs('obat.*') ? 'active' : '' }}" href="{{ route('obat.index') }}">Obat</a>
        </div>
    </div>
</nav>

<div class="container pb-5">
    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if (session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    @yield('content')
</div>

@stack('scripts')
</body>
</html>
