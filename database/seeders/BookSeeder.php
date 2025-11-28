<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Book;
use App\Models\Category;
use Illuminate\Support\Str;

class BookSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $categories = Category::all();

        if ($categories->isEmpty()) {
            $this->command->info('Tidak ada kategori. Jalankan CategorySeeder terlebih dahulu.');
            return;
        }

        $books = [
            [
                'title' => 'Pemrograman Laravel untuk Pemula',
                'author' => 'Ahmad Wijaya',
                'publisher' => 'Teknologi Indonesia',
                'publication_year' => 2022,
                'isbn' => '978-602-1234-567-8',
                'pages' => 350,
                'language' => 'Indonesia',
                'description' => 'Panduan lengkap belajar framework Laravel dari dasar hingga mahir.',
                'stock' => 10,
                'available_stock' => 10,
                'category_id' => $categories->where('name', 'Non-Fiksi')->first()->id ?? $categories->first()->id,
            ],
            [
                'title' => 'Sejarah Peradaban Islam',
                'author' => 'Dr. Siti Nurhaliza',
                'publisher' => 'Pustaka Ilmu',
                'publication_year' => 2021,
                'isbn' => '978-602-2345-678-9',
                'pages' => 420,
                'language' => 'Indonesia',
                'description' => 'Buku referensi tentang sejarah peradaban Islam dari masa ke masa.',
                'stock' => 5,
                'available_stock' => 5,
                'category_id' => $categories->where('name', 'Non-Fiksi')->first()->id ?? $categories->first()->id,
            ],
            [
                'title' => 'Matematika Diskrit',
                'author' => 'Prof. Budi Santoso',
                'publisher' => 'Penerbit Universitas',
                'publication_year' => 2020,
                'isbn' => '978-602-3456-789-0',
                'pages' => 280,
                'language' => 'Indonesia',
                'description' => 'Konsep dasar matematika diskrit untuk mahasiswa teknik informatika.',
                'stock' => 8,
                'available_stock' => 8,
                'category_id' => $categories->where('name', 'Non-Fiksi')->first()->id ?? $categories->first()->id,
            ],
            [
                'title' => 'Kumpulan Cerpen Pilihan',
                'author' => 'Rani Amelia',
                'publisher' => 'Sastra Indonesia',
                'publication_year' => 2022,
                'isbn' => '978-602-4567-890-1',
                'pages' => 200,
                'language' => 'Indonesia',
                'description' => 'Antologi cerpen pilihan dari penulis Indonesia terbaik.',
                'stock' => 15,
                'available_stock' => 15,
                'category_id' => $categories->where('name', 'Fiksi')->first()->id ?? $categories->first()->id,
            ],
            [
                'title' => 'Fisika Dasar',
                'author' => 'Dr. Hendra Kusuma',
                'publisher' => 'Pendidikan Nusantara',
                'publication_year' => 2021,
                'isbn' => '978-602-5678-901-2',
                'pages' => 450,
                'language' => 'Indonesia',
                'description' => 'Buku referensi fisika dasar untuk mahasiswa sains dan teknik.',
                'stock' => 7,
                'available_stock' => 7,
                'category_id' => $categories->where('name', 'Non-Fiksi')->first()->id ?? $categories->first()->id,
            ],
        ];

        foreach ($books as $book) {
            Book::create($book);
        }

        $this->command->info('Data buku berhasil ditambahkan!');
    }
}