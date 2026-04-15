@extends('layouts.app')

@section('content')
{{-- Menambahkan sedikit custom CSS untuk transisi dan efek hover --}}
<style>
    .hero-gradient {
        background: linear-gradient(135deg, #ffffff 0%, #f0f7ff 100%);
        border-radius: 30px;
        margin-bottom: 40px;
    }
    .card-hover:hover {
        transform: translateY(-5px);
        transition: all 0.3s ease;
        box-shadow: 0 10px 20px rgba(0, 123, 255, 0.1);
    }
    .btn-main {
        background-color: #0062ff;
        color: white !important;
        transition: 0.3s;
        border: none;
    }
    .btn-main:hover {
        background-color: #004cc5;
        box-shadow: 0 4px 12px rgba(0, 98, 255, 0.3);
    }
    .btn-outline {
        border: 2px solid #0062ff;
        color: #0062ff !important;
        transition: 0.3s;
    }
    .btn-outline:hover {
        background-color: #f0f7ff;
    }
</style>

<div style="max-width: 1100px; margin: 0 auto; padding: 20px;">

    {{-- Hero Section --}}
    <div class="hero-gradient" style="text-align:center; padding: 80px 20px;">
        <div style="display:inline-flex; align-items:center; gap:8px; background:#e1eeff; color:#0062ff; font-size:12px; font-weight:700; padding:8px 18px; border-radius:50px; margin-bottom:24px; letter-spacing:1px; text-transform: uppercase;">
            <i class="fa-solid fa-graduation-cap"></i> E-Library Center
        </div>
        <h1 style="font-size: 3.2rem; font-weight:800; color:#1a2b4b; line-height:1.1; margin-bottom:20px; letter-spacing:-1px;">
            Akses Pengetahuan Tanpa Batas<br>
            <span style="color: #0062ff;">Dalam Genggaman Anda</span>
        </h1>
        <p style="color:#5e718d; font-size:18px; max-width:600px; margin:0 auto 35px; line-height:1.8;">
            Tingkatkan literasi sekolah dengan sistem manajemen perpustakaan pintar. Cari, pinjam, dan pelajari buku favorit Anda dengan lebih mudah.
        </p>
        <div style="display:flex; justify-content:center; gap:15px; flex-wrap:wrap;">
            <a href="{{ route('register') }}" class="btn-main" style="padding: 14px 32px; font-size:16px; border-radius:12px; text-decoration:none; font-weight:600;">
                <i class="bi bi-rocket-takeoff-fill"></i> Mulai Sekarang
            </a>
            <a href="{{ route('login') }}" class="btn-outline" style="padding: 14px 32px; font-size:16px; border-radius:12px; text-decoration:none; font-weight:600;">
                <i class="bi bi-door-open"></i> Masuk Perpustakaan
            </a>
        </div>
    </div>

    {{-- Stats Cards --}}
    <div style="display:grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap:20px; margin-bottom:80px;">
        <div class="card-hover" style="background:#fff; border:1px solid #eef2f7; border-radius:20px; padding:30px; text-align:center;">
            <div style="font-size:42px; font-weight:800; color:#0062ff;">{{ $bookCount ?? 0 }}</div>
            <div style="font-size:14px; color:#64748b; font-weight:600; text-transform:uppercase; margin-top:8px;">Katalog Buku</div>
        </div>
        <div class="card-hover" style="background:#fff; border:1px solid #eef2f7; border-radius:20px; padding:30px; text-align:center;">
            <div style="font-size:42px; font-weight:800; color:#10b981;">{{ $userCount ?? 0 }}</div>
            <div style="font-size:14px; color:#64748b; font-weight:600; text-transform:uppercase; margin-top:8px;">Pembaca Aktif</div>
        </div>
        <div class="card-hover" style="background:#0062ff; border-radius:20px; padding:30px; text-align:center; color:#fff;">
            <div style="font-size:42px; font-weight:800; color:#fff;">7</div>
            <div style="font-size:14px; color:rgba(255,255,255,0.8); font-weight:600; text-transform:uppercase; margin-top:8px;">Hari Masa Pinjam</div>
        </div>
    </div>

    {{-- Features / Steps --}}
    <div style="text-align:center; margin-bottom:45px;">
        <h2 style="font-size:28px; font-weight:800; color:#1a2b4b; margin-bottom:10px;">Mudahnya Meminjam Buku</h2>
        <p style="color:#64748b; font-size:16px;">Sistem digital kami dirancang untuk kenyamanan belajar Anda</p>
    </div>

    <div style="display:grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap:25px; margin-bottom:100px;">
        @foreach([
            ['icon'=>'fa-solid fa-user-plus','step'=>'01','title'=>'Pendaftaran Cepat','desc'=>'Gunakan akun siswa Anda untuk mendaftar dan dapatkan identitas digital perpustakaan dalam sekejap.'],
            ['icon'=>'fa-solid fa-search','step'=>'02','title'=>'Pilih Koleksi','desc'=>'Cari buku berdasarkan kategori atau judul. Cek ketersediaan stok secara real-time tanpa harus ke rak.'],
            ['icon'=>'fa-solid fa-clock-rotate-left','step'=>'03','title'=>'Pinjam & Kembalikan','desc'=>'Pantau tanggal jatuh tempo melalui dashboard. Kembalikan buku tepat waktu untuk menjaga poin pembaca Anda.'],
        ] as $step)
        <div class="card-hover" style="background:#fff; border:1px solid #eef2f7; border-radius:20px; padding:35px; position:relative;">
            <div style="width:55px; height:55px; background:#f0f7ff; border-radius:15px; display:flex; align-items:center; justify-content:center; color:#0062ff; font-size:24px; margin-bottom:20px;">
                <i class="{{ $step['icon'] }}"></i>
            </div>
            <div style="position:absolute; top:35px; right:35px; font-size:14px; font-weight:800; color:#e2e8f0;">{{ $step['step'] }}</div>
            <h4 style="font-size:18px; font-weight:700; color:#1a2b4b; margin-bottom:12px;">{{ $step['title'] }}</h4>
            <p style="color:#64748b; font-size:14px; line-height:1.8; margin:0;">{{ $step['desc'] }}</p>
        </div>
        @endforeach
    </div>

    {{-- Footer --}}
    <div style="text-align:center; padding:40px 0; border-top:1px solid #eef2f7; color:#94a3b8; font-size:14px;">
        <p>&copy; {{ date('Y') }} <strong>Perpustakaan Digital SMK</strong>. Dikembangkan untuk efisiensi pendidikan.</p>
    </div>
</div>
@endsection
