# Dokumentasi Perubahan Sistem Inventaris Buku

## Ringkasan Perubahan

Dokumen ini menjelaskan semua perubahan yang telah dilakukan pada Sistem Inventaris Buku sesuai dengan kebutuhan pengguna.

## 1. Perubahan Kategori

### Kategori yang Dihapus
- Kategori berikut telah dihapus dari sistem:
  - Pendidikan
  - Teknologi
  - Sains
  - Seni & Budaya

### Kategori yang Tersedia
Saat ini sistem hanya memiliki dua kategori:
- Fiksi
- Non-Fiksi

### Dampak Perubahan
- Semua buku yang sebelumnya termasuk dalam kategori yang dihapus telah dipindahkan ke kategori yang tersedia.
- Filter kategori pada halaman buku telah disesuaikan.

## 2. Modul Buku Masuk

### Deskripsi
Modul baru untuk mencatat semua buku yang masuk ke inventaris.

### Field yang Tersedia
1. **Pengirim** - Nama atau instansi pengirim buku
2. **Nomor Surat** - Nomor surat pengiriman
3. **Perihal** - Judul atau subjek surat
4. **Tanggal Surat** - Tanggal surat diterbitkan
5. **Surat Masuk** - File scan surat (format: PDF, JPG, PNG)
6. **Tanggal Penerimaan** - Tanggal buku diterima
7. **Catatan** - Informasi tambahan (opsional)

### Cara Akses
- Menu: Buku Masuk
- URL: `/book-ins`

### Fitur
- Tambah, edit, hapus data buku masuk
- Filter berdasarkan tanggal
- Pencarian berdasarkan pengirim atau perihal
- Export data ke PDF dan Excel

## 3. Modul Buku Keluar

### Deskripsi
Modul baru untuk mencatat semua buku yang keluar dari inventaris.

### Field yang Tersedia
1. **Nomor Surat** - Nomor surat pengeluaran
2. **Tanggal Surat** - Tanggal surat diterbitkan
3. **Perihal** - Judul atau subjek surat
4. **Tujuan** - Nama atau instansi tujuan pengiriman
5. **Judul Buku** - Judul buku yang dikirim
6. **Jumlah Buku Keluar** - Jumlah buku yang dikirim
7. **Catatan** - Informasi tambahan (opsional)

### Cara Akses
- Menu: Buku Keluar
- URL: `/book-outs`

### Fitur
- Tambah, edit, hapus data buku keluar
- Filter berdasarkan tanggal
- Pencarian berdasarkan tujuan atau perihal
- Export data ke PDF dan Excel
- Export dokumen ke format Word untuk keperluan editing

## 4. Perubahan Dashboard

### Statistik Baru
Dashboard sekarang menampilkan statistik untuk:
- Total Buku Masuk
- Total Buku Keluar
- Buku Masuk Terbaru
- Buku Keluar Terbaru

### Navigasi
Ditambahkan tombol "Lihat Semua" untuk navigasi cepat ke modul Buku Masuk dan Buku Keluar.

## 5. Perubahan Metadata Buku

### Perubahan Field
- Field "Tanggal Terbit" telah diubah menjadi "Tahun Terbit"
- Input sekarang hanya meminta tahun (format: YYYY) bukan tanggal lengkap

### Validasi
- Tahun harus antara 1900 hingga tahun saat ini
- Field bersifat wajib diisi

## 6. Sistem Laporan

### Laporan Buku Masuk
- Filter berdasarkan rentang tanggal
- Export ke PDF dan Excel
- Menampilkan semua field Buku Masuk

### Laporan Buku Keluar
- Filter berdasarkan rentang tanggal
- Export ke PDF dan Excel
- Export ke Word untuk keperluan editing
- Menampilkan semua field Buku Keluar

### Cara Akses
- Menu: Laporan
- URL: `/reports`

## 7. Fitur yang Dihapus

### Sistem Peminjaman
- Seluruh menu dan konten terkait peminjaman buku telah dihapus
- Tidak ada lagi fitur peminjaman dan pengembalian buku

### Sistem Notifikasi
- Seluruh sistem notifikasi telah dihapus
- Tidak ada lagi notifikasi dalam aplikasi

## 8. Fitur yang Dipertahankan

### Pencarian Buku
- Fitur pencarian buku berdasarkan judul dan penulis tetap tersedia
- Filter berdasarkan kategori yang tersedia (Fiksi dan Non-Fiksi)

### Manajemen Buku
- Tambah, edit, hapus data buku
- Upload cover buku
- Manajemen stok buku

## 9. Panduan Penggunaan

### Menambah Buku Masuk
1. Klik menu "Buku Masuk"
2. Klik tombol "Tambah Buku Masuk"
3. Isi semua field yang diperlukan
4. Upload file surat masuk (jika ada)
5. Klik tombol "Simpan"

### Menambah Buku Keluar
1. Klik menu "Buku Keluar"
2. Klik tombol "Tambah Buku Keluar"
3. Isi semua field yang diperlukan
4. Klik tombol "Simpan"

### Mencetak Laporan
1. Klik menu "Laporan"
2. Pilih jenis laporan (Buku Masuk atau Buku Keluar)
3. Atur filter tanggal (opsional)
4. Klik tombol export yang diinginkan (PDF, Excel, atau Word)

### Mengelola Buku
1. Klik menu "Data Buku"
2. Untuk menambah buku baru, klik "Tambah Buku"
3. Untuk mengedit buku, klik tombol edit pada daftar buku
4. Perhatikan bahwa field "Tanggal Terbit" sekarang adalah "Tahun Terbit"

## 10. Troubleshooting

### Masalah Umum
1. **Error saat menyimpan buku**: Pastikan semua field wajib diisi
2. **File tidak terupload**: Periksa format dan ukuran file (maksimal 2MB)
3. **Export tidak berfungsi**: Pastikan browser tidak memblokir download

### Bantuan
Untuk bantuan lebih lanjut, hubungi administrator sistem.

---

*Update terakhir: 26 November 2025*