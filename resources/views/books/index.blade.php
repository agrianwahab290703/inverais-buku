@extends('layouts.app')

@section('title', 'Data Buku')

@section('content')
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3">
    <h1 class="h2">Data Buku</h1>
    <a href="{{ route('books.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-circle me-1"></i> Tambah Buku
    </a>
</div>

<!-- Filter dan Pencarian -->
<div class="card mb-4">
    <div class="card-header">
        <i class="bi bi-funnel-fill me-2"></i> Filter dan Pencarian
    </div>
    <div class="card-body">
        <form action="{{ route('books.index') }}" method="GET" class="row g-3">
            <div class="col-md-4">
                <label for="search" class="form-label">Pencarian</label>
                <input type="text" class="form-control" id="search" name="search" value="{{ request('search') }}" placeholder="Judul atau penulis buku">
            </div>
            <div class="col-md-3">
                <label for="category_id" class="form-label">Kategori</label>
                <select class="form-select" id="category_id" name="category_id">
                    <option value="">Semua Kategori</option>
                    @foreach($categories as $category)
                    <option value="{{ $category->id }}" {{ request('category_id') == $category->id ? 'selected' : '' }}>
                        {{ $category->name }}
                    </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3 d-flex align-items-end">
                <button type="submit" class="btn btn-primary me-2">
                    <i class="bi bi-search me-1"></i> Cari
                </button>
                <a href="{{ route('books.index') }}" class="btn btn-outline-secondary">
                    <i class="bi bi-arrow-clockwise me-1"></i> Reset
                </a>
            </div>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <i class="bi bi-book-fill me-2"></i> Daftar Buku
    </div>
    <div class="card-body">
        @if($books->count() > 0)
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Cover</th>
                        <th>Informasi Buku</th>
                        <th>Kategori</th>
                        <th>Stok</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($books as $index => $book)
                    <tr>
                        <td>{{ $index + ($books->firstItem() ?? 1) }}</td>
                        <td>
                            @if($book->cover_image)
                            <img src="{{ asset('covers/' . $book->cover_image) }}" alt="{{ $book->title }}" class="book-cover">
                            @else
                            <div class="bg-secondary d-flex align-items-center justify-content-center" style="width: 80px; height: 120px; border-radius: 5px;">
                                <i class="bi bi-book text-white fs-3"></i>
                            </div>
                            @endif
                        </td>
                        <td>
                            <strong>{{ $book->title }}</strong><br>
                            <small class="text-muted">Penulis: {{ $book->author }}</small><br>
                            <small class="text-muted">Penerbit: {{ $book->publisher }}</small>
                        </td>
                        <td>
                            <span class="badge bg-info">{{ $book->category->name }}</span>
                        </td>
                        <td>
                            Total: {{ $book->stock }}<br>
                            Tersedia:
                            @if($book->available_stock > 0)
                            <span class="badge bg-success">{{ $book->available_stock }}</span>
                            @else
                            <span class="badge bg-danger">{{ $book->available_stock }}</span>
                            @endif
                        </td>
                        <td>
                            <div class="btn-group" role="group">
                                <a href="{{ route('books.show', $book->id) }}" class="btn btn-sm btn-outline-primary" title="Detail">
                                    <i class="bi bi-eye"></i>
                                </a>
                                <a href="{{ route('books.edit', $book->id) }}" class="btn btn-sm btn-outline-warning" title="Edit">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <form action="{{ route('books.destroy', $book->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus buku ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger" title="Hapus">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        <div class="d-flex justify-content-center">
            {{ $books->links() }}
        </div>
        @else
        <div class="text-center py-5">
            <i class="bi bi-book fs-1 text-muted"></i>
            <h5 class="mt-3 text-muted">Tidak ada buku ditemukan</h5>
            <p class="text-muted">
                @if(request('search') || request('category_id'))
                Coba ubah filter atau kata kunci pencarian
                @else
                Tambahkan buku pertama untuk memulai
                @endif
            </p>
            <a href="{{ route('books.create') }}" class="btn btn-primary">
                <i class="bi bi-plus-circle me-1"></i> Tambah Buku
            </a>
        </div>
        @endif
    </div>
</div>
@endsection