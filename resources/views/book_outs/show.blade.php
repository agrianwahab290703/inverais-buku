@extends('layouts.app')

@section('title', 'Detail Buku Keluar')

@section('content')
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3">
    <h1 class="h2">Detail Buku Keluar</h1>
    <div>
        <a href="{{ route('book_outs.edit', $bookOut->id) }}" class="btn btn-warning me-2">
            <i class="bi bi-pencil me-1"></i> Edit
        </a>
        <a href="{{ route('book_outs.exportWord', $bookOut->id) }}" class="btn btn-success me-2">
            <i class="bi bi-file-earmark-word me-1"></i> Export Word
        </a>
        <a href="{{ route('book_outs.index') }}" class="btn btn-secondary">
            <i class="bi bi-arrow-left me-1"></i> Kembali
        </a>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <i class="bi bi-info-circle-fill me-2"></i> Informasi Buku Keluar
    </div>
    <div class="card-body">
        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label fw-bold">Nomor Surat</label>
                <p>{{ $bookOut->letter_number }}</p>
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label fw-bold">Tanggal Surat</label>
                <p>{{ \Carbon\Carbon::parse($bookOut->letter_date)->format('d/m/Y') }}</p>
            </div>
        </div>
        
        <div class="row">
            <div class="col-md-12 mb-3">
                <label class="form-label fw-bold">Perihal</label>
                <p>{{ $bookOut->subject }}</p>
            </div>
        </div>
        
        <div class="row">
            <div class="col-md-12 mb-3">
                <label class="form-label fw-bold">Tujuan</label>
                <p>{{ $bookOut->destination }}</p>
            </div>
        </div>
        
        <div class="row">
            <div class="col-md-12 mb-3">
                <label class="form-label fw-bold">Daftar Buku</label>
                <div class="table-responsive">
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Judul Buku</th>
                                <th>Jumlah</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($bookOut->items as $index => $item)
                                <tr>
                                    <td>{{ $index + 1 }}</td>
                                    <td>{{ $item->book_title }}</td>
                                    <td>{{ $item->quantity }} eksemplar</td>
                                </tr>
                            @endforeach
                        </tbody>
                        <tfoot>
                            <tr>
                                <th colspan="2">Total</th>
                                <th>{{ $bookOut->items->sum('quantity') }} eksemplar</th>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>
        
        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label fw-bold">Dibuat pada</label>
                <p>{{ \Carbon\Carbon::parse($bookOut->created_at)->format('d/m/Y H:i') }}</p>
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label fw-bold">Diperbarui pada</label>
                <p>{{ \Carbon\Carbon::parse($bookOut->updated_at)->format('d/m/Y H:i') }}</p>
            </div>
        </div>
    </div>
</div>

<div class="card mt-3">
    <div class="card-header">
        <i class="bi bi-gear-fill me-2"></i> Aksi
    </div>
    <div class="card-body">
        <a href="{{ route('book_outs.edit', $bookOut->id) }}" class="btn btn-warning me-2">
            <i class="bi bi-pencil me-1"></i> Edit
        </a>
        
        <a href="{{ route('book_outs.exportWord', $bookOut->id) }}" class="btn btn-success me-2">
            <i class="bi bi-file-earmark-word me-1"></i> Export Word
        </a>
        
        <form action="{{ route('book_outs.destroy', $bookOut->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus data ini?')">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-danger">
                <i class="bi bi-trash me-1"></i> Hapus
            </button>
        </form>
        
        <a href="{{ route('book_outs.index') }}" class="btn btn-secondary">
            <i class="bi bi-arrow-left me-1"></i> Kembali
        </a>
    </div>
</div>
@endsection