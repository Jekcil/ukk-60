<!DOCTYPE html>
<html lang="id">

<head>
            <meta charset="UTF-8">
            <meta name="viewport" content="width=device-width, initial-scale=1.0">
            <title>@yield('title', 'Perpustakaan Digital')</title>
            <link rel="preconnect" href="https://fonts.googleapis.com">
            <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
            <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap"
                        rel="stylesheet">
            <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
            <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
            <link href="{{ asset('vendor/fontawesome/css/all.min.css') }}" rel="stylesheet">
            <style>

                        .auth-container {
                        min-height: calc(100vh - 120px);
                        display: flex;
                        align-items: center;
                        justify-content: center;

                        }

                        .auth-box {
                            width: 100%;
                            max-width: 460px;
                            background: #fff;
                            border-radius: 20px;
                            padding: 36px;
                            box-shadow: 0 20px 50px rgba(0,0,0,0.08);
                            animation: fadeIn 0.4s ease;
                        }

                        @keyframes fadeIn {
                            from { opacity: 0; transform: translateY(15px); }
                            to { opacity: 1; transform: translateY(0); }
                        }

                        /* HEADER */
                        .auth-header {
                            text-align: center;
                            margin-bottom: 28px;
                        }

                        .auth-icon {
                            width: 60px;
                            height: 60px;
                            background: #eef2ff;
                            color: #4f46e5;
                            border-radius: 16px;
                            display: flex;
                            align-items: center;
                            justify-content: center;
                            margin: 0 auto 16px;
                            font-size: 22px;
                        }

                        .auth-header h2 {
                            font-weight: 700;
                            margin-bottom: 6px;
                        }

                        .auth-header p {
                            font-size: 14px;
                            color: #777;
                        }

                        /* FORM */
                        .form-group {
                            margin-bottom: 18px;
                        }

                        .form-group label {
                            font-size: 13px;
                            font-weight: 600;
                            margin-bottom: 6px;
                            display: block;
                        }

                        .input-group {
                            position: relative;
                        }

                        .input-group i {
                            position: absolute;
                            left: 14px;
                            top: 50%;
                            transform: translateY(-50%);
                            color: #aaa;
                        }

                        .input-group input {
                            width: 100%;
                            padding: 12px 14px 12px 40px;
                            border-radius: 10px;
                            border: 1px solid #ddd;
                            transition: 0.2s;
                        }

                        input {
                            width: 100%;
                            padding: 12px;
                            border-radius: 10px;
                            border: 1px solid #ddd;
                            transition: 0.2s;
                        }

                        input:focus {
                            border-color: #4f46e5;
                            outline: none;
                            box-shadow: 0 0 0 3px rgba(79,70,229,0.15);
                        }

                        /* GRID */
                        .row-2 {
                            display: flex;
                            gap: 10px;
                        }

                        /* BUTTON */
                        .btn-submit {
                            width: 100%;
                            padding: 13px;
                            border: none;
                            border-radius: 12px;
                            background: linear-gradient(135deg, #4f46e5, #6366f1);
                            color: white;
                            font-weight: 600;
                            margin-top: 10px;
                            display: flex;
                            justify-content: center;
                            gap: 8px;
                            cursor: pointer;
                            transition: 0.2s;
                        }

                        .btn-submit:hover {
                            transform: translateY(-1px);
                            box-shadow: 0 10px 20px rgba(79,70,229,0.25);
                        }

                        /* FOOTER */
                        .auth-footer {
                            margin-top: 22px;
                            text-align: center;
                            font-size: 13px;
                        }

                        .auth-footer a {
                            color: #4f46e5;
                            font-weight: 600;
                            text-decoration: none;
                        }

                        /* ALERT */
                        .alert-box {
                            background: #fee2e2;
                            padding: 12px;
                            border-radius: 10px;
                            margin-bottom: 18px;
                        }

                        .alert-item {
                            display: flex;
                            gap: 8px;
                            font-size: 13px;
                            color: #b91c1c;
                        }


                        :root {
                                    /* Tema Biru Modern */
                                    --primary: #0062ff;
                                    --primary-dark: #004cc5;
                                    --primary-light: #3381ff;
                                    --primary-faint: #f0f7ff;
                                    --sidebar-w: 260px;
                                    --topbar-h: 64px;
                                    --text-main: #1a2b4b;
                                    --text-muted: #64748b;
                                    --border: #eef2f7;
                                    --bg-body: #f8fafc;
                                    --white: #ffffff;
                                    --success: #10b981;
                                    --warning: #f59e0b;
                                    --danger: #ef4444;
                        }

                        * {
                                    box-sizing: border-box;
                        }

                        body {
                                    font-family: 'Plus Jakarta Sans', sans-serif;
                                    background: var(--bg-body);
                                    color: var(--text-main);
                                    margin: 0;
                        }

                        /* ═══════════ SIDEBAR ═══════════ */
                        .sidebar {
                                    position: fixed;
                                    top: 0;
                                    left: 0;
                                    width: var(--sidebar-w);
                                    height: 100vh;
                                    background: #1e293b;
                                    /* Biru Gelap Slate untuk Sidebar agar Kontras */
                                    display: flex;
                                    flex-direction: column;
                                    z-index: 1000;
                                    transition: transform .3s ease;
                        }

                        .sidebar-brand {
                                    display: flex;
                                    align-items: center;
                                    gap: 12px;
                                    padding: 24px 20px;
                                    border-bottom: 1px solid rgba(255, 255, 255, 0.05);
                                    text-decoration: none;
                        }

                        .brand-logo {
                                    width: 38px;
                                    height: 38px;
                                    object-fit: contain;
                                    flex-shrink: 0;
                        }

                        .brand-text {
                                    line-height: 1.2;
                        }

                        .brand-text .name {
                                    color: #fff;
                                    font-weight: 700;
                                    font-size: 15px;
                                    letter-spacing: 0.5px;
                        }

                        .brand-text .sub {
                                    color: rgba(255, 255, 255, .4);
                                    font-size: 11px;
                                    font-weight: 400;
                        }

                        .sidebar-nav {
                                    flex: 1;
                                    padding: 16px 12px;
                                    overflow-y: auto;
                        }

                        .nav-section-label {
                                    font-size: 10px;
                                    font-weight: 700;
                                    letter-spacing: 1.2px;
                                    text-transform: uppercase;
                                    color: rgba(255, 255, 255, .25);
                                    padding: 12px 10px 6px;
                                    margin-top: 8px;
                        }

                        .nav-link-custom {
                                    display: flex;
                                    align-items: center;
                                    gap: 11px;
                                    padding: 10px 14px;
                                    border-radius: 10px;
                                    color: rgba(255, 255, 255, .6);
                                    font-size: 14px;
                                    font-weight: 500;
                                    text-decoration: none;
                                    transition: all .2s;
                                    margin-bottom: 4px;
                        }

                        .nav-link-custom i {
                                    font-size: 16px;
                                    width: 20px;
                                    text-align: center;
                                    flex-shrink: 0;
                        }

                        .nav-link-custom:hover {
                                    background: rgba(255, 255, 255, .05);
                                    color: #fff;
                        }

                        .nav-link-custom.active {
                                    background: var(--primary);
                                    color: #fff;
                                    box-shadow: 0 4px 12px rgba(0, 98, 255, .3);
                        }

                        .sidebar-footer {
                                    padding: 16px 12px;
                                    border-top: 1px solid rgba(255, 255, 255, .05);
                        }

                        .user-card {
                                    display: flex;
                                    align-items: center;
                                    gap: 10px;
                                    padding: 12px;
                                    border-radius: 12px;
                                    background: rgba(255, 255, 255, .04);
                        }

                        .user-avatar {
                                    width: 36px;
                                    height: 36px;
                                    border-radius: 10px;
                                    background: var(--primary);
                                    display: flex;
                                    align-items: center;
                                    justify-content: center;
                                    font-size: 14px;
                                    font-weight: 700;
                                    color: #fff;
                                    flex-shrink: 0;
                        }

                        .user-info .u-name {
                                    color: #fff;
                                    font-size: 13px;
                                    font-weight: 600;
                        }

                        .user-info .u-role {
                                    color: rgba(255, 255, 255, .4);
                                    font-size: 11px;
                                    text-transform: capitalize;
                        }

                        .btn-logout {
                                    display: flex;
                                    align-items: center;
                                    gap: 8px;
                                    background: none;
                                    border: none;
                                    color: rgba(255, 255, 255, 0.4);
                                    font-size: 13px;
                                    cursor: pointer;
                                    padding: 10px;
                                    border-radius: 8px;
                                    width: 100%;
                                    margin-top: 8px;
                                    transition: all .2s;
                                    font-family: inherit;
                        }

                        .btn-logout:hover {
                                    background: rgba(239, 68, 68, 0.1);
                                    color: #fca5a5;
                        }

                        /* ═══════════ MAIN WRAPPER ═══════════ */
                        .main-wrapper {
                                    margin-left: var(--sidebar-w);
                                    min-height: 100vh;
                                    display: flex;
                                    flex-direction: column;
                        }

                        .topbar {
                                    background: var(--white);
                                    border-bottom: 1px solid var(--border);
                                    height: var(--topbar-h);
                                    display: flex;
                                    align-items: center;
                                    justify-content: space-between;
                                    padding: 0 32px;
                                    position: sticky;
                                    top: 0;
                                    z-index: 100;
                        }

                        .topbar-title {
                                    font-size: 16px;
                                    font-weight: 700;
                                    color: var(--text-main);
                        }

                        .topbar-right {
                                    display: flex;
                                    align-items: center;
                                    gap: 12px;
                        }

                        .page-content {
                                    padding: 32px;
                                    flex: 1;
                        }

                        /* ═══════════ UI COMPONENTS ═══════════ */
                        .card {
                                    border: 1px solid var(--border) !important;
                                    border-radius: 16px !important;
                                    box-shadow: 0 2px 10px rgba(0, 0, 0, .02) !important;
                                    background: var(--white);
                        }

                        .btn-primary-custom {
                                    background: var(--primary);
                                    color: #fff;
                                    border: none;
                                    border-radius: 10px;
                                    padding: 10px 20px;
                                    font-size: 13.5px;
                                    font-weight: 600;
                                    display: inline-flex;
                                    align-items: center;
                                    gap: 8px;
                                    transition: 0.3s;
                                    text-decoration: none;
                        }

                        .btn-primary-custom:hover {
                                    background: var(--primary-dark);
                                    box-shadow: 0 4px 15px rgba(0, 98, 255, .25);
                                    color: #fff;
                                    transform: translateY(-1px);
                        }

                        .btn-secondary-custom {
                                    background: #fff;
                                    color: var(--text-muted);
                                    border: 1px solid var(--border);
                                    border-radius: 10px;
                                    padding: 10px 20px;
                                    font-size: 13.5px;
                                    font-weight: 600;
                                    transition: 0.3s;
                                    text-decoration: none;
                                    display: inline-flex;
                                    align-items: center;
                                    gap: 8px;
                        }

                        .btn-secondary-custom:hover {
                                    background: #f8fafc;
                                    color: var(--primary);
                                    border-color: var(--primary);
                        }

                        .stat-icon.primary {
                                    background: var(--primary-faint);
                                    color: var(--primary);
                        }

                        .form-control-custom:focus {
                                    border-color: var(--primary);
                                    box-shadow: 0 0 0 4px rgba(0, 98, 255, 0.1);
                        }

                        /* ═══════════ ALERTS ═══════════ */
                        .alert-custom {
                                    padding: 14px 20px;
                                    border-radius: 12px;
                                    font-size: 14px;
                                    font-weight: 500;
                                    display: flex;
                                    align-items: center;
                                    gap: 12px;
                                    margin-bottom: 24px;
                                    border: 1px solid transparent;
                        }

                        .alert-success {
                                    background: #ecfdf5;
                                    color: #065f46;
                                    border-color: #d1fae5;
                        }

                        .alert-error {
                                    background: #fef2f2;
                                    color: #991b1b;
                                    border-color: #fee2e2;
                        }
            </style>
</head>

<body>

            @auth
                        <div class="sidebar" id="sidebar">
                                    <a class="sidebar-brand" href="#">
                                                {{--  --}}
                                                <div
                                                            style="width:38px; height:38px; background:var(--primary); border-radius:10px; display:flex; align-items:center; justify-content:center; color:white; font-size:20px;">
                                                            <i class="fa-solid fa-book-bookmark"></i>
                                                </div>
                                                <div class="brand-text">
                                                            <div class="name">STORYBOOK</div>
                                                            <div class="sub">Digital Library</div>
                                                </div>
                                    </a>

                                    <nav class="sidebar-nav">
                                                @if (Auth::user()->role === 'admin')
                                                            <div class="nav-section-label">Menu Utama</div>
                                                            <a href="{{ route('admin.dashboard') }}"
                                                                        class="nav-link-custom {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                                                                        <i class="fa-solid fa-grid-2"></i> Dashboard
                                                            </a>

                                                            <div class="nav-section-label">Manajemen</div>
                                                            <a href="{{ route('books.index') }}"
                                                                        class="nav-link-custom {{ request()->routeIs('books.*') ? 'active' : '' }}">
                                                                        <i class="fa-solid fa-book-open"></i> Data Buku
                                                            </a>
                                                            <a href="{{ route('users.index') }}"
                                                                        class="nav-link-custom {{ request()->routeIs('users.*') ? 'active' : '' }}">
                                                                        <i class="fa-solid fa-user-group"></i> Anggota
                                                            </a>

                                                            <div class="nav-section-label">Sirkulasi</div>
                                                            <a href="{{ route('admin.transactions.index') }}"
                                                                        class="nav-link-custom {{ request()->routeIs('admin.transactions.*') ? 'active' : '' }}">
                                                                        <i class="fa-solid fa-exchange"></i> Transaksi
                                                            </a>
                                                @else
                                                            <div class="nav-section-label">Menu</div>
                                                            <a href="{{ route('user.dashboard') }}"
                                                                        class="nav-link-custom {{ request()->routeIs('user.dashboard') ? 'active' : '' }}">
                                                                        <i class="fa-solid fa-house-chimney"></i> Dashboard
                                                            </a>
                                                            <a href="{{ route('user.catalog') }}"
                                                                        class="nav-link-custom {{ request()->routeIs('user.catalog') ? 'active' : '' }}">
                                                                        <i class="fa-solid fa-search"></i> Cari Buku
                                                            </a>

                                                            <div class="nav-section-label">Aktivitas</div>
                                                            <a href="{{ route('user.transactions.history') }}"
                                                                        class="nav-link-custom {{ request()->routeIs('user.transactions.*') ? 'active' : '' }}">
                                                                        <i class="fa-solid fa-history"></i> Riwayat Pinjam
                                                            </a>
                                                @endif
                                    </nav>

                                    <div class="sidebar-footer">
                                                <div class="user-card">
                                                            <div class="user-avatar">
                                                                        {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}</div>
                                                            <div class="user-info" style="flex:1; min-width:0">
                                                                        <div class="u-name text-truncate">{{ Auth::user()->name }}
                                                                        </div>
                                                                        <div class="u-role">{{ Auth::user()->role }}</div>
                                                            </div>
                                                </div>
                                                <form action="{{ route('logout') }}" method="POST">
                                                            @csrf
                                                            <button type="submit" class="btn-logout">
                                                                        <i class="fa-solid fa-power-off"></i> Keluar Aplikasi
                                                            </button>
                                                </form>
                                    </div>
                        </div>

                        <div class="main-wrapper">
                                    <div class="topbar">
                                                <span class="topbar-title">@yield('page-title', 'Dashboard')</span>
                                                <div class="topbar-right">
                                                            <div
                                                                        style="background: var(--bg-body); padding: 6px 14px; border-radius: 8px; border: 1px solid var(--border);">
                                                                        <i class="bi bi-calendar3 me-2"
                                                                                    style="color: var(--primary);"></i>
                                                                        <span
                                                                                    style="font-size:12.5px; font-weight:600; color:var(--text-main);">{{ now()->isoFormat('D MMMM YYYY') }}</span>
                                                            </div>
                                                </div>
                                    </div>

                                    <div class="page-content">
                                                @yield('content')
                                    </div>
                        </div>
            @else
                        {{-- Layout Public (Login/Register) dengan sentuhan Biru --}}
                        <div style="min-height:100vh; background: linear-gradient(135deg, #f8fafc 0%, #eef2f7 100%);">
                                    <nav
                                                style="background:var(--white); border-bottom:1px solid var(--border); padding: 0 40px; height:70px; display:flex; align-items:center; justify-content:space-between; position:sticky; top:0; z-index:100;">
                                                <a href="/"
                                                            style="display:flex; align-items:center; gap:12px; text-decoration:none;">
                                                            <div
                                                                        style="width:34px; height:34px; background:var(--primary); border-radius:8px; display:flex; align-items:center; justify-content:center; color:white;">
                                                                        <i class="fa-solid fa-book"></i>
                                                            </div>
                                                            <span
                                                                        style="font-weight:800; color:var(--text-main); font-size:18px; letter-spacing:-0.5px;">StoryBook</span>
                                                </a>
                                                <div style="display:flex; gap:12px;">
                                                            <a href="{{ route('login') }}" class="btn-secondary-custom">Masuk</a>
                                                            <a href="{{ route('register') }}" class="btn-primary-custom">Daftar
                                                                        Akun</a>
                                                </div>
                                    </nav>
                                    <div style="padding: 40px 20px;">
                                                @yield('content')
                                    </div>
                        </div>
            @endauth

            <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
            <script src="{{ asset('vendor/sweetalert2/sweetalert2.all.min.js') }}"></script>
            <script>
                        // Konfigurasi SweetAlert2 disesuaikan dengan warna Biru (#0062ff)
                        const SwalCustom = Swal.mixin({
                                    confirmButtonColor: '#0062ff',
                                    cancelButtonColor: '#64748b',
                                    customClass: {
                                                popup: 'swal-popup-custom',
                                                title: 'swal-title-custom',
                                                htmlContainer: 'swal-text-custom',
                                                confirmButton: 'swal-btn-confirm',
                                                cancelButton: 'swal-btn-cancel',
                                    }
                        });

                        document.addEventListener('DOMContentLoaded', function() {
                                    // Handler tombol konfirmasi SweetAlert
                                    document.querySelectorAll('[data-swal-confirm]').forEach(function(btn) {
                                                btn.addEventListener('click',
                                                            function(
                                                            e) {
                                                                        e
                                                            .preventDefault();
                                                                        const form = btn
                                                                                    .closest(
                                                                                                'form');
                                                                        const title =
                                                                                    btn
                                                                                    .dataset
                                                                                    .swalTitle ||
                                                                                    'Yakin?';
                                                                        const text = btn
                                                                                    .dataset
                                                                                    .swalText ||
                                                                                    'Tindakan ini tidak dapat dibatalkan.';
                                                                        const icon = btn
                                                                                    .dataset
                                                                                    .swalIcon ||
                                                                                    'warning';
                                                                        const confirm =
                                                                                    btn
                                                                                    .dataset
                                                                                    .swalConfirm ||
                                                                                    'Ya, Lanjutkan';

                                                                        SwalCustom.fire({
                                                                                                title: title,
                                                                                                text: text,
                                                                                                icon: icon,
                                                                                                showCancelButton: true,
                                                                                                confirmButtonText: confirm,
                                                                                                cancelButtonText: 'Batal',
                                                                                                reverseButtons: true,
                                                                                    })
                                                                                    .then(function(
                                                                                                result) {
                                                                                                if (result.isConfirmed &&
                                                                                                            form
                                                                                                            ) {
                                                                                                            form
                                                                                                .submit();
                                                                                                }
                                                                                    });
                                                            });
                                    });

                                    // Flash message success menggunakan Toast
                                    @if (session('success'))
                                                Swal.fire({
                                                            toast: true,
                                                            position: 'top-end',
                                                            icon: 'success',
                                                            title: @json(session('success')),
                                                            showConfirmButton: false,
                                                            timer: 3000,
                                                            timerProgressBar: true,
                                                            background: '#ffffff',
                                                            iconColor: '#10b981',
                                                });
                                    @endif

                                    // Flash message error
                                    @if (session('error'))
                                                Swal.fire({
                                                            toast: true,
                                                            position: 'top-end',
                                                            icon: 'error',
                                                            title: @json(session('error')),
                                                            showConfirmButton: false,
                                                            timer: 4000,
                                                            timerProgressBar: true,
                                                            background: '#ffffff',
                                                            iconColor: '#ef4444',
                                                });
                                    @endif
                        });
            </script>

            <style>
                        /* CSS Tambahan untuk SweetAlert agar selaras */
                        .swal-popup-custom {
                                    border-radius: 20px !important;
                                    padding: 20px !important;
                        }

                        .swal-title-custom {
                                    font-size: 20px !important;
                                    color: #1a2b4b !important;
                        }

                        .swal-btn-confirm {
                                    padding: 10px 24px !important;
                                    border-radius: 10px !important;
                                    font-weight: 600 !important;
                        }

                        .swal-btn-cancel {
                                    padding: 10px 24px !important;
                                    border-radius: 10px !important;
                                    font-weight: 600 !important;
                        }
            </style>

</body>

</html>
