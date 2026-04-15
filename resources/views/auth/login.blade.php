@extends('layouts.app')

@section('content')
<div style="display:flex; align-items:center; justify-content:center; min-height: calc(100vh - 130px);">
    <div style="width:100%; max-width:420px;">
        <div style="background:var(--white); border:1px solid var(--border); border-radius:24px; padding:40px; box-shadow:0 10px 25px -5px rgba(0,0,0,0.05);">

            <div style="text-align:center; margin-bottom:32px;">
                <div style="width:64px; height:64px; background:var(--primary-faint); border-radius:18px; display:flex; align-items:center; justify-content:center; margin:0 auto 20px; color:var(--primary);">
                    <i class="fa-solid fa-right-to-bracket" style="font-size:28px;"></i>
                </div>
                <h2 style="font-size:24px; font-weight:800; color:var(--text-main); margin:0 0 8px; letter-spacing:-0.5px;">Selamat Datang</h2>
                <p style="color:var(--text-muted); font-size:14px; margin:0;">Masuk untuk mengakses perpustakaan digital</p>
            </div>

            @if($errors->any())
            <div class="alert-custom alert-error" style="margin-bottom: 20px;">
                <i class="fa-solid fa-circle-exclamation"></i> Email atau password salah.
            </div>
            @endif

            <form action="{{ route('login') }}" method="POST">
                @csrf
                <div class="form-group">
                    <label class="form-label-custom">Alamat Email</label>
                    <div style="position:relative;">
                        <input type="email" name="email" class="form-control-custom" placeholder="email@sekolah.com" value="{{ old('email') }}" required autofocus style="padding-left:44px; width:100%;">
                        <i class="fa-regular fa-envelope" style="position:absolute; left:16px; top:50%; transform:translateY(-50%); color:var(--text-muted); font-size:14px;"></i>
                    </div>
                </div>

                <div class="form-group" style="margin-bottom:28px;">
                    <label class="form-label-custom">Password</label>
                    <div style="position:relative;">
                        <input type="password" name="password" class="form-control-custom" placeholder="••••••••" required style="padding-left:44px; width:100%;">
                        <i class="fa-solid fa-lock" style="position:absolute; left:16px; top:50%; transform:translateY(-50%); color:var(--text-muted); font-size:14px;"></i>
                    </div>
                </div>

                <button type="submit" class="btn-primary-custom" style="width:100%; justify-content:center; padding:14px; font-size:15px; border-radius:12px; display:flex; align-items:center; gap:8px;">
                    Masuk ke Akun <i class="fa-solid fa-arrow-right"></i>
                </button>
            </form>

            <div style="text-align:center; margin-top:28px; padding-top:20px; border-top:1px solid var(--border); font-size:13.5px; color:var(--text-muted);">
                Belum punya akun? <a href="{{ route('register') }}" style="color:var(--primary); font-weight:700; text-decoration:none;">Daftar sekarang</a>
            </div>
        </div>
    </div>
</div>
@endsection
