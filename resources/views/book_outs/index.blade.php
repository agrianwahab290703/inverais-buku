@extends('layouts.app')

@section('title', 'Buku Keluar')

@section('content')
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3">
        <h1 class="h2">Buku Keluar</h1>
        <div class="btn-group" role="group">
            <a href="{{ route('book_outs.create') }}" class="btn btn-primary">
                <i class="bi bi-plus-circle me-1"></i> Tambah Buku Keluar
            </a>
            <button type="button" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#exportModal">
                <i class="bi bi-download me-1"></i> Export Laporan
            </button>
        </div>
    </div>

    <!-- Filter dan Pencarian -->
    <div class="card mb-4">
        <div class="card-header">
            <i class="bi bi-funnel-fill me-2"></i> Filter dan Pencarian
        </div>
        <div class="card-body">
            <form action="{{ route('book_outs.index') }}" method="GET" class="row g-3">
                <div class="col-md-4">
                    <label for="search" class="form-label">Pencarian</label>
                    <input type="text" class="form-control" id="search" name="search" value="{{ request('search') }}"
                        placeholder="Judul buku, perihal, atau tujuan">
                </div>
                <div class="col-md-3">
                    <label for="date_from" class="form-label">Tanggal Dari</label>
                    <input type="date" class="form-control" id="date_from" name="date_from"
                        value="{{ request('date_from') }}">
                </div>
                <div class="col-md-3">
                    <label for="date_to" class="form-label">Tanggal Sampai</label>
                    <input type="date" class="form-control" id="date_to" name="date_to" value="{{ request('date_to') }}">
                </div>
                <div class="col-md-2 d-flex align-items-end">
                    <button type="submit" class="btn btn-primary me-2">
                        <i class="bi bi-search me-1"></i> Cari
                    </button>
                    <a href="{{ route('book_outs.index') }}" class="btn btn-outline-secondary">
                        <i class="bi bi-arrow-clockwise me-1"></i> Reset
                    </a>
                </div>
            </form>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <i class="bi bi-box-arrow-right me-2"></i> Daftar Buku Keluar
        </div>
        <div class="card-body">
            @if($bookOuts->count() > 0)
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Tanggal Surat</th>
                                <th>Nomor Surat</th>
                                <th>Perihal</th>
                                <th>Tujuan</th>
                                <th>Judul Buku</th>
                                <th>Jumlah</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($bookOuts as $index => $bookOut)
                                <tr>
                                    <td>{{ $index + ($bookOuts->firstItem() ?? 1) }}</td>
                                    <td>{{ \Carbon\Carbon::parse($bookOut->letter_date)->format('d/m/Y') }}</td>
                                    <td>{{ $bookOut->letter_number }}</td>
                                    <td>{{ $bookOut->subject }}</td>
                                    <td>{{ $bookOut->destination }}</td>
                                    <td>
                                        @foreach($bookOut->items as $item)
                                            {{ $item->book_title }}<br>
                                        @endforeach
                                    </td>
                                    <td>
                                        @foreach($bookOut->items as $item)
                                            {{ $item->quantity }} eksemplar<br>
                                        @endforeach
                                    </td>
                                    <td>
                                        <div class="btn-group" role="group">
                                            <a href="{{ route('book_outs.show', $bookOut->id) }}"
                                                class="btn btn-sm btn-outline-primary" title="Detail">
                                                <i class="bi bi-eye"></i>
                                            </a>
                                            <a href="{{ route('book_outs.edit', $bookOut->id) }}"
                                                class="btn btn-sm btn-outline-warning" title="Edit">
                                                <i class="bi bi-pencil"></i>
                                            </a>
                                            <a href="{{ route('book_outs.exportWord', $bookOut->id) }}"
                                                class="btn btn-sm btn-outline-success" title="Export Word">
                                                <i class="bi bi-file-earmark-word"></i>
                                            </a>
                                            <a href="{{ route('book_outs.print', $bookOut->id) }}"
                                                class="btn btn-sm btn-outline-info" title="Cetak Tanda Terima" target="_blank">
                                                <i class="bi bi-printer"></i>
                                            </a>
                                            <form action="{{ route('book_outs.destroy', $bookOut->id) }}" method="POST"
                                                onsubmit="return confirm('Apakah Anda yakin ingin menghapus data ini?')">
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
                    {{ $bookOuts->links() }}
                </div>
            @else
                <div class="text-center py-5">
                    <i class="bi bi-box-arrow-right fs-1 text-muted"></i>
                    <h5 class="mt-3 text-muted">Tidak ada data buku keluar</h5>
                    <p class="text-muted">
                        @if(request('search') || request('date_from') || request('date_to'))
                            Coba ubah filter atau kata kunci pencarian
                        @else
                            Tambahkan data buku keluar pertama untuk memulai
                        @endif
                    </p>
                    <a href="{{ route('book_outs.create') }}" class="btn btn-primary">
                        <i class="bi bi-plus-circle me-1"></i> Tambah Buku Keluar
                    </a>
                </div>
            @endif
        </div>
    </div>

    <!-- Export Modal -->
    <div class="modal fade" id="exportModal" tabindex="-1" aria-labelledby="exportModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exportModalLabel">Export Laporan Buku Keluar</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form id="exportForm" method="GET">
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="export_month" class="form-label">Bulan</label>
                            <select class="form-select" id="export_month" name="month">
                                <option value="">Semua Bulan</option>
                                @foreach(range(1, 12) as $m)
                                    <option value="{{ $m }}" {{ date('n') == $m ? 'selected' : '' }}>
                                        {{ \Carbon\Carbon::create()->month($m)->translatedFormat('F') }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="export_year" class="form-label">Tahun</label>
                            <select class="form-select" id="export_year" name="year">
                                <option value="">Semua Tahun</option>
                                @foreach(range(date('Y'), date('Y') - 5) as $y)
                                    <option value="{{ $y }}" {{ date('Y') == $y ? 'selected' : '' }}>{{ $y }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="export_format" class="form-label">Format Export</label>
                            <select class="form-select" id="export_format" name="format">
                                <option value="word_report">Word (Laporan)</option>
                                <option value="zip_word">ZIP (Tanda Terima)</option>
                            </select>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-danger" id="exportBtn">
                            <i class="bi bi-download me-1"></i> Export
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        document.getElementById('exportBtn').addEventListener('click', function (e) {
            e.preventDefault();

            const form = document.getElementById('exportForm');
            const format = document.getElementById('export_format').value;

            // Set form action based on format
            if (format === 'word_report') {
                form.action = '{{ route("book_outs.exportReportWord") }}';
                form.target = '_blank';
                form.submit();
            } else if (format === 'zip_word') {
                // Create a hidden input for format
                let formatInput = document.createElement('input');
                formatInput.type = 'hidden';
                formatInput.name = 'format';
                formatInput.value = 'word';
                form.appendChild(formatInput);

                form.action = '{{ route("book_outs.exportZip") }}';
                form.target = '_self';
                form.submit();

                // Remove the temporary input
                form.removeChild(formatInput);
            }
        });
    </script>
@endsection