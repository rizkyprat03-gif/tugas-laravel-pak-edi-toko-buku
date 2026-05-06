<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('books', function (Blueprint $table) {
            $table->id();
            $table->string('title'); //ini untuk judul buku
            $table->string('author');// ini penulis buku
            $table->string('isbn')->unique(); //ini isbn unik
            $table->decimal('price', '10', 2); //ini harga buku dengan 10 digit total dan 2 digit desimal
            $table->integer('stock')->default(0); //ini stok buku dengan nilai default 0
            $table->text('description')->nullable(); //ini deskripsi buku yang bisa kosong

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('books');
    }
};
