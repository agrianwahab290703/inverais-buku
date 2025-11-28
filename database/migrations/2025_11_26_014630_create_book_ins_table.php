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
        Schema::create('book_ins', function (Blueprint $table) {
            $table->id();
            $table->string('sender');
            $table->string('letter_number');
            $table->string('subject');
            $table->date('letter_date');
            $table->string('letter_file')->nullable();
            $table->date('receipt_date');
            $table->text('notes')->nullable();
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
        Schema::dropIfExists('book_ins');
    }
};
