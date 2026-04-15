@extends('layouts.app')
@section('title', 'Edit Buku')
@section('page-title', 'Edit Data Buku')

@section('content')
<div style="max-width: 800px;">
    <div class="card" style="border-radius: 20px; border: 1px solid var(--border);">
        <div class="card-header-custom" style="padding: 24px; border-bottom: 1px solid var(--border); display: flex; align-items: center; gap: 12px;">
            <div style="width: 40px; height: 40px; background: #fff7ed; color: #f97316; border-radius: 10px; display: flex; align-items: center; justify-content: center;">
                <i class="fa-solid fa-pen-to-square"></i>
            </div>
            <div>
                <span class="card-title-custom" style="font-size: 18px; font-weight: 700; color: var(--sidebar-bg);">Edit Informasi Buku</span>
                <p style="margin: 0; font-size: 12px; color: var(--text-muted);">{{ $book->title }}</p>
            </div>
        </div>

        <div class="card-body-custom" style="padding: 32px;">
            <form action="{{ route('books.update', $book->id) }}" method="POST">
                @csrf @method('PUT')
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 24px;">
                    <div class="form-group" style="grid-column: span 2;">
                        <label class="form-label-custom">Judul Buku</label>
                        <input type="text" name="title" class="form-control-custom" value="{{ $book->title }}" required>
                    </div>

                    <div class="form-group">
                        <label class="form-label-custom">Penulis</label>
                        <input type="text" name="author" class="form-control-custom" value="{{ $book->author }}" required>
                    </div>

                    <div class="form-group">
                        <label class="form-label-custom">Penerbit</label>
                        <input type="text" name="publisher" class="form-control-custom" value="{{ $book->publisher }}" required>
                    </div>

                    <div class="form-group">
                        <label class="form-label-custom">Tahun Terbit</label>
                        <input type="number" name="year" class="form-control-custom" value="{{ $book->year }}" required>
                    </div>

                    <div class="form-group">
                        <label class="form-label-custom">Stok Saat Ini</label>
                        <input type="number" name="stock" class="form-control-custom" value="{{ $book->stock }}" min="0" required>
                    </div>
                </div>

                <div style="display: flex; gap: 12px; margin-top: 32px;">
                    <button type="submit" class="btn-primary-custom" style="padding: 12px 24px; border-radius: 10px; flex: 1; justify-content: center; gap: 8px;">
                        <i class="fa-solid fa-rotate"></i> Perbarui Data
                    </button>
                    <a href="{{ route('books.index') }}" class="btn-secondary-custom" style="padding: 12px 24px; border-radius: 10px; display: flex; align-items: center; gap: 8px;">
                        Batal
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
