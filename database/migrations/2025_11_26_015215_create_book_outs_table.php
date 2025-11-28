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
        Schema::create('book_outs', function (Blueprint $table) {
            $table->id();
            $table->string('letter_number');
            $table->date('letter_date');
            $table->string('subject');
            $table->string('destination');
            $table->string('book_title');
            $table->integer('book_quantity');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('book_outs');
    }
};
