@extends('layouts.app')

@section('title', 'Laporan Buku')

@section('content')
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3">
    <h1 class="h2">Laporan Buku</h1>
    <div>
        <a href="{{ route('reports.index') }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-1"></i> Kembali
        </a>
        <button class="btn btn-primary ms-2" onclick="window.print()">
            <i class="bi bi-printer me-1"></i> Cetak
        </button>
    </div>
</div>

<!-- Statistik Buku -->
<div class="row mb-4">
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="stats-card">
            <div class="d-flex justify-content-between">
                <div>
                    <div class="stats-number">{{ $totalBooks }}</div>
                    <div class="stats-label">Total Buku</div>
                </div>
                <div class="align-self-center">
                    <i class="bi bi-book fs-1 opacity-75"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6 mb-4">
        <div class="stats-card">
            <div class="d-flex justify-content-between">
                <div>
                    <div class="stats-number">{{ $availableBooks }}</div>
                    <div class="stats-label">Buku Tersedia</div>
                </div>
                <div class="align-self-center">
                    <i class="bi bi-check-circle fs-1 opacity-75"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6 mb-4">
        <div class="stats-card">
            <div class="d-flex justify-content-between">
                <div>
                    <div class="stats-number">{{ $unavailableBooks }}</div>
                    <div class="stats-label">Buku Tidak Tersedia</div>
                </div>
                <div class="align-self-center">
                    <i class="bi bi-x-circle fs-1 opacity-75"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6 mb-4">
        <div class="stats-card">
            <div class="d-flex justify-content-between">
                <div>
                    <div class="stats-number">{{ $totalAvailableStock }}/{{ $totalStock }}</div>
                    <div class="stats-label">Stok Tersedia/Total</div>
                </div>
                <div class="align-self-center">
                    <i class="bi bi-stack fs-1 opacity-75"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <!-- Buku per Kategori -->
    <div class="col-lg-6 mb-4">
        <div class="card">
            <div class="card-header">
                <i class="bi bi-tags-fill me-2"></i> Buku per Kategori
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Nama Kategori</th>
                                <th>Jumlah Buku</th>
                                <th>Presentase</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($categories as $category)
                            <tr>
                                <td>{{ $category->name }}</td>
                                <td><span class="badge bg-primary">{{ $category->books_count }}</span></td>
                                <td>
                                    <div class="progress" style="height: 20px;">
                                        <div class="progress-bar" role="progressbar"
                                            style="width: {{ $totalBooks > 0 ? round(($category->books_count / $totalBooks) * 100, 1) : 0 }}%">
                                            {{ $totalBooks > 0 ? round(($category->books_count / $totalBooks) * 100, 1) : 0 }}%
                                        </div>
                                    </div>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Daftar Buku -->
    <div class="col-lg-6 mb-4">
        <div class="card">
            <div class="card-header">
                <i class="bi bi-book-fill me-2"></i> Daftar Buku
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Judul</th>
                                <th>Penulis</th>
                                <th>Stok</th>
                                <th>Tersedia</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($books as $book)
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
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Buku Tidak Tersedia -->
@if($unavailableBooks > 0)
<div class="card">
    <div class="card-header">
        <i class="bi bi-exclamation-triangle-fill me-2"></i> Buku yang Tidak Tersedia
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>Judul</th>
                        <th>Penulis</th>
                        <th>Kategori</th>
                        <th>Total Stok</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($books->where('available_stock', 0) as $book)
                    <tr>
                        <td>{{ $book->title }}</td>
                        <td>{{ $book->author }}</td>
                        <td><span class="badge bg-info">{{ $book->category->name }}</span></td>
                        <td>{{ $book->stock }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endif

<style>
    @media print {

        .btn,
        .navbar,
        .sidebar,
        .footer {
            display: none !important;
        }

        .main-content {
            margin-left: 0 !important;
        }
    }
</style>
@endsection