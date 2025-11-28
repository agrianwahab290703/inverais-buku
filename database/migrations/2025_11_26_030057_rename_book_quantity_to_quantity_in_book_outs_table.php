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
        Schema::table('book_outs', function (Blueprint $table) {
            DB::statement('ALTER TABLE book_outs CHANGE book_quantity quantity INT NOT NULL');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('book_outs', function (Blueprint $table) {
            DB::statement('ALTER TABLE book_outs CHANGE quantity book_quantity INT NOT NULL');
        });
    }
};
