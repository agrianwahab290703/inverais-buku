@extends('layouts.app')

@section('title', 'Detail Buku')

@section('content')
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3">
    <h1 class="h2">Detail Buku</h1>
    <div>
        <a href="{{ route('books.edit', $book->id) }}" class="btn btn-warning">
            <i class="bi bi-pencil me-1"></i> Edit
        </a>
        <a href="{{ route('books.index') }}" class="btn btn-secondary ms-2">
            <i class="bi bi-arrow-left me-1"></i> Kembali
        </a>
    </div>
</div>

<div class="row">
    <div class="col-md-3">
        <div class="card">
            <div class="card-body text-center">
                @if($book->cover_image)
                <img src="{{ asset('covers/' . $book->cover_image) }}" alt="{{ $book->title }}" class="img-fluid mb-3" style="max-height: 300px;">
                @else
                <div class="bg-secondary d-flex align-items-center justify-content-center mx-auto mb-3" style="width: 200px; height: 300px; border-radius: 5px;">
                    <i class="bi bi-book text-white" style="font-size: 4rem;"></i>
                </div>
                @endif

                <h5>{{ $book->title }}</h5>
                <p class="text-muted">{{ $book->author }}</p>

                <div class="d-flex justify-content-between mb-2">
                    <span>Stok Total:</span>
                    <span class="badge bg-primary">{{ $book->stock }}</span>
                </div>
                <div class="d-flex justify-content-between">
                    <span>Tersedia:</span>
                    @if($book->available_stock > 0)
                    <span class="badge bg-success">{{ $book->available_stock }}</span>
                    @else
                    <span class="badge bg-danger">{{ $book->available_stock }}</span>
                    @endif
                </div>


            </div>
        </div>
    </div>

    <div class="col-md-9">
        <div class="card mb-4">
            <div class="card-header">
                <i class="bi bi-info-circle-fill me-2"></i> Informasi Buku
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <table class="table table-borderless">
                            <tr>
                                <td width="30%"><strong>Judul</strong></td>
                                <td>{{ $book->title }}</td>
                            </tr>
                            <tr>
                                <td><strong>Penulis</strong></td>
                                <td>{{ $book->author }}</td>
                            </tr>
                            <tr>
                                <td><strong>Penerbit</strong></td>
                                <td>{{ $book->publisher ?? '-' }}</td>
                            </tr>
                            <tr>
                                <td><strong>Tahun Terbit</strong></td>
                                <td>{{ $book->publication_year ?? '-' }}</td>
                            </tr>
                        </table>
                    </div>
                    <div class="col-md-6">
                        <table class="table table-borderless">
                            <tr>
                                <td width="30%"><strong>ISBN</strong></td>
                                <td>{{ $book->isbn ?? '-' }}</td>
                            </tr>
                            <tr>
                                <td><strong>Jumlah Halaman</strong></td>
                                <td>{{ $book->pages ?? '-' }}</td>
                            </tr>
                            <tr>
                                <td><strong>Bahasa</strong></td>
                                <td>{{ $book->language ?? '-' }}</td>
                            </tr>
                            <tr>
                                <td><strong>Kategori</strong></td>
                                <td><span class="badge bg-info">{{ $book->category->name }}</span></td>
                            </tr>
                        </table>
                    </div>
                </div>

                @if($book->description)
                <div class="mt-3">
                    <h6>Deskripsi</h6>
                    <p>{{ $book->description }}</p>
                </div>
                @endif
            </div>
        </div>


    </div>
</div>
@endsection