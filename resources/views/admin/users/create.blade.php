@extends('layouts.app')
@section('title', 'Tambah Anggota')
@section('page-title', 'Tambah Anggota Baru')

@section('content')
<div style="max-width: 520px; margin: 0 auto;">
    <div class="card" style="border-radius: 20px; border: 1px solid var(--border); overflow: hidden;">
        <div class="card-header-custom" style="padding: 24px; background: #f8fafc; border-bottom: 1px solid var(--border); display: flex; align-items: center; gap: 12px;">
            <div style="width: 40px; height: 40px; background: #ecfdf5; color: var(--primary); border-radius: 12px; display: flex; align-items: center; justify-content: center;">
                <i class="fa-solid fa-user-shield"></i>
            </div>
            <div>
                <span class="card-title-custom" style="font-size: 17px; font-weight: 700; color: var(--sidebar-bg);">Registrasi Anggota</span>
                <p style="margin: 0; font-size: 12px; color: var(--text-muted);">Lengkapi data kredensial anggota</p>
            </div>
        </div>

        <div class="card-body-custom" style="padding: 32px;">
            <form action="{{ route('users.store') }}" method="POST">
                @csrf
                <div class="form-group" style="margin-bottom: 20px;">
                    <label class="form-label-custom">Nama Lengkap Anggota</label>
                    <div style="position: relative;">
                        <i class="fa-regular fa-user" style="position: absolute; left: 14px; top: 50%; transform: translateY(-50%); color: var(--text-muted);"></i>
                        <input type="text" name="name" class="form-control-custom" style="padding-left: 40px;" placeholder="Masukkan nama sesuai identitas" required>
                    </div>
                </div>

                <div class="form-group" style="margin-bottom: 20px;">
                    <label class="form-label-custom">Alamat Email Aktif</label>
                    <div style="position: relative;">
                        <i class="fa-regular fa-envelope" style="position: absolute; left: 14px; top: 50%; transform: translateY(-50%); color: var(--text-muted);"></i>
                        <input type="email" name="email" class="form-control-custom" style="padding-left: 40px;" placeholder="nama@email.com" required>
                    </div>
                </div>

                <div class="form-group" style="margin-bottom: 32px;">
                    <label class="form-label-custom">Password Default</label>
                    <div style="position: relative;">
                        <i class="fa-solid fa-lock" style="position: absolute; left: 14px; top: 50%; transform: translateY(-50%); color: var(--text-muted);"></i>
                        <input type="password" name="password" class="form-control-custom" style="padding-left: 40px;" placeholder="••••••••" required>
                    </div>
                    <small style="display: block; margin-top: 8px; font-size: 11px; color: var(--text-muted); line-height: 1.4;">
                        <i class="fa-solid fa-circle-info"></i> Member dapat mengganti password ini setelah login pertama kali.
                    </small>
                </div>

                <div style="display: flex; gap: 12px; border-top: 1px solid var(--border); padding-top: 24px;">
                    <button type="submit" class="btn-primary-custom" style="flex: 2; justify-content: center; padding: 12px; border-radius: 10px; gap: 8px;">
                        <i class="fa-solid fa-check"></i> Daftarkan Anggota
                    </button>
                    <a href="{{ route('users.index') }}" class="btn-secondary-custom" style="flex: 1; justify-content: center; padding: 12px; border-radius: 10px;">
                        Batal
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
