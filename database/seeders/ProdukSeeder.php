<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class ProdukSeeder extends Seeder
{
    public function run()
    {
        DB::table('produks')->insert([
            [
                'produk_id' => 1,
                'nama_produk' => 'Boardgame Sareupna - Basic Edition',
                'deskripsi' => 'Versi dasar boardgame dengan fitur lengkap.',
                'harga' => 150000,
                'stok' => 20,
                'gambar' => 'produk1.jpg',
                'tanggal_ditambahkan' => Carbon::now(),
            ],
            [
                'produk_id' => 2,
                'nama_produk' => 'Boardgame Sareupna - Deluxe Edition',
                'deskripsi' => 'Versi premium dengan komponen tambahan.',
                'harga' => 250000,
                'stok' => 15,
                'gambar' => 'produk2.jpg',
                'tanggal_ditambahkan' => Carbon::now(),
            ],
        ]);
    }
}
