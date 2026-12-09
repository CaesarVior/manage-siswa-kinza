<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Manajemen Data Siswa')</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
    <input type="checkbox" id="sidebar-toggle" class="sidebar-checkbox">

    <div class="app-shell">
        <label for="sidebar-toggle" class="sidebar-overlay"></label>

        <aside class="sidebar">
            <div class="sidebar-header">
                <div class="brand-mark">MS</div>
                <div>
                    <span class="brand-title">Manajemen Siswa</span>
                    <span class="brand-subtitle">Sistem Akademik</span>
                </div>
            </div>

            <nav class="sidebar-nav">
                <a href="{{ route('dashboard') }}" class="nav-link {{ request()->routeIs('dashboard') ? 'is-active' : '' }}">
                    Dashboard
                </a>
                <a href="{{ route('siswa.index') }}" class="nav-link {{ request()->routeIs('siswa.index', 'siswa.show', 'siswa.edit') ? 'is-active' : '' }}">
                    Data Siswa
                </a>
                <a href="{{ route('siswa.create') }}" class="nav-link {{ request()->routeIs('siswa.create') ? 'is-active' : '' }}">
                    Tambah Siswa
                </a>
            </nav>

            <div class="sidebar-footer">&copy; {{ date('Y') }} Manajemen Data Siswa</div>
        </aside>

        <div class="main-wrapper">
            <header class="topbar">
                <div class="topbar-left">
                    <label for="sidebar-toggle" class="mobile-menu-btn">&#9776;</label>
                    <div>
                        <h1 class="page-title">@yield('page-title', 'Dashboard')</h1>
                        @hasSection('page-subtitle')
                            <p class="page-subtitle">@yield('page-subtitle')</p>
                        @endif
                    </div>
                </div>

                <div class="topbar-actions">
                    @yield('topbar-actions')
                </div>
            </header>

            <main class="content">
                @if (session('success'))
                    <div class="alert alert-success">{{ session('success') }}</div>
                @endif

                @if ($errors->any())
                    <div class="alert alert-danger">
                        Terdapat kesalahan pada data yang dimasukkan. Silakan periksa kembali kolom yang ditandai merah.
                    </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>
</body>
</html>
