<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Migration: create_tempat_wisatas_table
 * Deskripsi: Membuat tabel untuk menyimpan data tempat wisata
 * Author: Junior Web Developer
 * Version: 1.0
 * Date: 2024
 */
class CreateTempatWisatasTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('tempat_wisatas', function (Blueprint $table) {
            $table->id();
            $table->string('nama_wisata', 100);
            $table->integer('harga_tiket');
            $table->text('deskripsi')->nullable();
            $table->string('foto', 255)->nullable();
            $table->string('video_url', 255)->nullable();
            $table->timestamps();
            
            // Indexing untuk performa query
            $table->index('nama_wisata');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('tempat_wisatas');
    }
}

// Jalankan command untuk membuat migration ini:
// php artisan make:migration cre