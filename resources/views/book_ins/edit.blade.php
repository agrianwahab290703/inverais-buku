@extends('layouts.app')

@section('title', 'Edit Buku Masuk')

@section('content')
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3">
    <h1 class="h2">Edit Buku Masuk</h1>
    <a href="{{ route('book_ins.index') }}" class="btn btn-secondary">
        <i class="bi bi-arrow-left me-1"></i> Kembali
    </a>
</div>

<div class="card">
    <div class="card-header">
        <i class="bi bi-pencil-square me-2"></i> Form Edit Buku Masuk
    </div>
    <div class="card-body">
        <form action="{{ route('book_ins.update', $bookIn->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="sender" class="form-label">Pengirim <span class="text-danger">*</span></label>
                    <input type="text" class="form-control @error('sender') is-invalid @enderror" id="sender" name="sender" value="{{ old('sender', $bookIn->sender) }}" required>
                    @error('sender')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-md-6 mb-3">
                    <label for="letter_number" class="form-label">Nomor Surat <span class="text-danger">*</span></label>
                    <input type="text" class="form-control @error('letter_number') is-invalid @enderror" id="letter_number" name="letter_number" value="{{ old('letter_number', $bookIn->letter_number) }}" required>
                    @error('letter_number')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>
            
            <div class="row">
                <div class="col-md-12 mb-3">
                    <label for="subject" class="form-label">Perihal <span class="text-danger">*</span></label>
                    <input type="text" class="form-control @error('subject') is-invalid @enderror" id="subject" name="subject" value="{{ old('subject', $bookIn->subject) }}" required>
                    @error('subject')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>
            
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="letter_date" class="form-label">Tanggal Surat <span class="text-danger">*</span></label>
                    <input type="date" class="form-control @error('letter_date') is-invalid @enderror" id="letter_date" name="letter_date" value="{{ old('letter_date', $bookIn->letter_date->format('Y-m-d')) }}" required>
                    @error('letter_date')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-md-6 mb-3">
                    <label for="receipt_date" class="form-label">Tanggal Penerimaan <span class="text-danger">*</span></label>
                    <input type="date" class="form-control @error('receipt_date') is-invalid @enderror" id="receipt_date" name="receipt_date" value="{{ old('receipt_date', $bookIn->receipt_date->format('Y-m-d')) }}" required>
                    @error('receipt_date')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>
            
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="letter_file" class="form-label">Surat Masuk</label>
                    <input type="file" class="form-control @error('letter_file') is-invalid @enderror" id="letter_file" name="letter_file" accept=".pdf,.doc,.docx">
                    <div class="form-text">Format file: PDF, DOC, DOCX (Maks. 2MB)</div>
                    @if($bookIn->letter_file)
                    <div class="mt-2">
                        <small class="text-muted">File saat ini: {{ $bookIn->letter_file }}</small><br>
                        <a href="{{ asset('letters/' . $bookIn->letter_file) }}" target="_blank" class="btn btn-sm btn-outline-primary mt-1">
                            <i class="bi bi-eye me-1"></i> Lihat File
                        </a>
                    </div>
                    @endif
                    @error('letter_file')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>
            
            <div class="row">
                <div class="col-md-12 mb-3">
                    <label for="notes" class="form-label">Catatan</label>
                    <textarea class="form-control @error('notes') is-invalid @enderror" id="notes" name="notes" rows="3">{{ old('notes', $bookIn->notes) }}</textarea>
                    @error('notes')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>
            
            <div class="row">
                <div class="col-md-12">
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-save me-1"></i> Simpan Perubahan
                    </button>
                    <a href="{{ route('book_ins.index') }}" class="btn btn-secondary">
                        <i class="bi bi-x-circle me-1"></i> Batal
                    </a>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection