@extends('layouts.app')
@section('title', 'Koleksi Buku')
@section('page-title', 'Koleksi Buku')

@section('content')
<div class="card" style="border-radius: 20px; border: 1px solid var(--border); box-shadow: 0 4px 20px rgba(0,0,0,0.03);">
    <div class="card-header-custom" style="padding: 24px; display: flex; justify-content: space-between; align-items: center; border-bottom: 1px solid var(--border);">
        <div>
            <span class="card-title-custom" style="font-size: 18px; font-weight: 700; color: var(--sidebar-bg);">Daftar Buku</span>
            <p style="margin: 0; font-size: 13px; color: var(--text-muted);">Kelola koleksi buku perpustakaan Anda</p>
        </div>
        <a href="{{ route('books.create') }}" class="btn-primary-custom" style="padding: 10px 20px; border-radius: 10px; display: flex; align-items: center; gap: 8px;">
            <i class="fa-solid fa-plus"></i> Tambah Buku
        </a>
    </div>

    <div class="card-body-custom" style="padding: 0;">
        <table class="table-custom" style="width: 100%; border-collapse: collapse;">
            <thead>
                <tr style="background: #f8fafc; border-bottom: 1px solid var(--border);">
                    <th style="padding: 16px 24px; text-align: left; font-size: 12px; text-transform: uppercase; color: var(--text-muted); width: 60px;">ID</th>
                    <th style="padding: 16px 24px; text-align: left; font-size: 12px; text-transform: uppercase; color: var(--text-muted);">Informasi Buku</th>
                    <th style="padding: 16px 24px; text-align: left; font-size: 12px; text-transform: uppercase; color: var(--text-muted);">Penerbit & Tahun</th>
                    <th style="padding: 16px 24px; text-align: left; font-size: 12px; text-transform: uppercase; color: var(--text-muted);">Stok</th>
                    <th style="padding: 16px 24px; text-align: right; font-size: 12px; text-transform: uppercase; color: var(--text-muted);">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($books as $book)
                <tr style="border-bottom: 1px solid var(--border); transition: background 0.2s;" onmouseover="this.style.background='#f1f5f9'" onmouseout="this.style.background='transparent'">
                    <td style="padding: 16px 24px; color: var(--text-muted); font-size: 13px;">#{{ $book->id }}</td>
                    <td style="padding: 16px 24px;">
                        <div style="font-weight: 700; color: var(--sidebar-bg); font-size: 15px;">{{ $book->title }}</div>
                        <div style="color: var(--primary); font-size: 13px; font-weight: 500;"><i class="fa-solid fa-pen-nib" style="font-size: 11px;"></i> {{ $book->author }}</div>
                    </td>
                    <td style="padding: 16px 24px;">
                        <div style="color: var(--text-main); font-size: 13px;">{{ $book->publisher }}</div>
                        <div style="color: var(--text-muted); font-size: 12px;">Tahun {{ $book->year }}</div>
                    </td>
                    <td style="padding: 16px 24px;">
                        @if($book->stock > 0)
                            <span style="background: #ecfdf5; color: #059669; padding: 4px 12px; border-radius: 20px; font-size: 12px; font-weight: 600;">
                                <i class="fa-solid fa-check-circle"></i> {{ $book->stock }} unit
                            </span>
                        @else
                            <span style="background: #fef2f2; color: #dc2626; padding: 4px 12px; border-radius: 20px; font-size: 12px; font-weight: 600;">
                                <i class="fa-solid fa-circle-xmark"></i> Habis
                            </span>
                        @endif
                    </td>
                    <td style="padding: 16px 24px; text-align: right;">
                        <div style="display: flex; justify-content: flex-end; gap: 8px;">
                            <a href="{{ route('books.edit', $book->id) }}" class="btn-icon edit" style="width: 34px; height: 34px; border-radius: 8px; background: #eff6ff; color: #2563eb; display: flex; align-items: center; justify-content: center; text-decoration: none;">
                                <i class="fa-solid fa-pen-to-square"></i>
                            </a>
                            <form action="{{ route('books.destroy', $book->id) }}" method="POST">
                                @csrf @method('DELETE')
                                <button type="button" class="btn-icon del" style="width: 34px; height: 34px; border-radius: 8px; background: #fff1f2; color: #e11d48; border: none; cursor: pointer; display: flex; align-items: center; justify-content: center;"
                                    data-swal-confirm
                                    data-swal-title="Hapus Buku?"
                                    data-swal-text="Hapus permanen '{{ $book->title }}'?"
                                    data-swal-icon="warning"
                                    data-swal-confirm-btn="Ya, Hapus!">
                                    <i class="fa-solid fa-trash-can"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" style="padding: 60px 24px; text-align: center;">
                        <div style="color: var(--text-muted);">
                            <i class="fa-solid fa-book-open" style="font-size: 40px; margin-bottom: 16px; opacity: 0.3;"></i>
                            <p style="margin: 0; font-size: 15px;">Belum ada koleksi buku.</p>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
<div style="margin-top: 24px;">{{ $books->links('pagination::bootstrap-5') }}</div>
@endsection
