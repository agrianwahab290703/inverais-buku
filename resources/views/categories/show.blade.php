@extends('layouts.app')

@section('title', 'Detail Kategori')

@section('content')
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3">
    <h1 class="h2">Detail Kategori</h1>
    <div>
        <a href="{{ route('categories.edit', $category->id) }}" class="btn btn-warning">
            <i class="bi bi-pencil me-1"></i> Edit
        </a>
        <a href="{{ route('categories.index') }}" class="btn btn-secondary ms-2">
            <i class="bi bi-arrow-left me-1"></i> Kembali
        </a>
    </div>
</div>

<div class="row">
    <div class="col-md-4">
        <div class="card">
            <div class="card-header">
                <i class="bi bi-info-circle-fill me-2"></i> Informasi Kategori
            </div>
            <div class="card-body">
                <table class="table table-borderless">
                    <tr>
                        <td width="30%"><strong>Nama Kategori</strong></td>
                        <td>{{ $category->name }}</td>
                    </tr>
                    <tr>
                        <td><strong>Deskripsi</strong></td>
                        <td>{{ $category->description ?? '-' }}</td>
                    </tr>
                    <tr>
                        <td><strong>Jumlah Buku</strong></td>
                        <td><span class="badge bg-primary">{{ $category->books_count ?? 0 }}</span></td>
                    </tr>
                    <tr>
                        <td><strong>Dibuat</strong></td>
                        <td>{{ $category->created_at->format('d M Y') }}</td>
                    </tr>
                    <tr>
                        <td><strong>Diperbarui</strong></td>
                        <td>{{ $category->updated_at->format('d M Y') }}</td>
                    </tr>
                </table>
            </div>
        </div>
    </div>
    
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <i class="bi bi-book-fill me-2"></i> Buku dalam Kategori Ini
            </div>
            <div class="card-body">
                @if($category->books->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Judul</th>
                                    <th>Penulis</th>
                                    <th>Stok</th>
                                    <th>Tersedia</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($category->books as $book)
                                <tr>
                                    <td>{{ $book->title }}</td>
                                    <td>{{ $book->author }}</td>
                                    <td>{{ $book->stock }}</td>
                                    <td>
                                        @if($book->available_stock > 0)
                                            <span class="badge bg-success">{{ $book->available_stock }}</span>
                                        @else
                                            <span class="badge bg-danger">{{ $book->available_stock }}</span>
                                        @endif
                                    </td>
                                    <td>
                                        <a href="{{ route('books.show', $book->id) }}" class="btn btn-sm btn-outline-primary" title="Detail">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="text-center py-4">
                        <i class="bi bi-book fs-1 text-muted"></i>
                        <p class="text-muted mt-2">Belum ada buku dalam kategori ini</p>
                        <a href="{{ route('books.create') }}?category_id={{ $category->id }}" class="btn btn-primary">
                            <i class="bi bi-plus-circle me-1"></i> Tambah Buku
                        </a>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection