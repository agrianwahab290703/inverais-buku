# Tutorial Inventaris Buku Laravel

## Persyaratan Sistem

- XAMPP (versi terbaru) dengan PHP 8.0 atau lebih tinggi
- Composer
- MySQL (sudah termasuk dalam XAMPP)
- Web browser (Chrome, Firefox, dll)

## Instalasi dan Konfigurasi

### 1. Menyalin Proyek

Pastikan folder proyek berada di:

```
C:\xampp\htdocs\inventaris-buku\
```

### 2. Konfigurasi Database

#### Opsi A: Menggunakan XAMPP MySQL (Direkomendasikan)

1. Buka XAMPP Control Panel
2. Start Apache dan MySQL
3. Buka browser dan akses http://localhost/phpmyadmin
4. Buat database baru dengan nama `inventaris_buku`
   - Klik tab "Databases"
   - Masukkan nama database: `inventaris_buku`
   - Klik "Create"

#### Opsi B: Menggunakan Command Line

1. Buka Command Prompt atau PowerShell
2. Navigasi ke folder MySQL XAMPP:
   ```
   cd C:\xampp\mysql\bin
   ```
3. Login ke MySQL:
   ```
   mysql -u root -p
   ```
4. Buat database:
   ```sql
   CREATE DATABASE inventaris_buku;
   EXIT;
   ```

### 3. Konfigurasi File .env

Buka file `.env` di folder proyek dan pastikan konfigurasi database sudah benar:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=inventaris_buku
DB_USERNAME=root
DB_PASSWORD=
```

### 4. Instalasi Dependensi

Buka Command Prompt atau PowerShell di folder proyek:

```bash
cd C:\xampp\htdocs\inventaris-buku
composer install
```

### 5. Migrasi Database dan Seeder

Jalankan perintah berikut untuk membuat tabel dan mengisi data awal:

```bash
php artisan migrate:fresh --seed
```

Perintah ini akan:

- Menghapus semua tabel yang ada (jika ada)
- Membuat tabel baru sesuai migrasi
- Mengisi data awal (kategori, buku, dan contoh peminjaman)

### 6. Generate Application Key

```bash
php artisan key:generate
```

### 7. Menjalankan Server

```bash
php artisan serve
```

Server akan berjalan di http://127.0.0.1:8000

## Konfigurasi Email untuk Notifikasi

### Menggunakan MailHog (Untuk Pengembangan)

1. Download MailHog:

   - Buka browser: https://github.com/mailhog/MailHog/releases
   - Download versi Windows: `MailHog_windows_amd64.exe`
   - Simpan di folder `C:\xampp\`

2. Jalankan MailHog:

   - Buka Command Prompt
   - Navigasi ke `C:\xampp\`
   - Jalankan: `mailhog.exe`
   - MailHog akan berjalan di http://127.0.0.1:8025

3. Konfigurasi sudah ada di file `.env`:
   ```env
   MAIL_MAILER=smtp
   MAIL_HOST=127.0.0.1
   MAIL_PORT=1025
   MAIL_USERNAME=null
   MAIL_PASSWORD=null
   MAIL_ENCRYPTION=null
   MAIL_FROM_ADDRESS="perpustakaan@inventaris-buku.local"
   MAIL_FROM_NAME="Perpustakaan Inventaris Buku"
   ```

### Menggunakan Email Real (Untuk Produksi)

Untuk menggunakan email real, ubah konfigurasi di `.env`:

```env
MAIL_MAILER=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=alamat-email@gmail.com
MAIL_PASSWORD=password-app-gmail
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS="perpustakaan@domain-anda.com"
MAIL_FROM_NAME="Perpustakaan Inventaris Buku"
```

## Panduan Penggunaan

### 1. Dashboard

- Akses: http://127.0.0.1:8000 atau http://127.0.0.1:8000/dashboard
- Menampilkan statistik:
  - Total buku
  - Total kategori
  - Total peminjaman aktif
  - Total peminjaman terlambat
- Notifikasi peminjaman terlambat
- Grafik peminjaman bulanan

### 2. Manajemen Kategori

- Akses: http://127.0.0.1:8000/categories
- Fitur:
  - Tambah kategori baru
  - Edit kategori
  - Hapus kategori (tidak bisa jika ada buku terkait)

### 3. Manajemen Buku

- Akses: http://127.0.0.1:8000/books
- Fitur:
  - Tambah buku baru
  - Edit buku
  - Hapus buku
  - Upload gambar cover
  - Filter berdasarkan kategori
  - Pencarian berdasarkan judul atau penulis
  - Kelola stok buku

### 4. Manajemen Peminjaman

- Akses: http://127.0.0.1:8000/borrowings
- Fitur:
  - Tambah peminjaman baru
  - Edit peminjaman
  - Kembalikan buku
  - Filter berdasarkan status (dipinjam, dikembalikan, terlambat)
  - Pencarian berdasarkan nama peminjam

### 5. Laporan

- Akses: http://127.0.0.1:8000/reports
- Jenis laporan:
  - Laporan buku (daftar semua buku dengan stok)
  - Laporan peminjaman (riwayat semua peminjaman)
  - Laporan pengembalian terlambat
- Fitur cetak laporan

### 6. Notifikasi Email

- Notifikasi otomatis untuk peminjaman terlambat
- Dapat dikirim melalui:
  - Dashboard (tombol "Kirim Notifikasi")
  - Command: `php artisan notifications:send-overdue`

## Struktur Database

### Tabel Categories

- `id`: Primary key
- `name`: Nama kategori
- `description`: Deskripsi kategori
- `created_at`, `updated_at`: Timestamp

### Tabel Books

- `id`: Primary key
- `title`: Judul buku
- `author`: Penulis
- `publisher`: Penerbit
- `publication_date`: Tanggal terbit
- `isbn`: ISBN
- `pages`: Jumlah halaman
- `language`: Bahasa
- `description`: Deskripsi
- `cover_image`: Path gambar cover
- `stock`: Total stok
- `available_stock`: Stok tersedia
- `category_id`: Foreign key ke tabel categories
- `created_at`, `updated_at`: Timestamp

### Tabel Borrowings

- `id`: Primary key
- `book_id`: Foreign key ke tabel books
- `borrower_name`: Nama peminjam
- `borrower_email`: Email peminjam
- `borrower_phone`: Nomor telepon peminjam
- `borrow_date`: Tanggal pinjam
- `due_date`: Tanggal harus kembali
- `return_date`: Tanggal kembali (null jika belum)
- `status`: Status (borrowed, returned)
- `notes`: Catatan
- `created_at`, `updated_at`: Timestamp

## Troubleshooting

### Masalah Umum

1. **Error "SQLSTATE[HY000] [2002] Connection refused"**

   - Pastikan MySQL di XAMPP sudah berjalan
   - Periksa konfigurasi database di .env

2. **Error "Class not found"**

   - Jalankan `composer install`
   - Jalankan `composer dump-autoload`

3. **Error "Migration table not found"**

   - Jalankan `php artisan migrate:install`

4. **Error "No application encryption key"**

   - Jalankan `php artisan key:generate`

5. **Error "Permission denied"**
   - Pastikan folder storage dan bootstrap/cache writable
   - Jalankan:
     ```bash
     php artisan storage:link
     php artisan cache:clear
     php artisan config:clear
     php artisan route:clear
     php artisan view:clear
     ```

### Reset Database

Jika perlu mereset database:

```bash
php artisan migrate:fresh --seed
```

### Backup Database

```bash
# Export
mysqldump -u root -p inventaris_buku > backup.sql

# Import
mysql -u root -p inventaris_buku < backup.sql
```

## Tips Tambahan

1. **Stok Buku**: Stok akan otomatis berkurang saat buku dipinjam dan bertambah saat dikembalikan
2. **Notifikasi**: Sistem akan mengirim notifikasi email otomatis untuk peminjaman terlambat
3. **Gambar Cover**: Simpan gambar cover di folder `public/storage/covers`
4. **Laporan**: Gunakan fitur cetak untuk mendapatkan versi PDF laporan

## Dukungan

Jika mengalami masalah:

1. Periksa log error di `storage/logs/laravel.log`
2. Pastikan semua persyaratan sistem terpenuhi
3. Ikuti langkah instalasi dengan teliti
