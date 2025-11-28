<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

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
            $table->dropColumn(['book_title', 'quantity']);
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
            $table->string('book_title')->nullable();
            $table->integer('quantity')->nullable();
        });
    }
};
