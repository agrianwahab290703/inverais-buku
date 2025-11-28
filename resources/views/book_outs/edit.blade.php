@extends('layouts.app')

@section('title', 'Edit Buku Keluar')

@section('content')
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3">
    <h1 class="h2">Edit Buku Keluar</h1>
    <a href="{{ route('book_outs.index') }}" class="btn btn-secondary">
        <i class="bi bi-arrow-left me-1"></i> Kembali
    </a>
</div>

<div class="card">
    <div class="card-header">
        <i class="bi bi-pencil-square me-2"></i> Form Edit Buku Keluar
    </div>
    <div class="card-body">
        <form action="{{ route('book_outs.update', $bookOut->id) }}" method="POST" id="bookOutForm">
            @csrf
            @method('PUT')
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="letter_number" class="form-label">Nomor Surat <span class="text-danger">*</span></label>
                    <input type="text" class="form-control @error('letter_number') is-invalid @enderror"
                        id="letter_number" name="letter_number"
                        value="{{ old('letter_number', $bookOut->letter_number) }}" required>
                    @error('letter_number')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-md-6 mb-3">
                    <label for="letter_date" class="form-label">Tanggal Surat <span class="text-danger">*</span></label>
                    <input type="date" class="form-control @error('letter_date') is-invalid @enderror" id="letter_date"
                        name="letter_date" value="{{ old('letter_date', $bookOut->letter_date) }}" required>
                    @error('letter_date')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="row">
                <div class="col-md-12 mb-3">
                    <label for="subject" class="form-label">Perihal <span class="text-danger">*</span></label>
                    <input type="text" class="form-control @error('subject') is-invalid @enderror" id="subject"
                        name="subject" value="{{ old('subject', $bookOut->subject) }}" required>
                    @error('subject')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="row">
                <div class="col-md-12 mb-3">
                    <label for="destination" class="form-label">Tujuan <span class="text-danger">*</span></label>
                    <input type="text" class="form-control @error('destination') is-invalid @enderror" id="destination"
                        name="destination" value="{{ old('destination', $bookOut->destination) }}" required>
                    @error('destination')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <hr class="my-4">

            <h5 class="mb-3">Daftar Buku</h5>

            <div class="table-responsive mb-3">
                <table class="table table-bordered" id="booksTable">
                    <thead class="table-light">
                        <tr>
                            <th width="70%">Judul Buku <span class="text-danger">*</span></th>
                            <th width="20%">Jumlah <span class="text-danger">*</span></th>
                            <th width="10%">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($bookOut->items as $index => $item)
                        <tr>
                            <td>
                                <input type="text" class="form-control" name="books[{{ $index }}][title]"
                                    value="{{ $item->book_title }}" required placeholder="Masukkan judul buku">
                            </td>
                            <td>
                                <input type="number" class="form-control" name="books[{{ $index }}][quantity]"
                                    value="{{ $item->quantity }}" min="1" required placeholder="Jumlah">
                            </td>
                            <td>
                                <button type="button" class="btn btn-danger btn-sm remove-row">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </td>
                        </tr>
                        @endforeach

                        @if($bookOut->items->count() == 0)
                        <tr>
                            <td>
                                <input type="text" class="form-control" name="books[0][title]" required
                                    placeholder="Masukkan judul buku">
                            </td>
                            <td>
                                <input type="number" class="form-control" name="books[0][quantity]" min="1" required
                                    placeholder="Jumlah">
                            </td>
                            <td>
                                <button type="button" class="btn btn-danger btn-sm remove-row" disabled>
                                    <i class="bi bi-trash"></i>
                                </button>
                            </td>
                        </tr>
                        @endif
                    </tbody>
                </table>
            </div>

            <button type="button" class="btn btn-success mb-4" id="addBookRow">
                <i class="bi bi-plus-circle me-1"></i> Tambah Buku
            </button>

            <div class="row">
                <div class="col-md-12">
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-save me-1"></i> Simpan Perubahan
                    </button>
                    <a href="{{ route('book_outs.index') }}" class="btn btn-secondary">
                        <i class="bi bi-x-circle me-1"></i> Batal
                    </a>
                </div>
            </div>
        </form>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        let bookIndex = {
            {
                $bookOut - > items - > count() > 0 ? $bookOut - > items - > count() : 1
            }
        };
        const tableBody = document.querySelector('#booksTable tbody');
        const addButton = document.getElementById('addBookRow');

        addButton.addEventListener('click', function() {
            const newRow = document.createElement('tr');
            newRow.innerHTML = `
                <td>
                    <input type="text" class="form-control" name="books[${bookIndex}][title]" required placeholder="Masukkan judul buku">
                </td>
                <td>
                    <input type="number" class="form-control" name="books[${bookIndex}][quantity]" min="1" required placeholder="Jumlah">
                </td>
                <td>
                    <button type="button" class="btn btn-danger btn-sm remove-row">
                        <i class="bi bi-trash"></i>
                    </button>
                </td>
            `;
            tableBody.appendChild(newRow);
            bookIndex++;
            updateRemoveButtons();
        });

        tableBody.addEventListener('click', function(e) {
            if (e.target.closest('.remove-row')) {
                const row = e.target.closest('tr');
                if (tableBody.children.length > 1) {
                    row.remove();
                    updateRemoveButtons();
                }
            }
        });

        function updateRemoveButtons() {
            const buttons = tableBody.querySelectorAll('.remove-row');
            if (buttons.length === 1) {
                buttons[0].disabled = true;
            } else {
                buttons.forEach(btn => btn.disabled = false);
            }
        }

        // Initial check
        updateRemoveButtons();
    });
</script>
@endsection