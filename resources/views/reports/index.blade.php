@extends('layouts.app')

@section('title', 'Laporan')

@section('content')
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3">
    <h1 class="h2">Laporan</h1>
</div>

<div class="row">
    <div class="col-lg-4 mb-4">
        <div class="card h-100">
            <div class="card-body text-center">
                <i class="bi bi-book-fill text-primary" style="font-size: 3rem;"></i>
                <h5 class="mt-3">Laporan Buku</h5>
                <p class="text-muted">Laporan data buku dan statistik ketersediaan</p>
                <a href="{{ route('reports.books') }}" class="btn btn-primary">
                    <i class="bi bi-eye me-1"></i> Lihat Laporan
                </a>
            </div>
        </div>
    </div>


</div>

<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <i class="bi bi-graph-up me-2"></i> Ringkasan Statistik
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-3 mb-4">
                        <div class="stats-card">
                            <div class="d-flex justify-content-between">
                                <div>
                                    <div class="stats-number">{{ App\Models\Category::count() }}</div>
                                    <div class="stats-label">Total Kategori</div>
                                </div>
                                <div class="align-self-center">
                                    <i class="bi bi-tags fs-1 opacity-75"></i>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-3 mb-4">
                        <div class="stats-card">
                            <div class="d-flex justify-content-between">
                                <div>
                                    <div class="stats-number">{{ App\Models\Book::count() }}</div>
                                    <div class="stats-label">Total Buku</div>
                                </div>
                                <div class="align-self-center">
                                    <i class="bi bi-book fs-1 opacity-75"></i>
                                </div>
                            </div>
                        </div>
                    </div>


                </div>

                <div class="row">


                    <div class="col-md-6">
                        <h6 class="mb-3">Kategori dengan Buku Terbanyak</h6>
                        @php
                        $categoriesWithMostBooks = App\Models\Category::withCount('books')
                        ->orderBy('books_count', 'desc')
                        ->limit(5)
                        ->get();
                        @endphp
                        @if($categoriesWithMostBooks->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-sm">
                                <thead>
                                    <tr>
                                        <th>Nama Kategori</th>
                                        <th>Jumlah Buku</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($categoriesWithMostBooks as $category)
                                    <tr>
                                        <td>{{ $category->name }}</td>
                                        <td><span class="badge bg-primary">{{ $category->books_count }}</span></td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        @else
                        <p class="text-muted">Belum ada kategori</p>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection