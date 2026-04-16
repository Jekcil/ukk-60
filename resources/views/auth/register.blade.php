@extends('layouts.app')

@section('content')
<div class="auth-container">
    <div class="auth-box">

        {{-- HEADER --}}
        <div class="auth-header">
            <div class="auth-icon">
                <i class="fa-solid fa-user-plus"></i>
            </div>
            <h2>Daftar Anggota</h2>
            <p>Bergabunglah untuk mulai meminjam buku</p>
        </div>

        {{-- ERROR --}}
        @if($errors->any())
        <div class="alert-box">
            @foreach($errors->all() as $error)
                <div class="alert-item">
                    <i class="fa-solid fa-circle-xmark"></i>
                    <span>{{ $error }}</span>
                </div>
            @endforeach
        </div>
        @endif

        {{-- FORM --}}
        <form action="{{ route('register') }}" method="POST" class="auth-form">
            @csrf

            <div class="form-group">
                <label>Nama Lengkap</label>
                <div class="input-group">
                    <i class="fa-regular fa-user"></i>
                    <input type="text" name="name" placeholder="Nama lengkap Anda" value="{{ old('name') }}" required>
                </div>
            </div>

            <div class="form-group">
                <label>Email</label>
                <div class="input-group">
                    <i class="fa-regular fa-envelope"></i>
                    <input type="email" name="email" placeholder="Email@sekolah.com" value="{{ old('email') }}" required>
                </div>
            </div>

            <div class="row-2">
                <div class="form-group">
                    <label>Password</label>
                    <input type="password" name="password" placeholder="Masukan password" required>
                </div>

                <div class="form-group">
                    <label>Konfirmasi</label>
                    <input type="password" name="password_confirmation" placeholder="Ulangi password" required>
                </div>
            </div>

            <button type="submit" class="btn-submit">
                Buat Akun
                <i class="fa-solid fa-arrow-right"></i>
            </button>
        </form>

        {{-- FOOTER --}}
        <div class="auth-footer">
            Sudah memiliki akun?
            <a href="{{ route('login') }}">Masuk di sini</a>
        </div>

    </div>
</div>
@endsection
