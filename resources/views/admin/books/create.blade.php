@extends('layouts.app')
@section('title', 'Tambah Buku')
@section('page-title', 'Tambah Buku Baru')

@section('content')
<div style="max-width: 800px;">
    <div class="card" style="border-radius: 20px; border: 1px solid var(--border); overflow: hidden;">
        <div class="card-header-custom" style="padding: 24px; background: #f8fafc; border-bottom: 1px solid var(--border);">
            <span class="card-title-custom" style="font-size: 18px; font-weight: 700; color: var(--sidebar-bg);">
                <i class="fa-solid fa-file-circle-plus" style="color: var(--primary); margin-right: 8px;"></i> Form Input Buku
            </span>
        </div>
        <div class="card-body-custom" style="padding: 32px;">
            <form action="{{ route('books.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 24px;">

                    {{-- Upload Cover --}}
                    <div style="grid-column: span 2;">
                        <label class="form-label-custom">Cover Buku</label>
                        <div style="border: 2px dashed var(--border); border-radius: 12px; padding: 20px; text-align: center; background: #fafafa;">
                            <input type="file" name="cover" class="form-control-custom" accept="image/*" style="border: none; background: transparent;">
                            <p style="margin: 8px 0 0; font-size: 11px; color: var(--text-muted);">PNG, JPG atau WEBP (Maks. 2MB)</p>
                        </div>
                        @error('cover') <small style="color: #dc2626; font-size: 11px;">{{ $message }}</small> @enderror
                    </div>

                    <div class="form-group" style="grid-column: span 2;">
                        <label class="form-label-custom">Judul Lengkap</label>
                        <input type="text" name="title" class="form-control-custom" placeholder="Contoh: Laskar Pelangi" value="{{ old('title') }}" required>
                    </div>

                    <div class="form-group">
                        <label class="form-label-custom">Penulis / Author</label>
                        <input type="text" name="author" class="form-control-custom" placeholder="Nama penulis" value="{{ old('author') }}" required>
                    </div>

                    <div class="form-group">
                        <label class="form-label-custom">Penerbit</label>
                        <input type="text" name="publisher" class="form-control-custom" placeholder="Nama penerbit" value="{{ old('publisher') }}" required>
                    </div>

                    <div class="form-group">
                        <label class="form-label-custom">Tahun Terbit</label>
                        <input type="number" name="year" class="form-control-custom" placeholder="YYYY" value="{{ old('year', date('Y')) }}" required>
                    </div>

                    <div class="form-group">
                        <label class="form-label-custom">Jumlah Stok</label>
                        <input type="number" name="stock" class="form-control-custom" value="{{ old('stock', 1) }}" min="0" required>
                    </div>
                </div>

                <div style="display: flex; gap: 12px; margin-top: 32px; padding-top: 24px; border-top: 1px solid var(--border);">
                    <button type="submit" class="btn-primary-custom" style="padding: 12px 24px; border-radius: 10px; flex: 1; justify-content: center; gap: 8px;">
                        <i class="fa-solid fa-save"></i> Simpan ke Katalog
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
