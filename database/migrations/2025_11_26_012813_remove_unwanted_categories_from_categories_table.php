<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        // Hapus kategori yang tidak diperlukan
        DB::table('categories')->whereIn('name', ['Pendidikan', 'Teknologi', 'Sains', 'Seni & Budaya'])->delete();
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        // Tambah kembali kategori yang dihapus
        DB::table('categories')->insert([
            [
                'name' => 'Pendidikan',
                'description' => 'Buku-buku pendidikan dan pelajaran',
                'color' => '#2ecc71',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'name' => 'Teknologi',
                'description' => 'Buku-buku tentang teknologi dan komputer',
                'color' => '#9b59b6',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'name' => 'Sains',
                'description' => 'Buku-buku tentang sains dan pengetahuan alam',
                'color' => '#f39c12',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'name' => 'Seni & Budaya',
                'description' => 'Buku-buku tentang seni, musik, dan budaya',
                'color' => '#1abc9c',
                'created_at' => now(),
                'updated_at' => now()
            ]
        ]);
    }
};