@extends('layouts.app')
@section('title', 'Katalog Buku')
@section('page-title', 'Katalog Buku')

@section('content')
{{-- Alert Feedback dengan Desain Lebih Clean --}}
@if(session('success'))
    <div style="padding: 14px 20px; background: #ecfdf5; color: #065f46; border-radius: 12px; margin-bottom: 24px; border-left: 4px solid #10b981; display: flex; align-items: center; gap: 12px; box-shadow: 0 2px 10px rgba(16, 185, 129, 0.1);">
        <i class="fa-solid fa-circle-check" style="font-size: 18px;"></i>
        <span style="font-size: 14px; font-weight: 500;">{{ session('success') }}</span>
    </div>
@endif

<div style="margin-bottom: 32px; display: flex; justify-content: space-between; align-items: flex-end;">
    <div>
        <h2 style="font-size: 22px; font-weight: 800; color: var(--sidebar-bg); margin: 0 0 6px;">Eksplorasi Koleksi</h2>
        <p style="color: var(--text-muted); font-size: 14px; margin: 0;">Temukan literatur terbaik untuk mendukung studi Anda.</p>
    </div>
    <div style="font-size: 13px; color: var(--text-muted); background: #f1f5f9; padding: 6px 14px; border-radius: 20px; font-weight: 500;">
        <i class="fa-solid fa-layer-group" style="margin-right: 6px;"></i> {{ $books->total() }} Total Buku
    </div>
</div>

<div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(220px, 1fr)); gap: 28px;">
    @forelse($books as $book)
    <div class="book-card" style="background: white; border: 1px solid var(--border); border-radius: 20px; padding: 16px; display: flex; flex-direction: column; transition: all 0.3s ease; position: relative;"
         onmouseover="this.style.transform='translateY(-8px)'; this.style.boxShadow='0 12px 30px rgba(0,0,0,0.08)';"
         onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='none';">

        {{-- Badge Tahun di Pojok --}}
        <div style="position: absolute; top: 24px; right: 24px; z-index: 10; background: rgba(255,255,255,0.9); padding: 4px 10px; border-radius: 8px; font-size: 11px; font-weight: 700; color: var(--sidebar-bg); backdrop-filter: blur(4px); box-shadow: 0 2px 5px rgba(0,0,0,0.1);">
            {{ $book->year }}
        </div>

        {{-- Container Cover --}}
        <div style="height: 280px; border-radius: 14px; overflow: hidden; background: #f8fafc; margin-bottom: 16px; position: relative; box-shadow: 0 4px 15px rgba(0,0,0,0.05);">
            @if($book->cover)
                <img src="{{ asset('storage/' . $book->cover) }}" alt="{{ $book->title }}" style="width: 100%; height: 100%; object-fit: cover;">
            @else
                <div style="width: 100%; height: 100%; display: flex; flex-direction: column; align-items: center; justify-content: center; color: #cbd5e1; background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);">
                    <i class="fa-solid fa-book-open" style="font-size: 3rem; opacity: 0.5;"></i>
                    <span style="font-size: 11px; margin-top: 8px; font-weight: 600; text-transform: uppercase; letter-spacing: 1px;">No Cover</span>
                </div>
            @endif

            @if($book->stock <= 0)
                <div style="position: absolute; inset: 0; background: rgba(15, 23, 42, 0.6); display: flex; align-items: center; justify-content: center; backdrop-filter: blur(3px);">
                    <span style="background: #ef4444; color: white; padding: 6px 16px; border-radius: 8px; font-size: 12px; font-weight: 800; letter-spacing: 1px;">STOK HABIS</span>
                </div>
            @endif
        </div>

        {{-- Detail Buku --}}
        <div style="flex-grow: 1;">
            <div title="{{ $book->title }}" style="font-weight: 800; font-size: 16px; color: var(--sidebar-bg); margin-bottom: 6px; line-height: 1.4; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; height: 44px;">
                {{ $book->title }}
            </div>
            <div style="color: var(--primary); font-size: 13px; font-weight: 600; margin-bottom: 16px; display: flex; align-items: center; gap: 6px;">
                <i class="fa-solid fa-user-nib" style="font-size: 11px;"></i>
                {{ $book->author }}
            </div>
        </div>

        {{-- Footer Card --}}
        <div style="display: flex; align-items: center; justify-content: space-between; padding-top: 16px; border-top: 1px solid #f1f5f9;">
            <div style="display: flex; flex-direction: column;">
                <span style="font-size: 10px; color: var(--text-muted); text-transform: uppercase; font-weight: 700;">Tersedia</span>
                <span style="font-size: 14px; font-weight: 800; color: {{ $book->stock > 0 ? 'var(--sidebar-bg)' : '#cbd5e1' }};">
                    {{ $book->stock }} <small style="font-weight: 500;">Eks</small>
                </span>
            </div>

            <form action="{{ route('user.borrow', $book->id) }}" method="POST">
                @csrf
                @if($book->stock > 0)
                    <button type="button" class="btn-primary-custom"
                        style="padding: 10px 18px; font-size: 13px; border-radius: 10px; font-weight: 700; gap: 8px;"
                        data-swal-confirm
                        data-swal-title="Pinjam Buku Ini?"
                        data-swal-text="Buku '{{ addslashes($book->title) }}' akan ditambahkan ke daftar pinjaman Anda. Batas waktu: 7 hari."
                        data-swal-icon="question"
                        data-swal-confirm-btn="Ya, Pinjam Sekarang">
                        <i class="fa-solid fa-hand-holding-heart"></i> Pinjam
                    </button>
                @else
                    <button type="button" disabled style="padding: 10px 18px; font-size: 13px; border-radius: 10px; background: #f1f5f9; color: #94a3b8; border: 1px solid #e2e8f0; cursor: not-allowed; font-weight: 700;">
                        Locked
                    </button>
                @endif
            </form>
        </div>
    </div>
    @empty
    <div style="grid-column: 1/-1; padding: 100px 0; text-align: center; background: #f8fafc; border-radius: 30px; border: 2px dashed #e2e8f0;">
        <i class="fa-solid fa-box-open" style="font-size: 60px; color: #cbd5e1; margin-bottom: 20px;"></i>
        <h3 style="color: var(--sidebar-bg); font-weight: 700;">Katalog Masih Kosong</h3>
        <p style="color: var(--text-muted);">Mohon kembali lagi nanti, pustakawan sedang mengupdate koleksi.</p>
    </div>
    @endforelse
</div>

<div style="margin-top: 40px;">
    {{ $books->links('pagination::bootstrap-5') }}
</div>
@endsection
