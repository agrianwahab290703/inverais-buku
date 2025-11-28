@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3">
    <h1 class="h2">Dashboard</h1>
</div>

<!-- Statistik Cards -->
<div class="row mb-4">
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="stats-card">
            <div class="d-flex justify-content-between">
                <div>
                    <div class="stats-number">{{ $totalCategories }}</div>
                    <div class="stats-label">Total Kategori</div>
                </div>
                <div class="align-self-center">
                    <i class="bi bi-tags fs-1 opacity-75"></i>
                </div>
            </div>
        </div>
    </div>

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
                    <div class="stats-number">{{ $totalBookIns }}</div>
                    <div class="stats-label">Total Buku Masuk</div>
                </div>
                <div class="align-self-center">
                    <i class="bi bi-box-arrow-in-down fs-1 opacity-75"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6 mb-4">
        <div class="stats-card">
            <div class="d-flex justify-content-between">
                <div>
                    <div class="stats-number">{{ $totalBookOuts }}</div>
                    <div class="stats-label">Total Buku Keluar</div>
                </div>
                <div class="align-self-center">
                    <i class="bi bi-box-arrow-up fs-1 opacity-75"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">


    <!-- Kategori dengan Buku Terbanyak -->
    <div class="col-lg-6 mb-4">
        <div class="card">
            <div class="card-header">
                <i class="bi bi-tags-fill me-2"></i> Kategori dengan Buku Terbanyak
            </div>
            <div class="card-body">
                @if($categoriesWithMostBooks->count() > 0)
                <div class="table-responsive">
                    <table class="table table-hover">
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
                <div class="text-center py-3">
                    <i class="bi bi-tags fs-1 text-muted"></i>
                    <p class="text-muted mt-2">Belum ada kategori</p>
                </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Buku Masuk Terbaru -->
    <div class="col-lg-6 mb-4">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <div>
                    <i class="bi bi-box-arrow-in-down-fill me-2"></i> Buku Masuk Terbaru
                </div>
                <a href="{{ route('book_ins.index') }}" class="btn btn-sm btn-outline-primary">Lihat Semua</a>
            </div>
            <div class="card-body">
                @if($recentBookIns->count() > 0)
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Pengirim</th>
                                <th>Nomor Surat</th>
                                <th>Tanggal</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($recentBookIns as $bookIn)
                            <tr>
                                <td>{{ $bookIn->sender }}</td>
                                <td>{{ $bookIn->letter_number }}</td>
                                <td>{{ \Carbon\Carbon::parse($bookIn->letter_date)->format('d/m/Y') }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                @else
                <div class="text-center py-3">
                    <i class="bi bi-box-arrow-in-down fs-1 text-muted"></i>
                    <p class="text-muted mt-2">Belum ada data buku masuk</p>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>

<div class="row">
    <!-- Buku Keluar Terbaru -->
    <div class="col-lg-12 mb-4">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <div>
                    <i class="bi bi-box-arrow-up-fill me-2"></i> Buku Keluar Terbaru
                </div>
                <a href="{{ route('book_outs.index') }}" class="btn btn-sm btn-outline-primary">Lihat Semua</a>
            </div>
            <div class="card-body">
                @if($recentBookOuts->count() > 0)
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Nomor Surat</th>
                                <th>Tanggal Surat</th>
                                <th>Perihal</th>
                                <th>Tujuan</th>
                                <th>Judul Buku</th>
                                <th>Jumlah</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($recentBookOuts as $bookOut)
                            <tr>
                                <td>{{ $bookOut->letter_number }}</td>
                                <td>{{ \Carbon\Carbon::parse($bookOut->letter_date)->format('d/m/Y') }}</td>
                                <td>{{ $bookOut->subject }}</td>
                                <td>{{ $bookOut->destination }}</td>
                                <td>{{ $bookOut->book_title }}</td>
                                <td><span class="badge bg-info">{{ $bookOut->quantity }}</span></td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                @else
                <div class="text-center py-3">
                    <i class="bi bi-box-arrow-up fs-1 text-muted"></i>
                    <p class="text-muted mt-2">Belum ada data buku keluar</p>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>


@endsection