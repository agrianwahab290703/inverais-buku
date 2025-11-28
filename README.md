# Sistem Inventaris Buku Perpustakaan

Aplikasi berbasis web untuk mengelola inventaris buku perpustakaan dengan fitur pelacakan peminjaman, notifikasi pengembalian terlambat, dan laporan komprehensif.

## Fitur Utama

- 📚 **Manajemen Buku**: Tambah, edit, hapus, dan kelola stok buku
- 🏷️ **Manajemen Kategori**: Organisir buku berdasarkan genre/kategori
- 📖 **Manajemen Peminjaman**: Lacak peminjaman dan pengembalian buku
- 📊 **Dashboard**: Statistik real-time dan visualisasi data
- 📈 **Laporan**: Laporan buku, peminjaman, dan pengembalian terlambat
- 🔍 **Pencarian & Filter**: Cari buku berdasarkan judul, penulis, atau kategori
- 📧 **Notifikasi Email**: Pengingat otomatis untuk pengembalian terlambat
- 🎨 **Desain Responsif**: Antarmuka biru-putih dengan tema Tutwuri Handayani

## Teknologi

- **Backend**: Laravel 9
- **Frontend**: Bootstrap 5, Blade Template
- **Database**: MySQL
- **Email**: Laravel Notifications dengan MailHog (pengembangan)

## Persyaratan

- PHP 8.0+
- MySQL 5.7+
- Composer
- XAMPP (direkomendasikan)

## Instalasi Cepat

1. Clone/download proyek ke `C:\xampp\htdocs\inventaris-buku\`
2. Buat database `inventaris_buku` di phpMyAdmin
3. Salin file `.env.example` ke `.env` dan konfigurasi database
4. Jalankan `composer install`
5. Jalankan `php artisan key:generate`
6. Jalankan `php artisan migrate:fresh --seed`
7. Jalankan `php artisan serve`
8. Akses http://127.0.0.1:8000

## Dokumentasi Lengkap

Untuk panduan instalasi dan penggunaan lengkap, lihat file [TUTORIAL.md](TUTORIAL.md)

## Struktur Proyek

```
inventaris-buku/
├── app/
│   ├── Http/Controllers/     # Controller aplikasi
│   ├── Models/               # Model database
│   ├── Notifications/        # Notifikasi email
│   └── Console/Commands/     # Command artisan
├── database/
│   ├── migrations/          # Migrasi database
│   └── seeders/             # Seeder data awal
├── resources/
│   └── views/               # Template Blade
├── public/                  # Aset publik
└── storage/                 # File storage
```

## Kontribusi

1. Fork proyek
2. Buat branch fitur (`git checkout -b fitur-baru`)
3. Commit perubahan (`git commit -am 'Tambah fitur baru'`)
4. Push ke branch (`git push origin fitur-baru`)
5. Buat Pull Request

## Lisensi

Proyek ini dilisensikan under MIT License.

## Dukungan

Untuk bantuan atau pertanyaan, silakan merujuk ke [TUTORIAL.md](TUTORIAL.md) atau buka issue di repository.