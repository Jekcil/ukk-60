@extends('layouts.app')
@section('title', 'Riwayat Pinjaman')
@section('page-title', 'Riwayat Peminjaman')

@section('content')
<div class="card" style="border-radius: 20px; border: 1px solid var(--border); box-shadow: 0 4px 20px rgba(0,0,0,0.03);">
    <div class="card-header-custom" style="padding: 24px; border-bottom: 1px solid var(--border); display: flex; justify-content: space-between; align-items: center;">
        <div>
            <span class="card-title-custom" style="font-size: 18px; font-weight: 700; color: var(--sidebar-bg);">Riwayat Pinjaman Saya</span>
            <p style="margin: 0; font-size: 13px; color: var(--text-muted);">Daftar buku yang sedang dan telah Anda pinjam</p>
        </div>
        <div style="background: #f8fafc; border: 1px solid var(--border); padding: 8px 16px; border-radius: 12px; display: flex; align-items: center; gap: 10px;">
            <i class="fa-solid fa-circle-info" style="color: var(--primary);"></i>
            <span style="font-size: 12px; color: var(--text-main); font-weight: 500;">Maks. peminjaman 7 hari</span>
        </div>
    </div>

    <div class="card-body-custom" style="padding: 0;">
        <table class="table-custom" style="width: 100%; border-collapse: collapse;">
            <thead>
                <tr style="background: #f8fafc; border-bottom: 1px solid var(--border);">
                    <th style="padding: 16px 24px; text-align: left; font-size: 12px; text-transform: uppercase; color: var(--text-muted); width: 60px;">No</th>
                    <th style="padding: 16px 24px; text-align: left; font-size: 12px; text-transform: uppercase; color: var(--text-muted);">Buku yang Dipinjam</th>
                    <th style="padding: 16px 24px; text-align: left; font-size: 12px; text-transform: uppercase; color: var(--text-muted);">Tanggal Pinjam</th>
                    <th style="padding: 16px 24px; text-align: left; font-size: 12px; text-transform: uppercase; color: var(--text-muted);">Tenggat Kembali</th>
                    <th style="padding: 16px 24px; text-align: left; font-size: 12px; text-transform: uppercase; color: var(--text-muted);">Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse($transactions as $index => $trx)
                <tr style="border-bottom: 1px solid var(--border); transition: background 0.2s;" onmouseover="this.style.background='#f8fafc'" onmouseout="this.style.background='transparent'">
                    <td style="padding: 16px 24px; color: var(--text-muted); font-size: 13px;">{{ $index + 1 }}</td>
                    <td style="padding: 16px 24px;">
                        <div style="font-weight: 700; font-size: 14.5px; color: var(--sidebar-bg);">{{ $trx->book->title }}</div>
                        <div style="font-size: 12px; color: var(--primary); font-weight: 500;">
                            <i class="fa-solid fa-user-nib" style="font-size: 10px;"></i> {{ $trx->book->author }}
                        </div>
                    </td>
                    <td style="padding: 16px 24px;">
                        <div style="font-size: 13px; color: var(--text-main); display: flex; align-items: center; gap: 8px;">
                            <i class="fa-regular fa-calendar" style="color: var(--text-muted);"></i>
                            {{ \Carbon\Carbon::parse($trx->borrow_date)->format('d M Y') }}
                        </div>
                    </td>
                    <td style="padding: 16px 24px;">
                        <div style="font-size: 13px; color: var(--text-main); font-weight: 600;">
                            {{ \Carbon\Carbon::parse($trx->return_date)->format('d M Y') }}
                        </div>
                        @if($trx->status === 'borrowed' && now()->gt($trx->return_date))
                            <div style="font-size: 11px; color: #dc2626; font-weight: 700; margin-top: 4px; display: flex; align-items: center; gap: 4px;">
                                <i class="fa-solid fa-triangle-exclamation"></i> Melewati Batas!
                            </div>
                        @endif
                    </td>
                    <td style="padding: 16px 24px;">
                        @if($trx->status === 'borrowed')
                            <span style="background: #eff6ff; color: #2563eb; padding: 6px 14px; border-radius: 10px; font-size: 11px; font-weight: 800; border: 1px solid #dbeafe; display: inline-flex; align-items: center; gap: 6px;">
                                <span style="width: 6px; height: 6px; background: #2563eb; border-radius: 50%;"></span> DIPINJAM
                            </span>
                        @elseif($trx->status === 'returned')
                            <span style="background: #ecfdf5; color: #059669; padding: 6px 14px; border-radius: 10px; font-size: 11px; font-weight: 800; border: 1px solid #d1fae5; display: inline-flex; align-items: center; gap: 6px;">
                                <i class="fa-solid fa-check"></i> DIKEMBALIKAN
                            </span>
                        @else
                            <span style="background: #fff1f2; color: #e11d48; padding: 6px 14px; border-radius: 10px; font-size: 11px; font-weight: 800; border: 1px solid #ffe4e6; display: inline-flex; align-items: center; gap: 6px;">
                                <i class="fa-solid fa-clock"></i> TERLAMBAT
                            </span>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" style="padding: 80px 24px; text-align: center;">
                        <div style="opacity: 0.5; margin-bottom: 20px;">
                            <i class="fa-solid fa-receipt" style="font-size: 60px; color: var(--border);"></i>
                        </div>
                        <h3 style="color: var(--sidebar-bg); font-weight: 700; margin-bottom: 8px;">Belum Ada Aktivitas</h3>
                        <p style="color: var(--text-muted); margin-bottom: 24px;">Anda belum pernah meminjam buku apa pun di perpustakaan kami.</p>
                        <a href="{{ route('user.catalog') }}" class="btn-primary-custom" style="display: inline-flex; padding: 12px 24px; border-radius: 12px; text-decoration: none; gap: 10px;">
                            <i class="fa-solid fa-magnifying-glass"></i> Cari Buku Sekarang
                        </a>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
