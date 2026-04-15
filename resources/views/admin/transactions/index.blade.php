@extends('layouts.app')
@section('title', 'Sirkulasi Peminjaman')
@section('page-title', 'Sirkulasi Peminjaman')

@section('content')
<div class="card" style="border-radius: 20px; border: 1px solid var(--border); box-shadow: 0 4px 20px rgba(0,0,0,0.03);">
    <div class="card-header-custom" style="padding: 24px; border-bottom: 1px solid var(--border);">
        <div>
            <span class="card-title-custom" style="font-size: 18px; font-weight: 700; color: var(--sidebar-bg);">Semua Transaksi Peminjaman</span>
            <p style="margin: 0; font-size: 13px; color: var(--text-muted);">Pantau dan kelola arus peminjaman buku</p>
        </div>
    </div>

    <div class="card-body-custom" style="padding: 0;">
        <table class="table-custom" style="width: 100%; border-collapse: collapse;">
            <thead>
                <tr style="background: #f8fafc; border-bottom: 1px solid var(--border);">
                    <th style="padding: 16px 24px; text-align: left; font-size: 12px; text-transform: uppercase; color: var(--text-muted); width: 60px;">ID</th>
                    <th style="padding: 16px 24px; text-align: left; font-size: 12px; text-transform: uppercase; color: var(--text-muted);">Peminjam</th>
                    <th style="padding: 16px 24px; text-align: left; font-size: 12px; text-transform: uppercase; color: var(--text-muted);">Buku</th>
                    <th style="padding: 16px 24px; text-align: left; font-size: 12px; text-transform: uppercase; color: var(--text-muted);">Periode</th>
                    <th style="padding: 16px 24px; text-align: left; font-size: 12px; text-transform: uppercase; color: var(--text-muted);">Status</th>
                    <th style="padding: 16px 24px; text-align: right; font-size: 12px; text-transform: uppercase; color: var(--text-muted);">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($transactions as $trx)
                <tr style="border-bottom: 1px solid var(--border); transition: background 0.2s;" onmouseover="this.style.background='#f1f5f9'" onmouseout="this.style.background='transparent'">
                    <td style="padding: 16px 24px; color: var(--text-muted); font-size: 13px;">#{{ $trx->id }}</td>
                    <td style="padding: 16px 24px;">
                        <div style="font-weight: 700; color: var(--text-main); font-size: 14px;">{{ $trx->user->name }}</div>
                        <div style="font-size: 12px; color: var(--text-muted); display: flex; align-items: center; gap: 4px;">
                            <i class="fa-regular fa-envelope" style="font-size: 10px;"></i> {{ $trx->user->email }}
                        </div>
                    </td>
                    <td style="padding: 16px 24px;">
                        <div style="font-size: 13.5px; color: var(--sidebar-bg); font-weight: 500; max-width: 200px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">
                            {{ $trx->book->title }}
                        </div>
                        <div style="font-size: 11px; color: var(--primary);">ID Buku: {{ $trx->book->id }}</div>
                    </td>
                    <td style="padding: 16px 24px;">
                        <div style="font-size: 13px; color: var(--text-main); display: flex; align-items: center; gap: 6px;">
                            <i class="fa-regular fa-calendar" style="font-size: 11px; color: var(--text-muted);"></i>
                            {{ \Carbon\Carbon::parse($trx->borrow_date)->format('d M Y') }}
                        </div>
                        <div style="font-size: 11px; color: var(--text-muted); margin-top: 2px;">
                            s/d {{ \Carbon\Carbon::parse($trx->return_date)->format('d M Y') }}
                        </div>
                    </td>
                    <td style="padding: 16px 24px;">
                        @if($trx->status === 'borrowed')
                            <span style="background: #eff6ff; color: #2563eb; padding: 4px 12px; border-radius: 20px; font-size: 11px; font-weight: 700; border: 1px solid #dbeafe;">
                                <i class="fa-solid fa-clock-rotate-left"></i> DIPINJAM
                            </span>
                        @elseif($trx->status === 'returned')
                            <span style="background: #ecfdf5; color: #059669; padding: 4px 12px; border-radius: 20px; font-size: 11px; font-weight: 700; border: 1px solid #d1fae5;">
                                <i class="fa-solid fa-check-double"></i> KEMBALI
                            </span>
                        @else
                            <span style="background: #fef2f2; color: #dc2626; padding: 4px 12px; border-radius: 20px; font-size: 11px; font-weight: 700; border: 1px solid #fee2e2;">
                                <i class="fa-solid fa-circle-exclamation"></i> TERLAMBAT
                            </span>
                        @endif
                    </td>
                    <td style="padding: 16px 24px; text-align: right;">
                        @if($trx->status === 'borrowed')
                        <form action="{{ route('admin.transactions.return', $trx->id) }}" method="POST">
                            @csrf
                            <button type="button" class="btn-primary-custom"
                                style="padding: 8px 16px; font-size: 12px; border-radius: 8px; display: inline-flex; align-items: center; gap: 6px;"
                                data-swal-confirm
                                data-swal-title="Konfirmasi Pengembalian"
                                data-swal-text="Proses pengembalian buku dari {{ addslashes($trx->user->name) }}?"
                                data-swal-icon="question"
                                data-swal-confirm-btn="Ya, Terima Kembali"
                            >
                                <i class="fa-solid fa-arrow-rotate-left"></i> Terima Kembali
                            </button>
                        </form>
                        @else
                            <span style="font-size: 14px; color: var(--border);">
                                <i class="fa-solid fa-minus"></i>
                            </span>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" style="padding: 60px 24px; text-align: center;">
                        <div style="color: var(--text-muted);">
                            <i class="fa-solid fa-rotate" style="font-size: 40px; margin-bottom: 16px; opacity: 0.2;"></i>
                            <p style="margin: 0; font-size: 15px;">Belum ada riwayat transaksi peminjaman.</p>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div style="margin-top: 24px;">
    {{ $transactions->links('pagination::bootstrap-5') }}
</div>
@endsection
