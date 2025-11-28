@extends('layouts.app')

@section('title', 'Detail Buku Masuk')

@section('content')
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3">
    <h1 class="h2">Detail Buku Masuk</h1>
    <div>
        <a href="{{ route('book_ins.edit', $bookIn->id) }}" class="btn btn-warning me-2">
            <i class="bi bi-pencil me-1"></i> Edit
        </a>
        <a href="{{ route('book_ins.index') }}" class="btn btn-secondary">
            <i class="bi bi-arrow-left me-1"></i> Kembali
        </a>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <i class="bi bi-info-circle-fill me-2"></i> Informasi Buku Masuk
    </div>
    <div class="card-body">
        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label fw-bold">Pengirim</label>
                <p>{{ $bookIn->sender }}</p>
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label fw-bold">Nomor Surat</label>
                <p>{{ $bookIn->letter_number }}</p>
            </div>
        </div>
        
        <div class="row">
            <div class="col-md-12 mb-3">
                <label class="form-label fw-bold">Perihal</label>
                <p>{{ $bookIn->subject }}</p>
            </div>
        </div>
        
        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label fw-bold">Tanggal Surat</label>
                <p>{{ \Carbon\Carbon::parse($bookIn->letter_date)->format('d/m/Y') }}</p>
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label fw-bold">Tanggal Penerimaan</label>
                <p>{{ \Carbon\Carbon::parse($bookIn->receipt_date)->format('d/m/Y') }}</p>
            </div>
        </div>
        
        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label fw-bold">Surat Masuk</label>
                @if($bookIn->letter_file)
                <a href="{{ asset('letters/' . $bookIn->letter_file) }}" target="_blank" class="btn btn-sm btn-outline-primary">
                    <i class="bi bi-download me-1"></i> Unduh Surat
                </a>
                @else
                <p class="text-muted">Tidak ada file surat</p>
                @endif
            </div>
        </div>
        
        @if($bookIn->notes)
        <div class="row">
            <div class="col-md-12 mb-3">
                <label class="form-label fw-bold">Catatan</label>
                <p>{{ $bookIn->notes }}</p>
            </div>
        </div>
        @endif
        
        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label fw-bold">Dibuat pada</label>
                <p>{{ \Carbon\Carbon::parse($bookIn->created_at)->format('d/m/Y H:i') }}</p>
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label fw-bold">Diperbarui pada</label>
                <p>{{ \Carbon\Carbon::parse($bookIn->updated_at)->format('d/m/Y H:i') }}</p>
            </div>
        </div>
    </div>
</div>

<div class="card mt-3">
    <div class="card-header">
        <i class="bi bi-gear-fill me-2"></i> Aksi
    </div>
    <div class="card-body">
        <a href="{{ route('book_ins.edit', $bookIn->id) }}" class="btn btn-warning me-2">
            <i class="bi bi-pencil me-1"></i> Edit
        </a>
        
        <form action="{{ route('book_ins.destroy', $bookIn->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus data ini?')">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-danger">
                <i class="bi bi-trash me-1"></i> Hapus
            </button>
        </form>
        
        <a href="{{ route('book_ins.index') }}" class="btn btn-secondary">
            <i class="bi bi-arrow-left me-1"></i> Kembali
        </a>
    </div>
</div>
@endsection