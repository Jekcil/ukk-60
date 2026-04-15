@extends('layouts.app')
@section('title', 'Data Anggota')
@section('page-title', 'Data Anggota')

@section('content')
<div class="card" style="border-radius: 20px; border: 1px solid var(--border); box-shadow: 0 4px 20px rgba(0,0,0,0.03);">
    <div class="card-header-custom" style="padding: 24px; display: flex; justify-content: space-between; align-items: center; border-bottom: 1px solid var(--border);">
        <div>
            <span class="card-title-custom" style="font-size: 18px; font-weight: 700; color: var(--sidebar-bg);">Manajemen Anggota</span>
            <p style="margin: 0; font-size: 13px; color: var(--text-muted);">Total anggota yang terdaftar dalam sistem</p>
        </div>
        <a href="{{ route('users.create') }}" class="btn-primary-custom" style="padding: 10px 20px; border-radius: 10px; display: flex; align-items: center; gap: 8px;">
            <i class="fa-solid fa-user-plus"></i> Tambah Anggota
        </a>
    </div>

    <div class="card-body-custom" style="padding: 0;">
        <table class="table-custom" style="width: 100%; border-collapse: collapse;">
            <thead>
                <tr style="background: #f8fafc; border-bottom: 1px solid var(--border);">
                    <th style="padding: 16px 24px; text-align: left; font-size: 12px; text-transform: uppercase; color: var(--text-muted); width: 60px;">ID</th>
                    <th style="padding: 16px 24px; text-align: left; font-size: 12px; text-transform: uppercase; color: var(--text-muted);">Identitas Anggota</th>
                    <th style="padding: 16px 24px; text-align: left; font-size: 12px; text-transform: uppercase; color: var(--text-muted);">Kontak & Email</th>
                    <th style="padding: 16px 24px; text-align: left; font-size: 12px; text-transform: uppercase; color: var(--text-muted);">Tgl Bergabung</th>
                    <th style="padding: 16px 24px; text-align: right; font-size: 12px; text-transform: uppercase; color: var(--text-muted);">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($users as $user)
                <tr style="border-bottom: 1px solid var(--border); transition: background 0.2s;" onmouseover="this.style.background='#f1f5f9'" onmouseout="this.style.background='transparent'">
                    <td style="padding: 16px 24px; color: var(--text-muted); font-size: 13px;">#{{ $user->id }}</td>
                    <td style="padding: 16px 24px;">
                        <div style="display: flex; align-items: center; gap: 12px;">
                            <div style="width: 38px; height: 38px; border-radius: 12px; background: linear-gradient(135deg, var(--primary), #059669); color: white; display: flex; align-items: center; justify-content: center; font-weight: 700; font-size: 14px; box-shadow: 0 4px 10px rgba(16, 185, 129, 0.2);">
                                {{ strtoupper(substr($user->name, 0, 1)) }}
                            </div>
                            <span style="font-weight: 700; font-size: 14.5px; color: var(--sidebar-bg);">{{ $user->name }}</span>
                        </div>
                    </td>
                    <td style="padding: 16px 24px;">
                        <div style="color: var(--text-main); font-size: 13px; display: flex; align-items: center; gap: 6px;">
                            <i class="fa-regular fa-envelope" style="font-size: 11px; color: var(--text-muted);"></i>
                            {{ $user->email }}
                        </div>
                    </td>
                    <td style="padding: 16px 24px;">
                        <div style="color: var(--text-muted); font-size: 13px;">
                            <i class="fa-regular fa-calendar-check" style="margin-right: 4px;"></i>
                            {{ $user->created_at->format('d M Y') }}
                        </div>
                    </td>
                    <td style="padding: 16px 24px; text-align: right;">
                        <form action="{{ route('users.destroy', $user->id) }}" method="POST" style="display: inline-block;">
                            @csrf @method('DELETE')
                            <button type="button" class="btn-icon del" style="width: 34px; height: 34px; border-radius: 8px; background: #fff1f2; color: #e11d48; border: none; cursor: pointer; display: flex; align-items: center; justify-content: center;"
                                data-swal-confirm
                                data-swal-title="Hapus Anggota?"
                                data-swal-text="Akun {{ addslashes($user->name) }} akan dihapus secara permanen."
                                data-swal-icon="warning"
                                data-swal-confirm-btn="Ya, Hapus Anggota">
                                <i class="fa-solid fa-user-minus"></i>
                            </button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" style="padding: 60px 24px; text-align: center;">
                        <div style="color: var(--text-muted);">
                            <i class="fa-solid fa-users-slash" style="font-size: 40px; margin-bottom: 16px; opacity: 0.2;"></i>
                            <p style="margin: 0; font-size: 15px;">Belum ada anggota terdaftar.</p>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
<div style="margin-top: 24px;">{{ $users->links('pagination::bootstrap-5') }}</div>
@endsection
