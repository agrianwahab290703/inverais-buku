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
        // Menambahkan kolom baru untuk tahun terbit
        Schema::table('books', function (Blueprint $table) {
            $table->year('publication_year')->nullable()->after('publication_date');
        });

        // Memindahkan data dari kolom lama ke kolom baru
        DB::statement('UPDATE books SET publication_year = YEAR(publication_date)');

        // Menghapus kolom lama
        Schema::table('books', function (Blueprint $table) {
            $table->dropColumn('publication_date');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        // Menambahkan kolom baru untuk tanggal terbit
        Schema::table('books', function (Blueprint $table) {
            $table->date('publication_date')->nullable()->after('publication_year');
        });

        // Memindahkan data dari kolom lama ke kolom baru
        DB::statement('UPDATE books SET publication_date = CONCAT(publication_year, "-01-01")');

        // Menghapus kolom lama
        Schema::table('books', function (Blueprint $table) {
            $table->dropColumn('publication_year');
        });
    }
};
